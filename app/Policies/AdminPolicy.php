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
     * Determine if the user can read the registrant operations pages.
     */
    public function viewRegistrations(User $user): bool
    {
        return $user->peran === 'admin';
    }

    /**
     * Determine if the user can create and update registrations.
     */
    public function updateRegistrations(User $user): bool
    {
        return $user->peran === 'admin';
    }

    /**
     * Determine if the user can soft delete registrations.
     */
    public function deleteRegistrations(User $user): bool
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

    /**
     * Determine if the user can manage facilities.
     */
    public function manageFacilities(User $user): bool
    {
        return $user->peran === 'admin';
    }

    /**
     * Determine if the user can manage curriculum and extracurriculars.
     */
    public function manageCurriculum(User $user): bool
    {
        return $user->peran === 'admin';
    }

    /**
     * Determine if the user can manage student achievements.
     */
    public function manageAchievements(User $user): bool
    {
        return $user->peran === 'admin';
    }
}