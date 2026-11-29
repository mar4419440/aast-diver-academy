<?php

namespace App\Policies;

use App\Models\DivePlan;
use App\Models\User;

class DivePlanPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('instructor');
    }

    /**
     * Determine whether the user can view the model.
     * Instructors can strictly view ONLY their own plans.
     */
    public function view(User $user, DivePlan $divePlan): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('instructor')) {
            return (int) $user->id === (int) $divePlan->instructor_id;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('instructor');
    }

    /**
     * Determine whether the user can update the model.
     * Instructors can strictly edit ONLY their own plans.
     */
    public function update(User $user, DivePlan $divePlan): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('instructor')) {
            return (int) $user->id === (int) $divePlan->instructor_id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     * STRICT REQUIREMENT: Only admin can delete. Instructors cannot delete.
     */
    public function delete(User $user, DivePlan $divePlan): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can export the PDF for the model.
     */
    public function export(User $user, DivePlan $divePlan): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('instructor')) {
            return (int) $user->id === (int) $divePlan->instructor_id;
        }

        return false;
    }
}
