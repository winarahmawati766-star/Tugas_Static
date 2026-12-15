
<?php

class Buku {

    public static $jumlahDibuat = 0;
    public static $namaPerpustakaan = "Perpustakaan Kampus";

    public $judul;
    public $tahunTerbit;
    public $penulis;
    public $sedangDipinjam = false;

    public function __construct($judul, $tahunTerbit, $penulis) {
        $this->judul = $judul;
        $this->tahunTerbit = $tahunTerbit;
        $this->penulis = $penulis;

        self::$jumlahDibuat++;
    }

    public static function judulValid($judul) {
        return trim($judul) !== "";
    }

    public static function getJumlahDibuat() {
        return self::$jumlahDibuat;
    }

    public function pinjamBuku() {
        $this->sedangDipinjam = true;
    }

    public function kembalikanBuku() {
        $this->sedangDipinjam = false;
    }
}
