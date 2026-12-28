<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Peran;
use App\Http\Controllers\Controller;
use App\Models\ProfilPeserta;
use App\Models\User;
use App\Support\Nik;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'nik' => ['required', 'digits:16', 'unique:profil_peserta,nik'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'no_hp' => ['required', 'regex:/^08\d{8,11}$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'persetujuan' => ['accepted'],
        ], [
            'nik.digits' => 'NIK harus 16 digit angka.',
            'nik.unique' => 'NIK ini sudah terdaftar.',
            'no_hp.regex' => 'Nomor HP diawali 08 dan berisi 10–13 digit.',
            'persetujuan.accepted' => 'Anda perlu menyetujui penggunaan data untuk pendaftaran pelatihan.',
        ]);

        $nik = new Nik($data['nik']);
        if (! $nik->cocokDenganTanggalLahir(Carbon::parse($data['tanggal_lahir']))) {
            return back()->withInput()->withErrors([
                'nik' => 'Digit ke-7 sampai ke-12 NIK tidak cocok dengan tanggal lahir.',
            ]);
        }

        $user = DB::transaction(function () use ($data, $nik) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'peran' => Peran::Peserta,
            ]);
            ProfilPeserta::create([
                'user_id' => $user->id,
                'nik' => $data['nik'],
                'tanggal_lahir' => $data['tanggal_lahir'],
                'jenis_kelamin' => $nik->jenisKelamin(),
                'no_hp' => $data['no_hp'],
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('peserta.ringkasan')->with('sukses', 'Akun berhasil dibuat. Selamat datang!');
    }
}