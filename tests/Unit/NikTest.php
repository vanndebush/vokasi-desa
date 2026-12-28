<?php

namespace Tests\Unit;

use App\Support\Nik;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;

class NikTest extends TestCase
{
    public function test_nik_laki_laki_cocok_dengan_tanggal_lahir(): void
    {
        $this->assertTrue((new Nik('3374011208000003'))->cocokDenganTanggalLahir(Carbon::parse('2000-08-12')));
    }

    public function test_nik_perempuan_tanggal_ditambah_40(): void
    {
        $nik = new Nik('3374015208000003');
        $this->assertTrue($nik->cocokDenganTanggalLahir(Carbon::parse('2000-08-12')));
        $this->assertSame('P', $nik->jenisKelamin());
    }

    public function test_nik_tidak_cocok_dengan_tanggal_lahir(): void
    {
        $this->assertFalse((new Nik('3374011208000003'))->cocokDenganTanggalLahir(Carbon::parse('2000-08-13')));
    }

    public function test_nik_15_digit_tidak_valid(): void
    {
        $this->assertFalse((new Nik('337401120800003'))->formatValid());
    }
}