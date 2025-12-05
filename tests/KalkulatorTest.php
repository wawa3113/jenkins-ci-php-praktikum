<?php
// File: tests/KalkulatorTest.php
// Unit testing untuk fungsi kalkulator

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../index.php';

class KalkulatorTest extends TestCase
{
    public function testPenjumlahan()
    {
        $hasil = kalkulator(10, 5, 'tambah');
        $this->assertEquals(15, $hasil, "10 + 5 harus sama dengan 15");
    }
    
    public function testPengurangan()
    {
        $hasil = kalkulator(10, 5, 'kurang');
        $this->assertEquals(5, $hasil, "10 - 5 harus sama dengan 5");
    }
    
    public function testPerkalian()
    {
        $hasil = kalkulator(10, 5, 'kali');
        $this->assertEquals(50, $hasil, "10 * 5 harus sama dengan 50");
    }
    
    public function testPembagian()
    {
        $hasil = kalkulator(10, 5, 'bagi');
        $this->assertEquals(2, $hasil, "10 / 5 harus sama dengan 2");
    }
    
    public function testPembagianDenganNol()
    {
        $hasil = kalkulator(10, 0, 'bagi');
        $this->assertEquals("Tidak bisa membagi dengan nol", $hasil);
    }
    
    public function testOperasiTidakValid()
    {
        $hasil = kalkulator(10, 5, 'modulus');
        $this->assertEquals("Operasi tidak valid", $hasil);
    }
}
?>
