<?php

namespace App\Policies;

use App\Models\Campus;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CampusPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdministrator() || $user->isCampusAdministrator();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Campus $campus): Response
    {
        if ($user->isAdministrator()) {
            return Response::allow();
        }

        if ($user->isCampusAdministrator() && $user->campus_id === $campus->id && $campus->is_active) {
            return Response::allow();
        }

        return Response::denyAsNotFound();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAdministrator();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Campus $campus): Response
    {
        return $this->view($user, $campus);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Campus $campus): bool
    {
        return $user->isAdministrator();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Campus $campus): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Campus $campus): bool
    {
        return false;
    }
}
