<x-layout judul="Instruktur">
    <div class="grid gap-4 lg:grid-cols-3">
        <div class="kartu overflow-x-auto p-0 lg:col-span-2">
            <table class="tabel">
                <thead><tr><th>Nama</th><th>Email</th><th>Kelas diampu</th></tr></thead>
                <tbody>
                    @foreach ($instruktur as $i)
                        <tr><td>{{ $i->name }}</td><td>{{ $i->email }}</td><td>{{ $i->kelas_diampu_count }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <form method="POST" action="{{ route('admin.instruktur.store') }}" class="kartu space-y-3">
            @csrf
            <h2 class="font-semibold">Tambah akun instruktur</h2>
            <input class="input" name="name" placeholder="Nama" value="{{ old('name') }}" required>
            <input class="input" name="email" type="email" placeholder="Email" value="{{ old('email') }}" required>
            <input class="input" name="password" type="password" placeholder="Password awal (min. 8)" required>
            <button class="tombol w-full">Simpan</button>
        </form>
    </div>
</x-layout>