<x-layout-tamu judul="Masuk">
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="label" for="email">Email</label>
            <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div>
            <label class="label" for="password">Password</label>
            <input class="input" id="password" name="password" type="password" required>
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="ingat"> Ingat saya</label>
        <button class="tombol w-full">Masuk</button>
    </form>
    <p class="mt-4 text-center text-sm text-slate-600">
        Belum punya akun peserta? <a class="font-semibold text-indigo-700" href="{{ route('register') }}">Daftar akun</a>
    </p>
</x-layout-tamu>