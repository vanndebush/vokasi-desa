<?php

namespace App\Http\Controllers\Peserta;

use App\Enums\StatusKegiatan;
use App\Http\Controllers\Controller;
use App\Models\KelasPelatihan;
use App\Services\KelayakanPendaftaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $pendaftaran = $request->user()->pendaftaran()->with(['kelas', 'hasil'])->latest('id')->get();

        return view('peserta.pendaftaran', compact('pendaftaran'));
    }

    public function store(Request $request, KelasPelatihan $kelas, KelayakanPendaftaran $kelayakan)
    {
        $data = $request->validate([
            'status_kegiatan' => ['required', Rule::enum(StatusKegiatan::class)],
            'pernyataan' => ['accepted'],
        ], ['pernyataan.accepted' => 'Centang pernyataan bahwa data yang Anda isi benar.']);

        $pendaftaran = $kelayakan->daftarkan(
            $request->user(), $kelas, $request->boolean('is_dtsen'), StatusKegiatan::from($data['status_kegiatan'])
        );

        return redirect()->route('peserta.ringkasan')
            ->with('sukses', "Pendaftaran {$pendaftaran->nomor} terkirim dan menunggu keputusan admin.");
    }
}