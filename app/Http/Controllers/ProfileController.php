<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\MediaPath;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Zeigt das Profil eines Users an.
     *
     * @param User $user
     * @return View
     */
    public function show(User $user): View
    {
        /** @var \App\Models\User|null $visitor */
        $visitor = Auth::user();

        // Prüfung: Folgt der Besucher diesem User bereits?
        $isFollowing = $visitor ? $visitor->relationships()
            ->where('target_id', $user->id)
            ->exists() : false;

        $accessLevel = 1;

        if ($visitor) {
            if ($visitor->id === $user->id) {
                $accessLevel = 5;
            } elseif ($isFollowing) {
                $accessLevel = 2;
            }

            //Freunde und Familie kommen noch
        }

        /** @var \App\Models\Post|\Illuminate\Database\Eloquent\Builder $postsQuery */
        $postsQuery = Post::where('user_id', $user->id);

        $posts = $postsQuery->visibleFor($accessLevel)
            ->latest()
            ->get();

        return view('profile.show', compact(
            'user',
            'isFollowing',
            'posts'
        ));
    }

    /**
     * @return View
     */
    public function edit(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->load('profile');

        // Dateinamen bereinigen für die Historie
        $avatarFiles = array_map('basename', Storage::disk('private')->files(MediaPath::avatarHistoryDir($user->id)));
        $backgroundFiles = array_map('basename', Storage::disk('private')
            ->files(MediaPath::backgroundHistoryDir($user->id)));

        // Regionen laden
        $path = resource_path("json/regions/germany/germany.json");
        $region = [];

        if (File::exists($path)) {
            $region = json_decode(File::get($path), true) ?? [];
        }

        return view('profile.settings', compact(
            'user',
            'region',
            'avatarFiles',
            'backgroundFiles'
        ));
    }
}
