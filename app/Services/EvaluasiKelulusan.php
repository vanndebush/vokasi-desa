<?php

namespace App\Services;

use App\Enums\StatusKehadiran;
use App\Enums\StatusKelas;
use App\Enums\StatusPendaftaran;
use App\Exceptions\AturanBisnisException;
use App\Models\HasilPelatihan;
use App\Models\KelasPelatihan;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EvaluasiKelulusan
{
    public function persentaseHadir(Pendaftaran $pendaftaran): float
    {
        $total = $pendaftaran->kelas->pertemuan()->count();
        if ($total === 0) {
            return 0.0;
        }
        $hadir = $pendaftaran->kehadiran()->where('status', StatusKehadiran::Hadir)->count();

        return round($hadir / $total * 100, 2);
    }

    public function nilaiAkhir(int $nilaiTugas, int $nilaiPraktik): float
    {
        return ($nilaiTugas + $nilaiPraktik) / 2;
    }

    public function lulus(float $persentaseHadir, float $nilaiAkhir): bool
    {
        return $persentaseHadir >= config('vokasi.min_persen_hadir')
            && $nilaiAkhir >= config('vokasi.min_nilai_akhir');
    }

    public function simpanNilai(Pendaftaran $pendaftaran, User $instruktur, int $nilaiTugas, int $nilaiPraktik): void
    {
        $kelas = $pendaftaran->kelas;

        if ($kelas->instruktur_id !== $instruktur->id) {
            throw new AturanBisnisException('Anda bukan instruktur kelas ini.');
        }
        if ($kelas->status !== StatusKelas::Berjalan) {
            throw new AturanBisnisException('Nilai hanya bisa diisi saat kelas berjalan (setelah finalisasi, nilai terkunci).');
        }
        if ($pendaftaran->status !== StatusPendaftaran::Diterima) {
            throw new AturanBisnisException('Nilai hanya bisa diisi untuk peserta yang diterima.');
        }

        HasilPelatihan::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id],
            ['nilai_tugas' => $nilaiTugas, 'nilai_praktik' => $nilaiPraktik],
        );
    }

    public function kekuranganFinalisasi(KelasPelatihan $kelas): array
    {
        $kurang = [];
        $pertemuan = $kelas->pertemuan()->get();
        $peserta = $kelas->pendaftaran()->where('status', StatusPendaftaran::Diterima)
            ->with(['peserta', 'hasil', 'kehadiran'])->get();

        foreach ($pertemuan as $i => $p) {
            $tercatat = $peserta->filter(fn ($d) => $d->kehadiran->contains('pertemuan_id', $p->id))->count();
            if ($tercatat < $peserta->count()) {
                $kurang[] = 'Presensi pertemuan '.($i + 1).' ('.$p->tanggal->translatedFormat('d M Y').') belum lengkap.';
            }
        }

        foreach ($peserta as $d) {
            if (! $d->hasil?->nilaiLengkap()) {
                $kurang[] = "Nilai {$d->peserta->name} belum lengkap.";
            }
        }

        return $kurang;
    }

    public function finalisasi(KelasPelatihan $kelas, User $instruktur): void
    {
        if ($kelas->instruktur_id !== $instruktur->id) {
            throw new AturanBisnisException('Anda bukan instruktur kelas ini.');
        }

        $kurang = $this->kekuranganFinalisasi($kelas);
        if ($kurang !== []) {
            throw new AturanBisnisException('Finalisasi ditolak. '.implode(' ', $kurang));
        }

        DB::transaction(function () use ($kelas, $instruktur) {
            $kelas->pindahStatus(StatusKelas::Selesai, $instruktur, 'Finalisasi oleh instruktur');

            $urut = 0;
            $kelas->pendaftaran()->where('status', StatusPendaftaran::Diterima)
                ->orderBy('id')->get()
                ->each(function (Pendaftaran $d) use ($kelas, &$urut) {
                    $hasil = $d->hasil;
                    $persen = $this->persentaseHadir($d);
                    $akhir = $this->nilaiAkhir($hasil->nilai_tugas, $hasil->nilai_praktik);
                    $lulus = $this->lulus($persen, $akhir);

                    $hasil->persentase_hadir = $persen;
                    $hasil->nilai_akhir = $akhir;
                    if ($lulus) {
                        $urut++;
                        $hasil->nomor_sertifikat = sprintf('VD/%s/K%03d/%03d', now()->format('Y'), $kelas->id, $urut);
                    }
                    $hasil->save();

                    $d->pindahStatus(
                        $lulus ? StatusPendaftaran::Lulus : StatusPendaftaran::TidakLulus,
                        null,
                        "Hadir {$persen}%, nilai akhir {$akhir}",
                    );
                });
        });
    }
}