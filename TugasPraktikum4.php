<?php
// CLASS + PROPERTIES
class BangunRuang {
    public $jenis;
    public $sisi;
    public $jariJari;
    public $tinggi;

    // Setter untuk mengubah / mengambil nilai properti
    public function setJenis($jenis) {
        $this->jenis = $jenis;
    }

    public function setSisi($sisi) {
        $this->sisi = $sisi;
    }
    
    public function setJariJari($jariJari) {
        $this->jariJari = $jariJari;
    }
    
    public function setTinggi($tinggi) {
        $this->tinggi = $tinggi;
    }

    // Getter untuk mendapatkan nilai properti
    public function getJenis() {
        return $this->jenis;
    }
    
    public function getSisi() {
        return $this->sisi;
    }
    
    public function getJariJari() {
        return $this->jariJari;
    }
    
    public function getTinggi() {
        return $this->tinggi;
    }

    // Constructor otomatis dipanggil saat object dibuat
    public function __construct($jenis, $sisi, $jariJari, $tinggi) {
        $this->jenis = $jenis;
        $this->sisi = $sisi;
        $this->jariJari = $jariJari;
        $this->tinggi = $tinggi;
    }

    // FUNCTION + PERCABANGAN 
    public function hitungVolume() {
        if ($this->jenis == "Bola") {
            return (4/3) * pi() * pow($this->jariJari, 3); 
        } elseif ($this->jenis == "Kerucut") {
            return (1/3) * pi() * pow($this->jariJari, 2) * $this->tinggi;
        } elseif ($this->jenis == "Limas Segi Empat") {
            return (1/3) * pow($this->sisi, 2) * $this->tinggi;
        } elseif ($this->jenis == "Kubus") {
            return pow($this->sisi, 3);
        } elseif ($this->jenis == "Tabung") {
            return pi() * pow($this->jariJari, 2) * $this->tinggi;
        } //Mengembalikan nilai 0
        return 0;
    }
}

// ARRAY DATA
$dataBangun = [ //Variable yang menyimpan array
    new BangunRuang("Bola", 0, 7, 0), //Ini adalah cara untuk membuat objek baru (new) dari sebuah class bernama BangunRuang
    new BangunRuang("Kerucut", 0, 14, 10), //("Bola", 0, 7, 0) Ini adalah parameter yang diberikan ke konstruktor
    new BangunRuang("Limas Segi Empat", 8, 0, 24),
    new BangunRuang("Kubus", 30, 0, 0),
    new BangunRuang("Tabung", 0, 7, 10)
];

// PERULANGAN 
foreach ($dataBangun as $b) { //Foreach untuk mengolah setiap objek yang ada di dalam array $dataBangun secara otomatis.
    //$dataBangun: Merujuk pada array yang berisi objek-objek bangun ruang.
    //as: Kata kunci yang menginstruksikan PHP untuk mengambil setiap elemen dari array.
    //$b: Ini adalah variabel sementara. Dalam setiap putaran perulangan, $b akan mewakili satu objek dari array $dataBangun.
    echo "Jenis Bangun Ruang : {$b->jenis}<br>"; //Baris ini mencetak teks "Jenis Bangun Ruang : " 
    echo "Sisi              : {$b->sisi}<br>";
    echo "Jari-jari         : {$b->jariJari}<br>";
    echo "Tinggi            : {$b->tinggi}<br>";
    echo "Volume            : ".$b->hitungVolume()."<br>";
    echo "---------------------------<br>"; //Ini mencetak garis horizontal untuk memisahkan output dari setiap objek
}
?>