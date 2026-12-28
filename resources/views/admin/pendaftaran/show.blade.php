@php use App\Enums\StatusPendaftaran; $profil = $pendaftaran->peserta->profil; @endphp
<x-layout :judul="'Pendaftaran '.$pendaftaran->nomor">
    <div class="grid gap-4 lg:grid-cols-3">
        <div class="kartu lg:col-span-2">
            <div class="mb-3 flex items-center gap-2">
                <h2 class="font-semibold">{{ $pendaftaran->peserta->name }}</h2>
                <x-badge :warna="$pendaftaran->status->warna()">{{ $pendaftaran->status->label() }}</x-badge>
            </div>
            <dl class="grid grid-cols-2 gap-2 text-sm">
                <dt class="text-slate-500">Kelas</dt><dd><a class="text-indigo-700" href="{{ route('admin.kelas.show', $kelas) }}">{{ $kelas->nama }}</a></dd>
                <dt class="text-slate-500">NIK</dt><dd>{{ $profil->nik }}</dd>
                <dt class="text-slate-500">Tanggal lahir</dt><dd>{{ $profil->tanggal_lahir->translatedFormat('d M Y') }} ({{ (int) $profil->tanggal_lahir->diffInYears($pendaftaran->created_at) }} th saat daftar)</dd>
                <dt class="text-slate-500">No. HP</dt><dd>{{ $profil->no_hp }}</dd>
                <dt class="text-slate-500">Menyatakan terdaftar DTSEN</dt><dd>{{ $pendaftaran->is_dtsen ? 'Ya' : 'Tidak' }}</dd>
                <dt class="text-slate-500">Kegiatan saat ini</dt><dd>{{ $pendaftaran->status_kegiatan->label() }}</dd>
                <dt class="text-slate-500">Skor prioritas</dt><dd class="font-semibold">{{ $pendaftaran->skor_prioritas }} / 100</dd>
                @if ($pendaftaran->alasan_penolakan)
                    <dt class="text-slate-500">Alasan penolakan</dt><dd>{{ $pendaftaran->alasan_penolakan }}</dd>
                @endif
            </dl>
            <p class="mt-3 text-xs text-slate-500">Status DTSEN adalah pernyataan peserta. Verifikasi bukti dilakukan admin di luar sistem; jika tidak terbukti, tolak pendaftaran dengan alasannya.</p>
        </div>
        <div class="kartu">
            <h2 class="mb-2 font-semibold">Kuota kelas</h2>
            <dl class="grid grid-cols-2 gap-1 text-sm">
                <dt class="text-slate-500">Sisa kursi</dt><dd>{{ $kelas->sisaKursi() }} dari {{ $kelas->kuota }}</dd>
                <dt class="text-slate-500">Cadangan DTSEN</dt><dd>{{ $kelas->kursiCadangan() }} kursi</dd>
                <dt class="text-slate-500">Sisa cadangan</dt><dd>{{ $kelas->sisaCadangan() }} kursi</dd>
                <dt class="text-slate-500">Status kelas</dt><dd>{{ $kelas->status->label() }}</dd>
            </dl>
        </div>
    </div>

    @if ($pendaftaran->status === StatusPendaftaran::Menunggu)
        <div class="kartu mt-4 grid gap-4 md:grid-cols-2">
            <form method="POST" action="{{ route('admin.pendaftaran.terima', $pendaftaran) }}">
                @csrf
                <h3 class="mb-2 font-semibold">Terima</h3>
                @if ($alasanTidakBoleh)
                    <p class="mb-2 rounded-lg bg-amber-50 p-2 text-sm text-amber-800">{{ $alasanTidakBoleh }}</p>
                @endif
                {{-- Tombol tetap bisa ditekan: server yang menolak, bukan antarmuka. --}}
                <button class="tombol">Terima pendaftaran</button>
            </form>
            <form method="POST" action="{{ route('admin.pendaftaran.tolak', $pendaftaran) }}">
                @csrf
                <h3 class="mb-2 font-semibold">Tolak</h3>
                <input class="input mb-2" name="alasan" placeholder="Alasan penolakan (wajib)" value="{{ old('alasan') }}">
                <button class="tombol-merah">Tolak pendaftaran</button>
            </form>
        </div>
    @endif

    <div class="kartu mt-4">
        <h2 class="mb-2 font-semibold">Riwayat status</h2>
        <x-riwayat :riwayat="$pendaftaran->riwayatStatus" />
    </div>
</x-layout>