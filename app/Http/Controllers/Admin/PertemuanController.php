<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KelasPelatihan;
use App\Models\Pertemuan;
use App\Services\PengelolaanKelas;
use Illuminate\Http\Request;

class PertemuanController extends Controller
{
    public function store(Request $request, KelasPelatihan $kelas, PengelolaanKelas $pengelolaan)
    {
        $pengelolaan->pastikanBisaDiubah($kelas);

        $data = $request->validate([
            'tanggal' => ['required', 'date', 'after_or_equal:'.$kelas->tanggal_mulai->toDateString(),
                'before_or_equal:'.$kelas->tanggal_selesai->toDateString()],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'topik' => ['required', 'string', 'max:150'],
        ], [
            'tanggal.after_or_equal' => 'Tanggal pertemuan harus di dalam periode kelas.',
            'tanggal.before_or_equal' => 'Tanggal pertemuan harus di dalam periode kelas.',
        ]);

        $kelas->pertemuan()->create($data);

        return back()->with('sukses', 'Pertemuan ditambahkan.');
    }

    public function destroy(Pertemuan $pertemuan, PengelolaanKelas $pengelolaan)
    {
        $pengelolaan->pastikanBisaDiubah($pertemuan->kelas);
        $pertemuan->delete();

        return back()->with('sukses', 'Pertemuan dihapus.');
    }
}