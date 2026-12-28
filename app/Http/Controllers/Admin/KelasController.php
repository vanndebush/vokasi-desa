<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Peran;
use App\Enums\StatusKelas;
use App\Enums\StatusPendaftaran;
use App\Http\Controllers\Controller;
use App\Models\KelasPelatihan;
use App\Models\User;
use App\Services\PengelolaanKelas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = KelasPelatihan::with('instruktur')
            ->withCount(['pendaftaran as jumlah_menunggu' => fn ($q) => $q->where('status', StatusPendaftaran::Menunggu)])
            ->latest('tanggal_mulai')->get();

        return view('admin.kelas.index', compact('kelas'));
    }

    public function create()
    {
        return view('admin.kelas.form', ['kelas' => new KelasPelatihan(), 'instruktur' => $this->daftarInstruktur()]);
    }

    public function store(Request $request)
    {
        $kelas = KelasPelatihan::create($this->validasi($request) + ['status' => StatusKelas::Draft]);
        $kelas->catatStatusAwal($request->user(), 'Kelas dibuat');

        return redirect()->route('admin.kelas.show', $kelas)->with('sukses', 'Kelas dibuat. Tambahkan pertemuan, lalu buka pendaftaran.');
    }

    public function show(KelasPelatihan $kelas)
    {
        $kelas->load(['instruktur', 'pertemuan', 'riwayatStatus.oleh',
            'pendaftaran' => fn ($q) => $q->with('peserta')->orderByDesc('skor_prioritas')->orderBy('created_at')]);

        return view('admin.kelas.show', compact('kelas'));
    }

    public function edit(KelasPelatihan $kelas, PengelolaanKelas $pengelolaan)
    {
        $pengelolaan->pastikanBisaDiubah($kelas);

        return view('admin.kelas.form', ['kelas' => $kelas, 'instruktur' => $this->daftarInstruktur()]);
    }

    public function update(Request $request, KelasPelatihan $kelas, PengelolaanKelas $pengelolaan)
    {
        $pengelolaan->pastikanBisaDiubah($kelas);
        $data = $this->validasi($request);

        if ($data['kuota'] < $kelas->jumlahDiterima()) {
            return back()->withInput()->withErrors(['kuota' => 'Kuota tidak boleh lebih kecil dari jumlah peserta yang sudah diterima.']);
        }

        $kelas->update($data);

        return redirect()->route('admin.kelas.show', $kelas)->with('sukses', 'Data kelas diperbarui.');
    }

    public function ubahStatus(Request $request, KelasPelatihan $kelas, PengelolaanKelas $pengelolaan)
    {
        $request->validate(['status' => ['required', Rule::enum(StatusKelas::class)]]);
        $pengelolaan->ubahStatus($kelas, StatusKelas::from($request->status), $request->user());

        return back()->with('sukses', 'Status kelas menjadi "'.$kelas->status->label().'".');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'lokasi' => ['required', 'string', 'max:150'],
            'instruktur_id' => ['required', Rule::exists('users', 'id')->where('peran', Peran::Instruktur->value)],
            'kuota' => ['required', 'integer', 'min:1', 'max:100'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ]);
    }

    private function daftarInstruktur()
    {
        return User::where('peran', Peran::Instruktur)->orderBy('name')->get();
    }
}