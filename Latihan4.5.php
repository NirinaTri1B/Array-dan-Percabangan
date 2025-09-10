<?php

class Kendaraan {
    public $merek;
    public $jmlRoda;
    public $harga;
    public $warna;
    public $bhnBakar;
    public $tahun;

    public function setMerek($merek) {
        $this->merek = $merek;
    }

    public function getMerek() {
        return $this->merek;
    }

    public function setJmlRoda($jmlRoda) {
        $this->jmlRoda = $jmlRoda;
    }

    public function getJmlRoda() {
        return $this->jmlRoda;
    }

    public function setHarga($harga) {
        $this->harga = $harga;
    }

    public function getHarga() {
        return $this->harga;
    }

    public function setWarna($warna) {
        $this->warna = $warna;
    }

    public function getWarna() {
        return $this->warna;
    }

    public function setBhnBakar($bhnBakar) {
        $this->bhnBakar = $bhnBakar;
    }

    public function getBhnBakar() {
        return $this->bhnBakar;
    }

    public function setTahun($tahun) {
        $this->tahun = $tahun;
    }

    public function getTahun() {
        return $this->tahun;
    }

    public function statusHarga() {
        if ($this->harga > 100000000) {
            return "Harga Mahal";
        } else {
            return "Harga Murah";
        }
    }

    public function dapatSubsidi() {
        if ($this->bhnBakar == 'Solar' && $this->harga < 50000000) {
            return "Dapat Subsidi";
        } else {
            return "Tidak Dapat Subsidi";
        }
    }

    public function hargaSecondKendaraan() {
        $selisihTahun = date("Y") - $this->tahun;
        $nilaiPenyusutan = $this->harga * 0.1 * $selisihTahun;
        return $this->harga - $nilaiPenyusutan;
    }
}

$Data1 = array('Toyota Yaris', '4', '160000000', 'Merah', 'Pertamax', '2014');
$Data2 = array('Honda Scoopy', '2', '13000000', 'Putih', 'Premium', '2005');
$Data3 = array('Isuzu Panther', '4', '40000000', 'Hitam', 'Solar', '1994');

for($i = 1; $i <= 3; $i++) {
    ${"kendaraan" . $i} = new Kendaraan();
    ${"kendaraan" . $i}->setMerek(${"Data" . $i}[0]);
    ${"kendaraan" . $i}->setJmlRoda(${"Data" . $i}[1]);
    ${"kendaraan" . $i}->setHarga(${"Data" . $i}[2]);
    ${"kendaraan" . $i}->setWarna(${"Data" . $i}[3]);
    ${"kendaraan" . $i}->setBhnBakar(${"Data" . $i}[4]);
    ${"kendaraan" . $i}->setTahun(${"Data" . $i}[5]);
}

for($i = 1; $i <= 3; $i++) {
    echo "Data Kendaraan " . $i . "<br>";
    echo "Merek: " . ${"kendaraan" . $i}->getMerek() . "<br>";
    echo "Jumlah Roda: " . ${"kendaraan" . $i}->getJmlRoda() . "<br>";
    echo "Harga: " . number_format(${"kendaraan" . $i}->getHarga(), 0, ',', '.') . "<br>";
    echo "Warna: " . ${"kendaraan" . $i}->getWarna() . "<br>";
    echo "Bahan Bakar: " . ${"kendaraan" . $i}->getBhnBakar() . "<br>";
    echo "Tahun: " . ${"kendaraan" . $i}->getTahun() . "<br>";
    echo "Status Harga: " . ${"kendaraan" . $i}->statusHarga() . "<br>";
    echo "Status Subsidi: " . ${"kendaraan" . $i}->dapatSubsidi() . "<br>";
    echo "Harga Seken: " . number_format(${"kendaraan" . $i}->hargaSecondKendaraan(), 0, ',', '.') . "<br><br>";
}

?>