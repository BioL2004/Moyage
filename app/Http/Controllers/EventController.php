<?php

namespace App\Http\Controllers;

use App\Models\Marker;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class EventController extends Controller
{
    public function index(): View
    {
        $currentUserId = Auth::id();

        $markers = Marker::with(['user', 'savedBy'])
            ->where(function ($query) use ($currentUserId) {
                $query->public();

                if ($currentUserId) {
                    $query->orWhere(function ($subQuery) use ($currentUserId) {
                        $subQuery->privateFor((int) $currentUserId);
                    });
                }
            })
            ->orderBy('from_d', 'asc')
            ->get();

        // Karte laden
        $path = resource_path('json/regions/germany/germany.json');

        if (!File::exists($path)) {
            abort(404, 'Germany JSON nicht gefunden.');
        }

        $region = json_decode(File::get($path), true);


        return view('layouts.events', [
            'markers' => $markers,
            'region' => $region,
        ]);
    }
}
