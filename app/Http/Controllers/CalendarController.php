<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Marker;

class CalendarController extends Controller
{
    /**
     * Name der Spalte in der markers-Tabelle, in der das Event-Bild steht.
     * Anpassen, falls sie anders heißt (z. B. 'picture', 'pic', 'event_pic').
     */
    private const IMAGE_COLUMN = 'image';

    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Gemerkte Events
        $savedMarkers = $user->savedMarkers()
            ->get()
            ->map(fn($m) => [
                'from'  => $m->from_d,
                'to'    => $m->to_d,
                'title' => $m->name,
                'color' => '#f39c12', // eigene Farbe für "Gemerkt"
                'image' => $this->imageUrl($m),
            ]);

        $ownMarkers = Marker::query()
            ->where('user_id', $user->id)
            ->get()
            ->map(fn($m) => [
                'from'  => $m->from_d,
                'to'    => $m->to_d,
                'title' => $m->name,
                'color' => $this->colorForType($m->type),
                'image' => $this->imageUrl($m),
            ]);

        $allEntries = $ownMarkers->concat($savedMarkers);

        // Pro Tag eine Liste von Einträgen. Mit einer Schleife statt flatMap,
        // damit mehrere Events am selben Tag nicht überschrieben werden.
        $entries = [];

        foreach ($allEntries as $entry) {
            if (!$entry['from'] || !$entry['to']) {
                continue;
            }

            $current = $entry['from']->copy()->startOfDay();
            $end     = $entry['to']->copy()->startOfDay();

            while ($current <= $end) {
                $entries[$current->format('Y-m-d')][] = [
                    'title' => $entry['title'],
                    'color' => $entry['color'],
                    'image' => $entry['image'],
                ];
                $current->addDay();
            }
        }

        return view('layouts.calendar', compact('entries'));
    }

    /**
     * Bild-URL eines Markers (relative URL, unabhängig von Host/Port).
     * - private Marker: Bild liegt auf dem Disk 'private' -> geschützte Route (nur Besitzer)
     * - alle anderen:   Bild liegt auf dem Disk 'public'  -> direkt über /storage erreichbar
     * Gibt null zurück, wenn kein Bild vorhanden ist.
     */
    protected function imageUrl(Marker $marker): ?string
    {
        $raw = $marker->{self::IMAGE_COLUMN} ?? null;

        if (!$raw) {
            return null;
        }

        $raw  = (string) $raw;
        $path = ltrim(parse_url($raw, PHP_URL_PATH) ?: $raw, '/');

        if ($marker->type === 'private') {
            return route('media.marker.web', [
                'userId'   => $marker->user_id,
                'filename' => basename($path),
            ], false);
        }

        // Öffentlich: Pfad relativ zum public-Disk (z. B. markers/xyz_marker.webp)
        $path = preg_replace('#^storage/#', '', $path);

        return '/storage/' . $path;
    }

    protected function colorForType(?string $type): string
    {
        return match ($type) {
            'activity' => '#3498db', // Schönes Blau für Aktivitäten
            'event'    => '#2ecc71', // Frisches Grün für öffentliche Events
            'private'  => '#9b59b6', // Elegantes Lila für private Marker
            default    => '#95a5a6', // Neutrales Grau als Fallback (Sicherheit)
        };
    }
}
