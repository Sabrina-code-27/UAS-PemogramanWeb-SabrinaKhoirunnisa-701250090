<?php

class Penggajian {

    // Property
    private $gajiPokok;
    private $tunjangan;
    private $potongan;

    // Constructor
    public function __construct($gajiPokok, $tunjangan, $potongan) {
        $this->gajiPokok = $gajiPokok;
        $this->tunjangan = $tunjangan;
        $this->potongan = $potongan;
    }

    // Method menghitung gaji bersih
    public function hitungGajiBersih() {
        return $this->gajiPokok + $this->tunjangan - $this->potongan;
    }

    // Method mendapatkan status gaji
    public function getStatus() {

        $gajiBersih = $this->hitungGajiBersih();

        if ($gajiBersih >= 5000000) {
            return "Gaji Tinggi";
        } else {
            return "Gaji Standar";
        }
    }
}