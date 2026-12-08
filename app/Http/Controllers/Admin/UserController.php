<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()
            ->select([
                'id_user',
                'nama',
                'email',
                'alamat',
                'role',
            ]);

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                    ->orWhere('email', 'like', "%{$cari}%");
            });
        }

        $users = $query
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.user.index', compact('users'));
    }
}
