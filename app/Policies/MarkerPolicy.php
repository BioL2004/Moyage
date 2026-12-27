<?php

namespace App\Policies;

use App\Models\Marker;
use App\Models\User;

class MarkerPolicy
{
    public function save(User $user, Marker $marker): bool
    {
        return $marker->type !== 'private' || $marker->user_id === $user->id;
    }
}
