<?php

namespace App\Services;

use App\Models\BeritaAgenda;
use Illuminate\Support\Str;

class SlugService
{
    public function generateUniqueSlug(string $title, ?BeritaAgenda $current = null): string
    {
        $base = Str::slug($title) ?: 'berita-agenda';
        $query = BeritaAgenda::query()->when($current, fn ($q) => $q->whereKeyNot($current->getKey()));
        $number = 0;
        do {
            $suffix = $number ? '-'.$number : '';
            $slug = substr($base, 0, 255 - strlen($suffix)).$suffix;
            $number++;
        } while ((clone $query)->where('slug', $slug)->exists());

        return $slug;
    }
}