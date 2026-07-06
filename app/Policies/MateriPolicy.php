<?php

namespace App\Policies;

use App\Models\Materi;
use App\Models\User;

class MateriPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Siswa, Guru, Admin can view index
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Materi $materi): bool
    {
        // Siswa, Guru, Admin can view show
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array($user->role?->name, ['Admin', 'Guru']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Materi $materi): bool
    {
        return in_array($user->role?->name, ['Admin', 'Guru']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Materi $materi): bool
    {
        return in_array($user->role?->name, ['Admin', 'Guru']);
    }
}
