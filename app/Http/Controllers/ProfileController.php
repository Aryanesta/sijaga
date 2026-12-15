<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Support\Auth\ProfileReturn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

final class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'profileReturn' => ProfileReturn::resolve(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $attributes = $request->safe()->only([
            'name',
            'email',
            'license_number',
            'work_unit',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path !== null) {
                Storage::disk('public')->delete($user->avatar_path);
            }

            $attributes['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->fill($attributes);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Send a password reset link to the authenticated user's email.
     */
    public function sendPasswordResetLink(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! filled($user->email)) {
            return back()->withErrors([
                'email' => __('Alamat email akun belum tersedia.'),
            ]);
        }

        $status = Password::sendResetLink([
            'email' => $user->email,
        ]);

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', 'password-reset-link-sent')
            : back()->withErrors(['email' => __($status)]);
    }
}
