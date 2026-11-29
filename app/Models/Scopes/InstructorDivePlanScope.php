<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class InstructorDivePlanScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     * Instructors strictly see only the plans they created themselves.
     * Admins are exempt from this scope.
     */
    public function apply(Builder $builder, Model $model): void
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->hasRole('instructor') && ! $user->hasRole('admin')) {
                $builder->where($model->getTable() . '.instructor_id', $user->id);
            }
        }
    }
}
