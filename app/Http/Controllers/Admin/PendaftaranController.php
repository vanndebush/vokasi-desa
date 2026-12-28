<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\KelasPelatihan;
use App\Models\Pendaftaran;
use App\Services\KeputusanPendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', StatusPendaftaran::Menunggu->value);

        $pendaftaran = Pendaftaran::with(['peserta.profil', 'kelas'])
            ->when($request->filled('kelas'), fn ($q) => $q->where('kelas_id', $request->query('kelas')))
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->orderByDesc('skor_prioritas')->orderBy('created_at')
            ->get();

        return view('admin.pendaftaran.index', [
            'pendaftaran' => $pendaftaran,
            'semuaKelas' => KelasPelatihan::orderBy('nama')->get(),
            'status' => $status,
        ]);
    }

    public function show(Pendaftaran $pendaftaran, KeputusanPendaftaran $keputusan)
    {
        $pendaftaran->load(['peserta.profil', 'kelas', 'riwayatStatus.oleh', 'hasil']);

        return view('admin.pendaftaran.show', [
            'pendaftaran' => $pendaftaran,
            'kelas' => $pendaftaran->kelas,
            'alasanTidakBoleh' => $pendaftaran->status === StatusPendaftaran::Menunggu
                ? $keputusan->alasanTidakBolehDiterima($pendaftaran) : null,
        ]);
    }

    public function terima(Request $request, Pendaftaran $pendaftaran, KeputusanPendaftaran $keputusan)
    {
        $keputusan->terima($pendaftaran, $request->user());

        return back()->with('sukses', "Pendaftaran {$pendaftaran->nomor} diterima.");
    }

    public function tolak(Request $request, Pendaftaran $pendaftaran, KeputusanPendaftaran $keputusan)
    {
        $data = $request->validate(['alasan' => ['required', 'string', 'max:255']],
            ['alasan.required' => 'Alasan penolakan wajib diisi.']);

        $keputusan->tolak($pendaftaran, $request->user(), $data['alasan']);

        return back()->with('sukses', "Pendaftaran {$pendaftaran->nomor} ditolak.");
    }
}