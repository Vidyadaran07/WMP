<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Project;

class ProjectPolicy
{
    /**
     * Determine if the user can view the project.
     */
    public function view(User $user, Project $project): bool
    {
        // Admin and staff can view all projects
        if ($user->isAdmin() || $user->isStaff()) {
            return true;
        }

        // Users can only view their own projects
        return $project->user_id === $user->id;
    }

    /**
     * Determine if the user can update the project.
     */
    public function update(User $user, Project $project): bool
    {
        // Only admin and staff can update projects
        return $user->isAdmin() || $user->isStaff();
    }

    /**
     * Determine if the user can delete the project.
     */
    public function delete(User $user, Project $project): bool
    {
        // Only admin can delete projects
        return $user->isAdmin();
    }
}

