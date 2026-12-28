@php use App\Enums\StatusPendaftaran; @endphp
<x-layout judul="Pendaftaran">
    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <select name="kelas" class="input w-auto" onchange="this.form.submit()">
            <option value="">Semua kelas</option>
            @foreach ($semuaKelas as $k)
                <option value="{{ $k->id }}" @selected(request('kelas') == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
        <select name="status" class="input w-auto" onchange="this.form.submit()">
            @foreach (StatusPendaftaran::cases() as $s)
                <option value="{{ $s->value }}" @selected($status === $s->value)>{{ $s->label() }}</option>
            @endforeach
            <option value="semua" @selected($status === 'semua')>Semua status</option>
        </select>
    </form>
    <div class="kartu overflow-x-auto p-0">
        <table class="tabel">
            <thead><tr><th>No.</th><th>Peserta</th><th>Kelas</th><th>DTSEN</th><th>NEET</th><th>Skor</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($pendaftaran as $d)
                    <tr>
                        <td>{{ $d->nomor }}</td>
                        <td>{{ $d->peserta->name }}</td>
                        <td>{{ $d->kelas->nama }}</td>
                        <td>{{ $d->is_dtsen ? 'Ya' : 'Tidak' }}</td>
                        <td>{{ $d->isNeet() ? 'Ya' : 'Tidak' }}</td>
                        <td class="font-semibold">{{ $d->skor_prioritas }}</td>
                        <td><x-badge :warna="$d->status->warna()">{{ $d->status->label() }}</x-badge></td>
                        <td><a class="text-sm font-semibold text-indigo-700" href="{{ route('admin.pendaftaran.show', $d) }}">Periksa</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-slate-500">Tidak ada pendaftaran dengan filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>