<?php

namespace App\Http\Controllers\Peserta;

use App\Enums\StatusKegiatan;
use App\Enums\StatusKelas;
use App\Http\Controllers\Controller;
use App\Models\KelasPelatihan;
use App\Services\KelayakanPendaftaran;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = KelasPelatihan::with('instruktur')->where('status', StatusKelas::Dibuka)
            ->orderBy('tanggal_mulai')->get();

        return view('peserta.kelas.index', compact('kelas'));
    }

    public function show(Request $request, KelasPelatihan $kelas, KelayakanPendaftaran $kelayakan)
    {
        abort_unless($kelas->status === StatusKelas::Dibuka, 404);
        $kelas->load(['instruktur', 'pertemuan']);

        return view('peserta.kelas.show', [
            'kelas' => $kelas,
            'alasanTidakLayak' => $kelayakan->periksa($request->user(), $kelas),
            'pilihanKegiatan' => StatusKegiatan::cases(),
        ]);
    }
}