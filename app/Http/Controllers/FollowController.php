<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function store(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 403);

        $request->user()->followings()->syncWithoutDetaching([$user->getKey()]);

        return back()->with('status', 'Kamu mengikuti ' . $user->name . '.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 403);

        $request->user()->followings()->detach($user->getKey());

        return back()->with('status', 'Kamu berhenti mengikuti ' . $user->name . '.');
    }
}
