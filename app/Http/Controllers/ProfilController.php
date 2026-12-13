<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        return view($user->isAdmin() ? 'admin.profil' : 'siswa.profil', compact('user'));
    }
}
