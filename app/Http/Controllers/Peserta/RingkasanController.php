<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Services\EvaluasiKelulusan;
use Illuminate\Http\Request;

class RingkasanController extends Controller
{
    public function index(Request $request, EvaluasiKelulusan $evaluasi)
    {
        $terbaru = $request->user()->pendaftaran()
            ->with(['kelas.pertemuan', 'kelas.instruktur', 'kehadiran', 'hasil'])
            ->latest('id')->first();

        return view('peserta.ringkasan', compact('terbaru', 'evaluasi'));
    }
}