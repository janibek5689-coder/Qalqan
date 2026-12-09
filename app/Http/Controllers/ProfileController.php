<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Профиль: көру, өңдеу, сурет жүктеу
class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()->load('unit');
        $stats = [
            'count' => $user->assessments()->count(),
            'last' => $user->assessments()->latest('id')->first(),
            'avg' => (int) round($user->assessments()->avg('resilience_index') ?? 0),
        ];

        return view('profile.show', compact('user', 'stats'));
    }

    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user(), 'units' => Unit::orderBy('name')->get()]);
    }

    public function update(ProfileRequest $request)
    {
        $user = $request->user();
        $data = $request->safe()->except(['avatar', 'remove_avatar']);

        if ($request->boolean('remove_avatar') && $user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $data['avatar'] = null;
        }
        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return redirect()->route('profile.show')->with('success', 'Профиль жаңартылды.');
    }
}
