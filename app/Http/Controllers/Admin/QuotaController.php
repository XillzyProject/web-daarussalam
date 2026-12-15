<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\QuotaBelowActiveException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateQuotaRequest;
use App\Models\TahunAjaran;
use App\Services\QuotaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QuotaController extends Controller
{
    public function edit(TahunAjaran $tahun_ajaran, QuotaService $quotaService): View
    {
        return view('admin.quota.edit', [
            'item' => $tahun_ajaran,
            'remaining' => [
                'A' => $quotaService->remainingSeats($tahun_ajaran, 'A'),
                'B' => $quotaService->remainingSeats($tahun_ajaran, 'B'),
            ],
        ]);
    }

    public function update(UpdateQuotaRequest $request, TahunAjaran $tahun_ajaran, QuotaService $quotaService): RedirectResponse
    {
        try {
            $quotaService->adjustQuota($tahun_ajaran->id, $request->validated('kelas'), $request->integer('kuota'));
        } catch (QuotaBelowActiveException $exception) {
            throw ValidationException::withMessages(['kuota' => $exception->getMessage()]);
        }

        return redirect()->route('admin.tahun-ajaran.index');
    }
}
