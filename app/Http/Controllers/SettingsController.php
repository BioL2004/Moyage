<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\MediaPath;
use Illuminate\Support\Facades\{Auth, File, Storage};
use Illuminate\Contracts\View\View;

class SettingsController extends Controller
{
    public function edit(?string $mode = null): View
    {
        /** @var User $user */
        $user = Auth::user();
        $user->load('profile');
        $mode ??= 'profile';

        $avatarFiles     = array_map('basename', Storage::disk('private')->files(MediaPath::avatarHistoryDir($user->id)));
        $backgroundFiles = array_map('basename', Storage::disk('private')->files(MediaPath::backgroundHistoryDir($user->id)));

        $region        = ['regions' => []];
        $bundeslaender = [];

        if ($mode === 'profile') {
            $path = resource_path("json/regions/germany/germany.json");
            if (File::exists($path)) {
                $decoded = json_decode(File::get($path), true);
                $region  = is_array($decoded) ? $decoded : ['regions' => []];

                // Bundesländer für das Dropdown aufbauen
                foreach ($region['regions'] ?? [] as $key => $data) {
                    if (in_array($key, ['metadata', 'viewBox', 'type', 'name'])) {
                        continue;
                    }
                    $bundeslaender[$key] = is_array($data) ? ($data['name'] ?? $key) : $key;
                }
            }
        }

        $data = [
            'user'            => $user,
            'mode'            => $mode,
            'region'          => $region,
            'avatarFiles'     => $avatarFiles,
            'backgroundFiles' => $backgroundFiles,
        ];

        return view('profile.settings', $data);
    }
}
