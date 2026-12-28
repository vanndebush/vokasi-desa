<?php

namespace Tests\Feature;

use App\Enums\Peran;
use Tests\TestCase;

class BatasPercobaanLoginTest extends TestCase
{
    public function test_percobaan_keenam_diblokir_walau_password_benar(): void
    {
        $user = $this->buatUser(Peran::Admin);

        for ($i = 1; $i <= 5; $i++) {
            $this->post(route('login'), ['email' => $user->email, 'password' => 'salah'])
                ->assertSessionHasErrors(['email' => 'Email atau password salah.']);
        }

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_percobaan_keempat_yang_benar_tetap_bisa_masuk(): void
    {
        $user = $this->buatUser(Peran::Admin);

        for ($i = 1; $i <= 4; $i++) {
            $this->post(route('login'), ['email' => $user->email, 'password' => 'salah']);
        }

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('beranda'));
        $this->assertAuthenticatedAs($user);
    }
}