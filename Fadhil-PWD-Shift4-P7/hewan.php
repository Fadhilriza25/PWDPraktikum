<?php

class Hewan {
    private $nama;
    private $umur;

    public function __construct($nama, $umur){
        $this->setNama($nama);
        $this->setUmur($umur);
    }
    
    public function setNama($nama){
        $this->nama = $nama;
    }

    public function setUmur($umur){
        $this->umur = $umur;
    }

    public function getNama(){
        return $this->nama;
    }

    public function getUmur(){
        return $this->umur;
    }

    public function getJenis()
    {
        return "Hewan";
    }
}






