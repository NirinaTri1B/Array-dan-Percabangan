<?php

class Segitiga {
    private $tinggi = 6;
    
    // Metode untuk mencetak pola Segitiga Siku-Siku (Piramida)
    public function cetakPiramida() {
        echo "<h3>Segitiga Siku-Siku (Piramida)</h3>";
        // Loop utama untuk baris, dari 1 hingga 6
        for ($i = 1; $i <= $this->tinggi; $i++) {
            // Loop untuk mencetak spasi agar bintang berada di tengah
            for ($j = $this->tinggi - $i; $j > 0; $j--) {
                echo "&nbsp;&nbsp;";
            }
            // Loop untuk mencetak bintang
            for ($k = 1; $k <= (2 * $i - 1); $k++) {
                echo "*";
            }
            echo "<br>";
        }
    }

    // Metode untuk mencetak pola Segitiga Siku-Siku Terbalik
    public function cetakPiramidaTerbalik() {
        echo "<h3>Segitiga Siku-Siku Terbalik</h3>";
        // Loop utama untuk baris, dari 6 hingga 1
        for ($i = $this->tinggi; $i >= 1; $i--) {
            // Loop untuk mencetak spasi di kiri
            for ($j = $this->tinggi - $i; $j > 0; $j--) {
                echo "&nbsp;&nbsp;";
            }
            // Loop untuk mencetak bintang
            for ($k = 1; $k <= (2 * $i - 1); $k++) {
                echo "*";
            }
            echo "<br>";
        }
    }

    // Metode untuk mencetak pola Segitiga Siku-Siku Terbalik ke Kanan
    public function cetakPiramidaTerbalikKanan() {
        echo "<h3>Segitiga Siku-Siku Terbalik ke Kanan</h3>";
        // Loop utama untuk baris, dari 6 hingga 1
        for ($i = $this->tinggi; $i >= 1; $i--) {
            // Loop untuk spasi (menggeser bintang ke kanan)
            for ($j = 1; $j <= $this->tinggi - $i; $j++) {
                echo "&nbsp;&nbsp;";
            }
            // Loop untuk mencetak bintang
            for ($k = 1; $k <= $i; $k++) {
                echo "*&nbsp;";
            }
            echo "<br>";
        }
    }
}

// Buat objek dari kelas Segitiga
$pola = new Segitiga();

// Panggil metode untuk mencetak setiap pola
$pola->cetakPiramida();
echo "<br>";
$pola->cetakPiramidaTerbalik();
echo "<br>";
$pola->cetakPiramidaTerbalikKanan();

?>