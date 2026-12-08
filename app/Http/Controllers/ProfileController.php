<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('profile.index', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:25'],
        ]);

        $user = Auth::user();

        $user->nama = $request->nama;
        $user->no_hp = $request->no_hp;

        $user->save();

        return redirect()
            ->route('profile')
            ->with('success', 'Profil berhasil disimpan.');
    }
}