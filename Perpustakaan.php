// Class Perpustakaan - Mengelola 15 buku awal
<?php
require_once "Buku.php";  
class Perpustakaan {   
    private array $daftarBuku = [];

    public function __construct() {
        if (!isset($_SESSION['daftar_buku'])) {
            $this->resetDataAwal();
        }
        $this->daftarBuku = $_SESSION['daftar_buku'];
    }

    private function simpan() { $_SESSION['daftar_buku'] = $this->daftarBuku; } 

    public function resetDataAwal() {
        $this->daftarBuku = [
            new Buku('BK-001', 'Laskar Pelangi', 'Andrea Hirata', 'Fiksi', 5),
            new Buku('BK-002', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Fiksi', 3),
            new Buku('BK-003', 'Dilan 1990', 'Pidi Baiq', 'Fiksi', 4),
            new Buku('BK-004', 'Negeri 5 Menara', 'A. Fuadi', 'Fiksi', 2),
            new Buku('BK-005', 'Ayat-Ayat Cinta', 'Habiburrahman El Shirazy', 'Fiksi', 0),
            new Buku('BK-006', 'Filosofi Teras', 'Henry Manampiring', 'Non-Fiksi', 6),
            new Buku('BK-007', 'Atomic Habits', 'James Clear', 'Non-Fiksi', 4),
            new Buku('BK-008', 'Sapiens', 'Yuval Noah Harari', 'Non-Fiksi', 2),
            new Buku('BK-009', 'Lautan Manusia', 'Okky Madasari', 'Fiksi', 3),
            new Buku('BK-010', 'Matematika Dasar', 'Tim Edukasi', 'Pendidikan', 8),
            new Buku('BK-011', 'Fisika SMA', 'Tim Edukasi', 'Pendidikan', 5),
            new Buku('BK-012', 'Bahasa Inggris', 'Tim Edukasi', 'Pendidikan', 0),
            new Buku('BK-013', 'Sejarah Indonesia', 'Tim Edukasi', 'Pendidikan', 7),
            new Buku('BK-014', 'Pemrograman PHP', 'Budi Raharjo', 'Teknologi', 4),
            new Buku('BK-015', 'Dasar Komputer', 'Andi Wijaya', 'Teknologi', 6),
        ];
        $this->simpan();
    }

    public function tambahBuku($buku) {
        foreach ($this->daftarBuku as $b) {
            if (strcasecmp($b->getKode(), $buku->getKode()) == 0) {
                return ['sukses' => false, 'pesan' => 'Kode buku sudah ada!'];
            }
        }
        $this->daftarBuku[] = $buku;
        $this->simpan();
        return ['sukses' => true, 'pesan' => 'Buku berhasil ditambah!'];
    }

    public function prosesTransaksi($aksi, $kode) {
        foreach ($this->daftarBuku as $index => $buku) {
            if (strcasecmp($buku->getKode(), $kode) == 0) {
                if ($aksi == 'pinjam') {
                    if ($buku->pinjam()) { $this->simpan(); return ['sukses' => true, 'pesan' => 'Buku berhasil dipinjam!']; }
                    return ['sukses' => false, 'pesan' => 'Stok habis!'];
                }
                if ($aksi == 'kembali') { $buku->kembali(); $this->simpan(); return ['sukses' => true, 'pesan' => 'Buku berhasil dikembalikan!']; }
                if ($aksi == 'hapus') { unset($this->daftarBuku[$index]); $this->daftarBuku = array_values($this->daftarBuku); $this->simpan(); return ['sukses' => true, 'pesan' => 'Buku berhasil dihapus!']; }
            }
        }
        return ['sukses' => false, 'pesan' => 'Buku tidak ditemukan!'];
    }

    public function getDaftarBuku($kategori = 'Semua', $keyword = '') {
        $hasil = [];
        $keywordLower = strtolower(trim($keyword));
        foreach ($this->daftarBuku as $buku) {
            $cocokKategori = ($kategori == 'Semua' || strcasecmp($buku->getKategori(), $kategori) == 0);
            $cocokKeyword = ($keywordLower === ''
                || strpos(strtolower($buku->getJudul()), $keywordLower) !== false
                || strpos(strtolower($buku->getPenulis()), $keywordLower) !== false
                || strpos(strtolower($buku->getKode()), $keywordLower) !== false);
            if ($cocokKategori && $cocokKeyword) $hasil[] = $buku;
        }
        return $hasil;
    }

    public function getStatistik() {
        $totalJudul = count($this->daftarBuku);
        $totalEksemplar = 0; $stokKosong = 0;
        foreach ($this->daftarBuku as $buku) {
            $totalEksemplar += $buku->getStok();
            if ($buku->getStok() == 0) $stokKosong++;
        }
        return ['total_judul' => $totalJudul, 'total_eksemplar' => $totalEksemplar, 'stok_kosong' => $stokKosong];
    }

    public function getKategoriUnik() {
        $kat = [];
        foreach ($this->daftarBuku as $buku) {
            if (!in_array($buku->getKategori(), $kat)) $kat[] = $buku->getKategori();
        }
        sort($kat);
        return $kat;
    }
}
?>