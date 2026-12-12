// Class Buku - dindaaaa 
<?php
class Buku {
    private $kode;
    private $judul;
    private $penulis;
    private $kategori;
    private $stok;

    public function __construct($kode, $judul, $penulis, $kategori, $stok) {
        $this->kode = $kode;
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->kategori = $kategori;
        $this->stok = $stok; 
    }

    public function getKode() { return $this->kode; }
    public function getJudul() { return $this->judul; }
    public function getPenulis() { return $this->penulis; }
    public function getKategori() { return $this->kategori; }
    public function getStok() { return $this->stok; }

    public function pinjam() {
        if ($this->stok > 0) { $this->stok--; return true; }
        return false;
    }
    public function kembali() { $this->stok++; }

    public function getStatusKetersediaan() {
        if ($this->stok == 0) return ['label' => 'Stok Kosong', 'badge' => 'danger'];
        if ($this->stok <= 2) return ['label' => 'Stok Menipis', 'badge' => 'warning'];
        return ['label' => 'Tersedia', 'badge' => 'success'];
    }
}
?>