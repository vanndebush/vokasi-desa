<?php

namespace App\Http\Controllers;

use App\Enums\Peran;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function __invoke(Request $request)
    {
        return match ($request->user()->peran) {
            Peran::Admin => redirect()->route('admin.kelas.index'),
            Peran::Instruktur => redirect()->route('instruktur.kelas.index'),
            Peran::Peserta => redirect()->route('peserta.ringkasan'),
        };
    }
}