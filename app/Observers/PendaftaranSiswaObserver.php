<?php

namespace App\Observers;

use App\Models\PendaftaranSiswa;

class PendaftaranSiswaObserver
{
    /**
     * Handle the PendaftaranSiswa "deleted" event.
     * Set is_active to NULL to allow re-registration with same NIK.
     */
    public function deleted(PendaftaranSiswa $pendaftaran): void
    {
        // Only set is_active to NULL on soft delete, not force delete
        if (! $pendaftaran->isForceDeleting()) {
            $pendaftaran->is_active = null;
            $pendaftaran->saveQuietly();
        }
    }
}