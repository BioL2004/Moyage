<?php

namespace App\Actions;

use App\Models\Marker;
use App\Models\User;

class ToggleSavedMarker
{
    /** Gibt true zurück, wenn der Marker danach gemerkt ist. */
    public function __invoke(User $user, Marker $marker): bool
    {
        $result = $user->savedMarkers()->toggle($marker->id);

        return count($result['attached']) > 0;
    }
}
