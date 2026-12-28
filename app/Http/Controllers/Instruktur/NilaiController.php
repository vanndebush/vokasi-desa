<?php

namespace App\Http\Controllers\Instruktur;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Services\EvaluasiKelulusan;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function update(Request $request, Pendaftaran $pendaftaran, EvaluasiKelulusan $evaluasi)
    {
        $data = $request->validate([
            'nilai_tugas' => ['required', 'integer', 'between:0,100'],
            'nilai_praktik' => ['required', 'integer', 'between:0,100'],
        ]);

        $evaluasi->simpanNilai($pendaftaran, $request->user(), $data['nilai_tugas'], $data['nilai_praktik']);

        return back()->with('sukses', "Nilai {$pendaftaran->peserta->name} tersimpan.");
    }
}