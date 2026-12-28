<x-layout :judul="$kelas->nama">
    <div class="grid gap-4 lg:grid-cols-3">
        <div class="kartu lg:col-span-2">
            <p class="text-sm text-slate-700">{{ $kelas->deskripsi }}</p>
            <dl class="mt-3 grid grid-cols-2 gap-2 text-sm">
                <dt class="text-slate-500">Instruktur</dt><dd>{{ $kelas->instruktur->name }}</dd>
                <dt class="text-slate-500">Periode</dt><dd>{{ $kelas->tanggal_mulai->translatedFormat('d M Y') }} – {{ $kelas->tanggal_selesai->translatedFormat('d M Y') }}</dd>
                <dt class="text-slate-500">Lokasi</dt><dd>{{ $kelas->lokasi }}</dd>
                <dt class="text-slate-500">Kuota</dt><dd>{{ $kelas->kuota }} peserta ({{ $kelas->kursiCadangan() }} kursi dicadangkan untuk peserta DTSEN)</dd>
                <dt class="text-slate-500">Syarat</dt><dd>Usia {{ config('vokasi.usia_min') }}–{{ config('vokasi.usia_maks') }} tahun, NIK wilayah {{ config('vokasi.kode_wilayah') }}</dd>
            </dl>
            <h3 class="mb-1 mt-4 font-semibold">Jadwal</h3>
            <ul class="text-sm">
                @foreach ($kelas->pertemuan as $p)
                    <li>{{ $loop->iteration }}. {{ $p->tanggal->translatedFormat('D, d M Y') }} · {{ $p->jam() }} · {{ $p->topik }}</li>
                @endforeach
            </ul>
        </div>

        <form method="POST" action="{{ route('peserta.pendaftaran.store', $kelas) }}" class="kartu space-y-3">
            @csrf
            <h2 class="font-semibold">Formulir pendaftaran</h2>
            @if ($alasanTidakLayak)
                <div class="rounded-lg bg-amber-50 p-3 text-sm text-amber-800">
                    Anda belum memenuhi syarat:
                    <ul class="list-inside list-disc">@foreach ($alasanTidakLayak as $a) <li>{{ $a }}</li> @endforeach</ul>
                </div>
            @endif
            <div>
                <label class="label" for="status_kegiatan">Kegiatan Anda saat ini</label>
                <select class="input" id="status_kegiatan" name="status_kegiatan" required>
                    @foreach ($pilihanKegiatan as $k)
                        <option value="{{ $k->value }}" @selected(old('status_kegiatan') === $k->value)>{{ $k->label() }}</option>
                    @endforeach
                </select>
            </div>
            <label class="flex items-start gap-2 text-sm">
                <input type="checkbox" name="is_dtsen" value="1" class="mt-1" @checked(old('is_dtsen'))>
                Keluarga saya terdaftar di DTSEN (Data Tunggal Sosial dan Ekonomi Nasional). Bukti akan diperiksa petugas.
            </label>
            <label class="flex items-start gap-2 text-sm">
                <input type="checkbox" name="pernyataan" class="mt-1">
                Saya menyatakan data yang saya isi benar.
            </label>
            {{-- Tombol tidak disembunyikan: server tetap memeriksa ulang syaratnya. --}}
            <button class="tombol w-full">Kirim pendaftaran</button>
        </form>
    </div>
</x-layout>