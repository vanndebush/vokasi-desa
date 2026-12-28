@props(['riwayat'])
<ol class="space-y-2 text-sm">
    @forelse ($riwayat as $r)
        <li class="border-l-2 border-indigo-200 pl-3">
            <span class="font-medium">{{ $r->dari ?? '—' }} → {{ $r->ke }}</span>
            <span class="text-slate-500">oleh {{ $r->namaPelaku() }}, {{ $r->created_at->translatedFormat('d M Y H:i') }}</span>
            @if ($r->catatan)
                <div class="text-slate-600">{{ $r->catatan }}</div>
            @endif
        </li>
    @empty
        <li class="text-slate-500">Belum ada riwayat.</li>
    @endforelse
</ol>