<?php

namespace App\Http\Controllers;

use App\Models\Marker;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class MarkerController extends Controller
{
    public const COLUMNS = [
        'id', 'type', 'name', 'lat', 'lng', 'from_d', 'to_d',
        'description', 'city', 'street', 'nr', 'plz',
        'event_types', 'hashtags', 'user_id', 'link', 'image',
    ];

    public function data(): JsonResponse
    {
        $user = Auth::user();

        $markers = Marker::query()
            ->whereNotNull('lat')
            ->whereNotNull('lng')
            ->where(function ($query) use ($user) {
                $query->whereIn('type', ['activity', 'event']);

                if ($user) {
                    $query->orWhere(function ($q) use ($user) {
                        $q->where('type', 'private')
                          ->where('user_id', $user->id);
                    });
                }
            })
            ->get(self::COLUMNS);

        return response()->json($markers);
    }
}
