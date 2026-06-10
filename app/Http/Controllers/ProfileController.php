<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     * Gabungkan semua logika di sini.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        
        return view('profile.profile', [
            'user' => $user,
            'scores' => [
                // Pastikan kolom-kolom ini ada di tabel users Anda
                'kelas3' => $user->score_kelas_3 ?? 0,
                'kelas4' => $user->score_kelas_4 ?? 0,
                'kelas5' => $user->score_kelas_5 ?? 0,
                'kelas6' => $user->score_kelas_6 ?? 0,
            ]
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}