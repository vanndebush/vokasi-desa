<?php

namespace App\Http\Controllers\Instruktur;

use App\Enums\StatusKehadiran;
use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\Pertemuan;
use App\Services\PencatatanPresensi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PresensiController extends Controller
{
    public function edit(Request $request, Pertemuan $pertemuan)
    {
        $kelas = $pertemuan->kelas;
        abort_unless($kelas->instruktur_id === $request->user()->id, 403, 'Anda bukan instruktur kelas ini.');

        $peserta = $kelas->pendaftaran()
            ->whereIn('status', [StatusPendaftaran::Diterima, StatusPendaftaran::Lulus, StatusPendaftaran::TidakLulus])
            ->with('peserta')->orderBy('id')->get();
        $tercatat = $pertemuan->kehadiran()->pluck('status', 'pendaftaran_id');

        return view('instruktur.presensi', compact('pertemuan', 'kelas', 'peserta', 'tercatat'));
    }

    public function update(Request $request, Pertemuan $pertemuan, PencatatanPresensi $presensi)
    {
        $data = $request->validate([
            'kehadiran' => ['required', 'array', 'min:1'],
            'kehadiran.*.pendaftaran_id' => ['required', 'integer'],
            'kehadiran.*.status' => ['required', Rule::enum(StatusKehadiran::class)],
            'kehadiran.*.client_uuid' => ['nullable', 'uuid'],
        ]);

        $jumlah = $presensi->simpan($pertemuan, $request->user(), $data['kehadiran']);

        if ($request->expectsJson()) {
            return response()->json(['tersimpan' => $jumlah]);
        }

        return back()->with('sukses', "{$jumlah} data presensi tersimpan.");
    }
}