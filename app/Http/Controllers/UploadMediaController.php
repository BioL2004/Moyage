<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\{Auth, Hash, Storage, DB, Log};
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Models\User;
use App\Support\MediaPath;
use App\Models\Post;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class UploadMediaController extends Controller
{
    /**
     * Update the user profile and media.
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'current_password'   => ['required', 'string'],
            'username'           => ['nullable', 'string', 'max:255'],
            'email'              => ['nullable', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'first_name'         => ['nullable', 'string', 'max:255'],
            'last_name'          => ['nullable', 'string', 'max:255'],
            'city'               => ['nullable', 'string', 'max:255'],
            'dark_mode'          => ['nullable', 'boolean'],
            'is_business'        => ['nullable', 'boolean'],
            'font_family'        => ['nullable', 'string', 'max:100'],
            'avatar'             => ['nullable', 'image', 'max:2048'],
            'background'         => ['nullable', 'image', 'max:4096'],
            'cropped_avatar'     => ['nullable', 'string'],
            'cropped_background' => ['nullable', 'string'],
            'restore_avatar'     => ['nullable', 'string'],
            'restore_background' => ['nullable', 'string'],
            'delete_avatars'     => ['nullable', 'string'],
            'delete_backgrounds' => ['nullable', 'string'],
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Das Passwort ist nicht korrekt.']);
        }

        try {
            DB::transaction(function () use ($request, $validated, $user) {
                // 1. User Stammdaten
                $user->update(array_filter([
                    'name'  => $validated['username'] ?? null,
                    'email' => $validated['email'] ?? null,
                ]));

                // 2. Archive Handling (Delete & Restore)
                $this->handleArchiveActions($request, $user->id);

                // 3. New Media Uploads
                if ($request->filled('cropped_avatar')) {
                    $this->processAndArchive($user->id, $request->cropped_avatar, 'avatar', true);
                } elseif ($request->hasFile('avatar')) {
                    $this->processAndArchive($user->id, $request->file('avatar'), 'avatar', false);
                }

                if ($request->filled('cropped_background')) {
                    $this->processAndArchive($user->id, $request->cropped_background, 'background', true);
                } elseif ($request->hasFile('background')) {
                    $this->processAndArchive($user->id, $request->file('background'), 'background', false);
                }

                // 4. Update Profile Data
                $user->profile()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'first_name'  => $validated['first_name'] ?? null,
                        'last_name'   => $validated['last_name'] ?? null,
                        'city'        => $validated['city'] ?? null,
                        'darkmode'    => $request->boolean('dark_mode'),
                        'is_business' => $request->boolean('is_business'),
                        'font'        => $validated['font_family'] ?? 'Standard',
                    ]
                );
            });

            return back()->with('status', 'profile-updated');
        } catch (Throwable $e) {
            Log::error('Update failed for user ' . $user->id . ': ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            return back()->withErrors([
                'error' => 'Fehler beim Speichern der Daten. Bitte versuchen Sie es später erneut.',
            ]);
        }
    }

    /**
     * @param Request $request
     * @param int|string $userId
     * @return void
     */

    private function handleArchiveActions(Request $request, $userId): void
    {
        foreach (['avatars', 'backgrounds'] as $pluralType) {
            $field = "delete_{$pluralType}";
            if ($request->filled($field)) {
                $files = json_decode($request->input($field), true);
                if (!is_array($files)) {
                    continue;
                }

                $type = ($pluralType === 'avatars') ? 'avatar' : 'background';
                $dir = ($type === 'avatar')
                    ? MediaPath::avatarHistoryDir($userId)
                    : MediaPath::backgroundHistoryDir($userId);

                foreach ($files as $file) {
                    $cleanFile = basename($file);
                    $fullPath = trim($dir, '/') . '/' . $cleanFile;
                    if (Storage::disk('private')->exists($fullPath)) {
                        Storage::disk('private')->delete($fullPath);
                    }
                }
            }
        }

        foreach (['avatar', 'background'] as $type) {
            $field = "restore_{$type}";
            if ($request->filled($field)) {
                $cleanFile = basename($request->input($field));
                $historyDir = ($type === 'avatar')
                    ? MediaPath::avatarHistoryDir($userId)
                    : MediaPath::backgroundHistoryDir($userId);
                $historyPath = trim($historyDir, '/') . '/' . $cleanFile;

                if (Storage::disk('private')->exists($historyPath)) {
                    $content = Storage::disk('private')->get($historyPath);
                    $this->saveToDestinations($userId, $type, $content);
                }
            }
        }
    }

    /**
     * @param int|string $userId
     * @param mixed $source
     * @param string $type
     * @param bool $isBase64
     * @return void
     */

    private function processAndArchive($userId, $source, string $type, bool $isBase64 = false): void
    {
        $manager = new ImageManager(new Driver());
        $image = $manager->read($source);

        if (!$isBase64 && $type === 'background' && $image->width() > 1920) {
            $image->scale(width: 1920);
        }

        $encoded = (string) $image->toWebp(85);
        $archivePath = ($type === 'avatar') ? MediaPath::avatarHistory($userId) : MediaPath::backgroundHistory($userId);
        Storage::disk('private')->put($archivePath, $encoded);

        $this->saveToDestinations($userId, $type, $encoded);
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

        $viewerLevel = $viewer?->profile?->getRelationshipLevelWith($post->user) ?? 1;

        if ($viewerLevel < $post->visibility_level) {
            abort(403, 'Privater Inhalt');
        }

        $disk = ($post->visibility_level >= 3) ? 'private' : 'public';
        $folder = $request->has('thumb') ? 'posts/thumbs/' : 'posts/';

        return response()->file(Storage::disk($disk)->path($folder . $post->filename));
    }

    /**
     * Save the image content to private and public destinations.
     *
     * @param int|string $userId
     * @param string $type
     * @param string $content
     * @return void
     */

    private function saveToDestinations($userId, string $type, string $content): void
    {
        // 1. Private disk storage
        $privatePath = ($type === 'avatar') ? MediaPath::avatar($userId) : MediaPath::background($userId);
        Storage::disk('private')->put($privatePath, $content);

        // 2. Public disk storage (via Laravel Storage abstraction)
        $publicFolder = ($type === 'avatar') ? 'avatars' : 'backgrounds';
        $publicPath = "user_data/{$publicFolder}/user_{$userId}.webp";

        Storage::disk('public')->put($publicPath, $content);
    }
}
