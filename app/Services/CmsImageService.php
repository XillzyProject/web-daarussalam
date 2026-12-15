<?php

namespace App\Services;

use App\Models\BeritaAgenda;
use App\Models\Fasilitas;
use App\Models\Guru;
use App\Models\PrestasiSiswa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class CmsImageService
{
    private const UPLOADS = [
        Fasilitas::class => ['foto', 'fasilitas'],
        Guru::class => ['foto', 'guru'],
        PrestasiSiswa::class => ['foto', 'prestasi'],
        BeritaAgenda::class => ['gambar', 'berita'],
    ];

    public function save(Model $item, array $data): void
    {
        [$field, $folder] = self::UPLOADS[$item::class];
        $file = $data[$field] ?? null;
        unset($data[$field]);
        $path = $file?->hashName($folder);
        $committed = false;

        try {
            if ($file && ! $file->store($folder, 'public')) {
                throw ValidationException::withMessages([$field => 'Gambar gagal disimpan.']);
            }

            DB::transaction(function () use ($item, $data, $field, $path, &$committed) {
                $record = $item->exists ? $item->newQuery()->lockForUpdate()->findOrFail($item->getKey()) : $item;
                if ($path) {
                    $column = $field.'_path';
                    $old = $record->$column;
                    $data[$column] = $path;
                    DB::afterCommit(function () use (&$committed, $old, $path) {
                        $committed = true;
                        if ($old && $old !== $path) {
                            $this->remove($old);
                        }
                    });
                }
                if (! $record->fill($data)->save()) {
                    throw new RuntimeException('Konten gagal disimpan.');
                }
            });
        } catch (Throwable $error) {
            if ($path && ! $committed) {
                $this->remove($path);
            }
            throw $error;
        }

        // An enclosing transaction may still roll back after this savepoint.
        if ($path && ! $committed && DB::transactionLevel() > 0) {
            DB::afterRollBack(fn () => $this->remove($path));
        }
    }

    public function delete(Model $item): void
    {
        [$field] = self::UPLOADS[$item::class];
        DB::transaction(function () use ($item, $field) {
            $record = $item->newQuery()->lockForUpdate()->findOrFail($item->getKey());
            $path = $record->{$field.'_path'};
            if (! $record->delete()) {
                throw new RuntimeException('Konten gagal dihapus.');
            }
            if ($path) {
                DB::afterCommit(fn () => $this->remove($path));
            }
        });
    }

    private function remove(string $path): void
    {
        try {
            if (! Storage::disk('public')->delete($path)) {
                report(new RuntimeException("Gambar gagal dihapus: {$path}"));
            }
        } catch (Throwable $error) {
            report($error);
        }
    }
}
