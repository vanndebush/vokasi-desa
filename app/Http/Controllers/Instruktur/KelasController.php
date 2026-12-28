<?php

namespace App\Http\Controllers\Instruktur;

use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\KelasPelatihan;
use App\Services\EvaluasiKelulusan;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $kelas = $request->user()->kelasDiampu()->withCount('pertemuan')->latest('tanggal_mulai')->get();

        return view('instruktur.kelas.index', compact('kelas'));
    }

    public function show(Request $request, KelasPelatihan $kelas, EvaluasiKelulusan $evaluasi)
    {
        abort_unless($kelas->instruktur_id === $request->user()->id, 403, 'Anda bukan instruktur kelas ini.');

        $kelas->load(['pertemuan.kehadiran']);
        $peserta = $kelas->pendaftaran()
            ->whereIn('status', [StatusPendaftaran::Diterima, StatusPendaftaran::Lulus, StatusPendaftaran::TidakLulus])
            ->with(['peserta', 'hasil', 'kehadiran'])->orderBy('id')->get();

        return view('instruktur.kelas.show', [
            'kelas' => $kelas,
            'peserta' => $peserta,
            'evaluasi' => $evaluasi,
            'kekurangan' => $evaluasi->kekuranganFinalisasi($kelas),
        ]);
    }

    public function finalisasi(Request $request, KelasPelatihan $kelas, EvaluasiKelulusan $evaluasi)
    {
        $evaluasi->finalisasi($kelas, $request->user());

        return back()->with('sukses', 'Kelas difinalisasi. Status kelulusan peserta sudah ditetapkan.');
    }
}