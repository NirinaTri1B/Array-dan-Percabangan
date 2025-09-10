<?php

class Mahasiswa {
    public $nama;
    public $kelas;
    public $matkul;
    public $nilai;

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function getNama() {
        return $this->nama;
    }

    public function setKelas($kelas) {
        $this->kelas = $kelas;
    }

    public function getKelas() {
        return $this->kelas;
    }

    public function setMatkul($matkul) {
        $this->matkul = $matkul;
    }

    public function getMatkul() {
        return $this->matkul;
    }

    public function setNilai($nilai) {
        $this->nilai = $nilai;
    }

    public function getNilai() {
        return $this->nilai;
    }

    public function getStatusKuis() {
        if ($this->nilai >= 70) {
            return "Lulus Kuis";
        } else {
            return "Tidak Lulus Kuis";
        }
    }
}

$dataMahasiswa = array(
    array('Aditya', 'SI 2', 'Pemrograman Berorientasi Objek', 80),
    array('Shinta', 'SI 2', 'Pemrograman Berorientasi Objek', 75),
    array('Ineu', 'SI 2', 'Pemrograman Berorientasi Objek', 55)
);

$mahasiswas = array();
foreach ($dataMahasiswa as $data) {
    $mahasiswa = new Mahasiswa();
    $mahasiswa->setNama($data[0]);
    $mahasiswa->setKelas($data[1]);
    $mahasiswa->setMatkul($data[2]);
    $mahasiswa->setNilai($data[3]);
    $mahasiswas[] = $mahasiswa;
}

foreach ($mahasiswas as $mahasiswa) {
    echo "Nama : " . $mahasiswa->getNama() . "<br>";
    echo "Kelas : " . $mahasiswa->getKelas() . "<br>";
    echo "Mata Kuliah : " . $mahasiswa->getMatkul() . "<br>";
    echo "Nilai : " . $mahasiswa->getNilai() . "<br>";
    echo $mahasiswa->getStatusKuis() . "<br>";
    echo "-----------------------------------<br><br>";
}

?>