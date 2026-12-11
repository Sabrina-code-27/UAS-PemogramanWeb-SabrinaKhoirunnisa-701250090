<?php

class Karyawan {

    private $id;
    private $nama;
    private $jabatan;

    public function __construct($id, $nama, $jabatan) {
        $this->id = $id;
        $this->nama = $nama;
        $this->jabatan = $jabatan;
    }

    public function getId() {
        return $this->id;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getJabatan() {
        return $this->jabatan;
    }
}