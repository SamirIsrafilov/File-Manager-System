<?php

namespace App\Policies;

use App\Models\File;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class FilePolicy
{
    public function view(User $user, File $file): bool
    {
        return $user->id === $file->user_id;
    }


    public function update(User $user, File $file): bool
    {
        return $user->id === $file->user_id;
    }


    public function delete(User $user, File $file): bool
    {
        return $user->id===$file->user_id;
    }

    public function create(User $user): bool
    {
        return false;
    }



    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, File $file): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, File $file): bool
    {
        return false;
    }
}
