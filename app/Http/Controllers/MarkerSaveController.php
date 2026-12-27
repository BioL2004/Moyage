<?php

namespace App\Http\Controllers;

use App\Models\Marker;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class MarkerSaveController extends Controller
{
    public function toggle(Marker $marker): JsonResponse
    {
        $user = Auth::user();

        $alreadySaved = $marker->savedBy()->where('user_id', $user->id)->exists();

        if ($alreadySaved) {
            $marker->savedBy()->detach($user->id);
            $saved = false;
        } else {
            $marker->savedBy()->attach($user->id);
            $saved = true;
        }

        return response()->json([
            'success' => true,
            'saved'   => $saved,
            'count'   => $marker->savedBy()->count(),
        ]);
    }
}
