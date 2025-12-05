<?php
// File: index.php
// Program sederhana untuk testing Jenkins CI/CD

echo "=========================================\n";
echo "      JENKINS CI/CD PIPELINE - PHP\n";
echo "=========================================\n";
echo "Tanggal  : " . date('d-m-Y H:i:s') . "\n";
echo "Versi PHP: " . phpversion() . "\n";
echo "Server   : " . gethostname() . "\n";
echo "=========================================\n\n";

// Fungsi kalkulator sederhana
function kalkulator($a, $b, $operasi) {
    switch($operasi) {
        case 'tambah':
            return $a + $b;
        case 'kurang':
            return $a - $b;
        case 'kali':
            return $a * $b;
        case 'bagi':
            return ($b != 0) ? $a / $b : "Tidak bisa membagi dengan nol";
        default:
            return "Operasi tidak valid";
    }
}

// Demo penggunaan
echo "Demo Kalkulator:\n";
echo "10 + 5  = " . kalkulator(10, 5, 'tambah') . "\n";
echo "10 - 5  = " . kalkulator(10, 5, 'kurang') . "\n";
echo "10 * 5  = " . kalkulator(10, 5, 'kali') . "\n";
echo "10 / 5  = " . kalkulator(10, 5, 'bagi') . "\n\n";

echo "✅ Pipeline CI/CD berhasil dijalankan!\n";
echo "✅ GitHub Webhook berfungsi dengan baik!\n";
?>
