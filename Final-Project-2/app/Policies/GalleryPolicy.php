<?php

namespace App\Policies;

use App\Models\Gallery;
use App\Models\User;

class GalleryPolicy
{
    public function update(User $user, Gallery $gallery): bool
    {
        return $user->isAdmin() || $gallery->user_id === $user->id;
    }

    public function delete(User $user, Gallery $gallery): bool
    {
        return $user->isAdmin() || $gallery->user_id === $user->id;
    }
}
