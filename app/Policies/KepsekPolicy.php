<?php

namespace App\Policies;

use App\Models\User;

class KepsekPolicy
{
    /**
     * Determine if the user can access kepsek routes.
     */
    public function accessKepsek(User $user): bool
    {
        return $user->peran === 'kepsek';
    }

    /**
     * Determine if the user can read the registrant operations pages.
     * Kepsek is read-only: no write abilities are defined here on purpose.
     */
    public function viewRegistrations(User $user): bool
    {
        return $user->peran === 'kepsek';
    }

    /**
     * Determine if the user can approve/reject registrations.
     */
    public function approveRegistrations(User $user): bool
    {
        return $user->peran === 'kepsek';
    }

    /**
     * Determine if the user can manage student achievements.
     */
    public function manageAchievements(User $user): bool
    {
        return $user->peran === 'kepsek';
    }

    /**
     * Determine if the user can manage news and events.
     */
    public function manageNewsEvents(User $user): bool
    {
        return $user->peran === 'kepsek';
    }

    /**
     * Determine if the user can manage curriculum and extracurriculars.
     */
    public function manageCurriculum(User $user): bool
    {
        return $user->peran === 'kepsek';
    }

    /**
     * Determine if the user can manage facilities.
     */
    public function manageFacilities(User $user): bool
    {
        return $user->peran === 'kepsek';
    }

    /**
     * Determine if the user can view school profile.
     */
    public function viewSchoolProfile(User $user): bool
    {
        return $user->peran === 'kepsek';
    }
}