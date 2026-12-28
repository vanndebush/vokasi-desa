<x-layout-tamu judul="Buat akun peserta">
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label class="label" for="name">Nama lengkap (sesuai KTP)</label>
            <input class="input" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label class="label" for="nik">NIK</label>
            <input class="input" id="nik" name="nik" value="{{ old('nik') }}" inputmode="numeric" maxlength="16" required>
            <p class="mt-1 text-xs text-slate-500">16 digit. Digit ke-7 sampai ke-12 harus cocok dengan tanggal lahir.</p>
        </div>
        <div>
            <label class="label" for="tanggal_lahir">Tanggal lahir</label>
            <input class="input" id="tanggal_lahir" name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir') }}" required>
        </div>
        <div>
            <label class="label" for="no_hp">Nomor HP</label>
            <input class="input" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" required>
        </div>
        <div>
            <label class="label" for="email">Email</label>
            <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label class="label" for="password">Password (minimal 8 karakter)</label>
            <input class="input" id="password" name="password" type="password" required>
        </div>
        <div>
            <label class="label" for="password_confirmation">Ulangi password</label>
            <input class="input" id="password_confirmation" name="password_confirmation" type="password" required>
        </div>
        <label class="flex items-start gap-2 text-sm">
            <input type="checkbox" name="persetujuan" class="mt-1" @checked(old('persetujuan'))>
            Saya menyetujui penggunaan data saya untuk keperluan pendaftaran pelatihan.
        </label>
        <button class="tombol w-full">Buat akun</button>
    </form>
    <p class="mt-4 text-center text-sm text-slate-600">
        Sudah punya akun? <a class="font-semibold text-indigo-700" href="{{ route('login') }}">Masuk</a>
    </p>
</x-layout-tamu>