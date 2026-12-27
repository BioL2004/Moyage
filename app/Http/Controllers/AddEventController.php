<?php

namespace App\Http\Controllers;

use App\Models\Marker;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Support\MediaPath;

class AddEventController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $link = $request->link;

        if ($link && !preg_match('~^https?://~i', $link)) {
            $link = 'https://' . $link;
        }

        $request->merge([
            'link' => $link ?: null,
        ]);

        // 1. Validierung
        $request->validate([
            'type'        => 'required|in:private,activity,event',
            'name'        => 'required|string|max:255',
            'city'        => 'nullable|string|max:255',
            'plz'         => 'nullable|string|max:10',
            'street'      => 'nullable|string|max:255',
            'nr'          => 'nullable|string|max:10',
            'from-d'      => 'required|date',
            'to-d'        => 'required|date|after_or_equal:from-d',
            'link'        => 'nullable|url',
            'min-s'       => 'nullable|integer|min:0',
            'max-s'       => 'nullable|integer|gte:min-s',
            'other-tags'  => 'nullable|string|max:255',
            'lat'         => 'nullable|numeric',
            'lng'         => 'nullable|numeric',
            'bundesland'  => 'nullable|string',
            'landkreis'   => 'nullable|string',
            'event-pic'   => 'nullable|image|max:4096',
            'description' => 'nullable|string|max:400',
            'hashtags'    => 'nullable|string|max:100',
            'min-price'   => 'nullable|numeric|min:0',
            'max-price'   => 'nullable|numeric|gte:min-price',
        ]);

        // 2. Business-Check für Veranstaltungen
        if ($request->type === 'event' && !$user->profile->is_business) {
            return back()->withErrors(['type' => 'Für Veranstaltungen benötigst du einen Business-Account.']);
        }

        // 3. Gästelimit serverseitig absichern
        $minSize = $request->{'min-s'};
        $maxSize = $request->{'max-s'};

        if (is_null($minSize) || $minSize < 1) {
            $minSize = 1;
        }

        if ($request->type === 'activity') {
            if (is_null($maxSize)) {
                $maxSize = 30;
            }

            if ($maxSize > 30) {
                return back()->withErrors(['max-s' => 'Bei Treffen sind maximal 30 Teilnehmer erlaubt.']);
            }
        }

        // 4. Bild verarbeiten (falls hochgeladen) — je nach Typ private/public
        $imagePath = null;

        if ($request->hasFile('event-pic')) {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($request->file('event-pic'));
            $image->scale(width: 800);
            $encoded = (string) $image->toWebp(85);

            $filename = uniqid() . '_marker.webp';

            if ($request->type === 'private') {
                // Privat → geschützte Disk, wie Avatar/Background
                $path = MediaPath::marker($user->id, $filename);
                Storage::disk('private')->put($path, $encoded);
            } else {
                // Treffen/Veranstaltung → öffentlich sichtbar
                $path = 'markers/' . $filename;
                Storage::disk('public')->put($path, $encoded);
            }

            $imagePath = $path;
        }

        // 5. Event-Types (Checkboxen) aus JSON parsen
        $eventTypes = null;
        if ($request->filled('hidden-types')) {
            $eventTypes = json_decode($request->input('hidden-types'), true);
        }

        // 6. Marker speichern
        Marker::create([
            'user_id'     => $user->id,
            'type'        => $request->type,
            'name'        => $request->name,
            'image'       => $imagePath,
            'city'        => $request->city,
            'plz'         => $request->plz,
            'street'      => $request->street,
            'nr'          => $request->nr,
            'lat'         => $request->lat,
            'lng'         => $request->lng,
            'bundesland'  => $request->bundesland,
            'landkreis'   => $request->landkreis,
            'from_d'      => $request->{'from-d'},
            'to_d'        => $request->{'to-d'},
            'link'        => $request->link,
            'min_s'       => $minSize,
            'max_s'       => $maxSize,
            'min_price'   => $request->{'min-price'},
            'max_price'   => $request->{'max-price'},
            'other_tags'  => $request->{'other-tags'},
            'event_types' => $eventTypes,
            'description' => $request->description,
            'hashtags'    => $request->hashtags,
        ]);

        return back()->with('status', 'event-created');
    }
}
