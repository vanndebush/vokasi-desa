<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Peran;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class InstrukturController extends Controller
{
    public function index()
    {
        $instruktur = User::where('peran', Peran::Instruktur)->withCount('kelasDiampu')->orderBy('name')->get();

        return view('admin.instruktur.index', compact('instruktur'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', Password::min(8)],
        ]);

        User::create($data + ['peran' => Peran::Instruktur]);

        return back()->with('sukses', 'Akun instruktur dibuat.');
    }
}