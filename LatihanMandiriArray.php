<?php

class AngsuranKredit {
    private $pinjaman;
    private $bunga;
    private $lamaAngsuran;

    public function __construct($pinjaman, $bunga, $lamaAngsuran) {
        $this->pinjaman = $pinjaman;
        $this->bunga = $bunga;
        $this->lamaAngsuran = $lamaAngsuran;
    }

    public function getPinjaman() {
        return $this->pinjaman;
    }

    public function getBunga() {
        return $this->bunga;
    }

    public function getLamaAngsuran() {
        return $this->lamaAngsuran;
    }

    public function hitungAngsuranPokok() {
        return $this->pinjaman / $this->lamaAngsuran;
    }

    public function hitungAngsuranBunga($bulan) {
        // Bunga dihitung dari sisa pinjaman yang berkurang setiap bulan
        $sisaPinjaman = $this->pinjaman - ($this->hitungAngsuranPokok() * ($bulan - 1));
        return $sisaPinjaman * ($this->bunga / 100);
    }
}

// Inisialisasi data
$pinjaman = 1000000;
$bunga = 10;
$lamaAngsuran = 5;

// Buat objek dari class AngsuranKredit
$kredit = new AngsuranKredit($pinjaman, $bunga, $lamaAngsuran);

// Tampilan Header
echo "Latihan 4 <br>";
echo "TOKO PEGADAIAN SYARIAH <br>";
echo "Jl Keadilan No 16 <br>";
echo "Telp 732746238 <br><br>";
echo "Program Penghitung Besaran Angsuran Hutang <br>";

// Tampilan data awal
echo "Besaran Pinjaman : Rp." . number_format($kredit->getPinjaman(), 0, ',', '.') . ";<br>";
echo "Masukan Besaran Bunga (%) : " . $kredit->getBunga() . "<br>";
echo "Lama Angsuran (bulan) : " . $kredit->getLamaAngsuran() . "<br><br>";

// Perulangan untuk menampilkan angsuran
$namaBulan = ['pertama', 'kedua', 'ketiga', 'keempat', 'kelima'];

for ($i = 0; $i < $kredit->getLamaAngsuran(); $i++) {
    $angsuranPokok = $kredit->hitungAngsuranPokok();
    $angsuranBunga = $kredit->hitungAngsuranBunga($i + 1);
    $totalAngsuran = $angsuranPokok + $angsuranBunga;

    // Menampilkan detail angsuran
    echo "Angsuran " . $namaBulan[$i] . " : " .
         number_format($angsuranPokok, 0, ',', '.') . " + " .
         number_format($angsuranBunga, 0, ',', '.') . " = " .
         number_format($totalAngsuran, 0, ',', '.') . "<br>";
}

?>