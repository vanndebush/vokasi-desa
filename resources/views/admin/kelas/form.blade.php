<x-layout :judul="$kelas->exists ? 'Ubah kelas' : 'Buat kelas baru'">
    <form method="POST" action="{{ $kelas->exists ? route('admin.kelas.update', $kelas) : route('admin.kelas.store') }}" class="kartu grid gap-4 md:grid-cols-2">
        @csrf
        @if ($kelas->exists) @method('PUT') @endif
        <div class="md:col-span-2">
            <label class="label" for="nama">Nama kelas</label>
            <input class="input" id="nama" name="nama" value="{{ old('nama', $kelas->nama) }}" required>
        </div>
        <div class="md:col-span-2">
            <label class="label" for="deskripsi">Deskripsi</label>
            <textarea class="input" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $kelas->deskripsi) }}</textarea>
        </div>
        <div>
            <label class="label" for="instruktur_id">Instruktur</label>
            <select class="input" id="instruktur_id" name="instruktur_id" required>
                @foreach ($instruktur as $i)
                    <option value="{{ $i->id }}" @selected(old('instruktur_id', $kelas->instruktur_id) == $i->id)>{{ $i->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label" for="kuota">Kuota peserta</label>
            <input class="input" id="kuota" name="kuota" type="number" min="1" max="100" value="{{ old('kuota', $kelas->kuota) }}" required>
            <p class="mt-1 text-xs text-slate-500">{{ config('vokasi.persen_afirmatif') }}% kuota (dibulatkan ke atas) dicadangkan untuk peserta DTSEN.</p>
        </div>
        <div>
            <label class="label" for="tanggal_mulai">Tanggal mulai</label>
            <input class="input" id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ old('tanggal_mulai', $kelas->tanggal_mulai?->toDateString()) }}" required>
        </div>
        <div>
            <label class="label" for="tanggal_selesai">Tanggal selesai</label>
            <input class="input" id="tanggal_selesai" name="tanggal_selesai" type="date" value="{{ old('tanggal_selesai', $kelas->tanggal_selesai?->toDateString()) }}" required>
        </div>
        <div class="md:col-span-2">
            <label class="label" for="lokasi">Lokasi</label>
            <input class="input" id="lokasi" name="lokasi" value="{{ old('lokasi', $kelas->lokasi ?? 'Balai Desa') }}" required>
        </div>
        <div class="flex gap-2 md:col-span-2">
            <button class="tombol">Simpan</button>
            <a class="tombol-garis" href="{{ $kelas->exists ? route('admin.kelas.show', $kelas) : route('admin.kelas.index') }}">Batal</a>
        </div>
    </form>
</x-layout>