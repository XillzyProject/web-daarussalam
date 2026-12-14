<?php

namespace App\Policies;

use App\Models\User;

class AdminPolicy
{
    /**
     * Determine if the user can access admin routes.
     */
    public function accessAdmin(User $user): bool
    {
        return $user->peran === 'admin';
    }

    /**
     * Determine if the user can verify registrations.
     */
    public function verifyRegistrations(User $user): bool
    {
        return $user->peran === 'admin';
    }

    /**
     * Determine if the user can manage payments.
     */
    public function managePayments(User $user): bool
    {
        return $user->peran === 'admin';
    }

    /**
     * Determine if the user can manage academic years and waves.
     */
    public function manageAcademicYears(User $user): bool
    {
        return $user->peran === 'admin';
    }

    /**
     * Determine if the user can manage teachers/staff.
     */
    public function manageStaff(User $user): bool
    {
        return $user->peran === 'admin';
    }

    /**
     * Determine if the user can manage news and events.
     */
    public function manageNewsEvents(User $user): bool
    {
        return $user->peran === 'admin';
    }

    /**
     * Determine if the user can edit school profile.
     */
    public function editSchoolProfile(User $user): bool
    {
        return $user->peran === 'admin';
    }
}