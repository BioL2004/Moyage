<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use App\Support\MediaPath;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MediaController extends Controller
{
    /**
     * Liefert Bilder aus der History (dem Archiv) aus.
     *
     * @param int $userId
     * @param string $type
     * @param string $filename
     * @return BinaryFileResponse
     */
    public function history(int $userId, string $type, string $filename): BinaryFileResponse
    {
        $realFileName = basename($filename);

        $historyDir = ($type === 'avatar')
            ? MediaPath::avatarHistoryDir($userId)
            : MediaPath::backgroundHistoryDir($userId);

        $fullPath = $historyDir . '/' . $realFileName;

        if (Storage::disk('private')->exists($fullPath)) {
            return response()->file(Storage::disk('private')->path($fullPath));
        }

        abort(404, "Datei nicht gefunden in: private/" . $fullPath);
    }

    /**
     * @param string $filename
     * @param Request $request
     * @return BinaryFileResponse
     */
    public function post(string $filename, Request $request): BinaryFileResponse
    {
        /** @var Post $post */
        $post = Post::where('filename', $filename)->firstOrFail();

        /** @var User|null $viewer */
        $viewer = Auth::user();

        // Level-Check
        $viewerLevel = $viewer ? $viewer->profile->getRelationshipLevelWith($post->user) : 1;

        if ($viewerLevel < $post->visibility_level) {
            abort(403, 'Privater Inhalt');
        }

        // Ab Level 3 (Freunde) ist es privat
        $disk = ($post->visibility_level >= 3) ? 'private' : 'public';
        $folder = $request->has('thumb') ? 'posts/thumbs/' : 'posts/';

        return response()->file(Storage::disk($disk)->path($folder . $post->filename));
    }

    /**
     * Aktuelles Bild Fallback
     *
     * @param User|null $user
     * @param string $type
     * @return BinaryFileResponse
     */
    public function current(?User $user, string $type): BinaryFileResponse
    {
        if (!$user) {
            return $this->serveDefault($type);
        }

        $path = ($type === 'avatar')
            ? MediaPath::avatar($user->id)
            : MediaPath::background($user->id);

        if (Storage::disk('private')->exists($path)) {
            return response()->file(Storage::disk('private')->path($path));
        }

        return $this->serveDefault($type);
    }

    /**
     * Default Bilder
     *
     * @param string $type
     * @return BinaryFileResponse
     */
    private function serveDefault(string $type): BinaryFileResponse
    {
        // Pfade angepasst an deine Ordnerstruktur
        $default = ($type === 'background')
            ? 'users/default_user/default-background.png'
            : 'users/default_user/default-avatar.png';

        $disk = Storage::disk('local')->exists($default) ? 'local' : 'private';

        return response()->file(Storage::disk($disk)->path($default));
    }

    public function marker(int $userId, string $filename): BinaryFileResponse
    {
        $realFileName = basename($filename);
        $path = MediaPath::markerDir($userId) . '/' . $realFileName;

        // Nur der Besitzer darf sein Marker-Bild sehen.
        // (int)-Cast, weil Auth::id() je nach DB-Treiber ein String sein kann.
        if ((int) Auth::id() !== $userId) {
            abort(403, 'Kein Zugriff auf dieses Bild.');
        }

        if (Storage::disk('private')->exists($path)) {
            return response()->file(Storage::disk('private')->path($path));
        }

        abort(404, "Marker-Bild nicht gefunden: {$path}");
    }
}
