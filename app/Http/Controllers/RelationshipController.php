<?php

namespace App\Http\Controllers;

use App\Models\Relationship;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RelationshipController extends Controller
{
    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $me */
        $me = Auth::user();

        $targetId = $request->input('target_id');
        $type = $request->input('type');

        if (!$me || $me->id == $targetId) {
            return back()->with('error', 'Aktion nicht möglich.');
        }

        if ($type === 'none') {
            Relationship::query()
                ->where('user_id', $me->id)
                ->where('target_id', $targetId)
                ->delete();

            return back()->with('success', 'Nicht mehr abonniert!');
        }

        Relationship::query()->updateOrCreate(
            ['user_id' => $me->id, 'target_id' => $targetId],
            ['type' => 'subscriber']
        );

        return back()->with('success', 'Abonniert!');
    }
}
