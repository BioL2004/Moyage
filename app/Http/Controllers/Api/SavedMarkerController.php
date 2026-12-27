<?php

namespace App\Http\Controllers\Api;

use App\Actions\ToggleSavedMarker;
use App\Http\Controllers\Controller;
use App\Http\Controllers\MarkerController;
use App\Models\Marker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SavedMarkerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $ids = $user->savedMarkers()->get()->pluck('id');

        $markers = Marker::query()
            ->whereIn('id', $ids)
            ->whereNotNull('lat')
            ->whereNotNull('lng')
            ->where(function ($q) use ($user) {
                $q->whereIn('type', ['activity', 'event'])
                  ->orWhere('user_id', $user->id);
            })
            ->get(MarkerController::COLUMNS);

        return response()->json($markers);
    }

    public function toggle(Request $request, Marker $marker, ToggleSavedMarker $toggle): JsonResponse
    {
        Gate::authorize('save', $marker);

        $saved = $toggle($request->user(), $marker);

        return response()->json([
            'success' => true,
            'saved'   => $saved,
            'message' => $saved ? 'Event gemerkt' : 'Event entfernt',
        ]);
    }
}
