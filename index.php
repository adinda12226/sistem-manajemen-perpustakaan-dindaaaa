<?php
session_start();
require_once "Perpustakaan.php";
$perpustakaan = new Perpustakaan();
$alert = null;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $f = $_POST['form_aksi'] ?? '';
    if ($f === 'tambah_buku') {
        $res = $perpustakaan->tambahBuku(new Buku($_POST['kode'] ?? '', $_POST['judul'] ?? '', $_POST['penulis'] ?? '', $_POST['kategori'] ?? 'Fiksi', (int)($_POST['stok'] ?? 0)));
        $alert = ['type' => $res['sukses'] ? 'success' : 'danger', 'msg' => $res['pesan']];
    } elseif ($f === 'transaksi') {
        $res = $perpustakaan->prosesTransaksi($_POST['aksi_transaksi'] ?? '', $_POST['kode_buku'] ?? '');
        $alert = ['type' => $res['sukses'] ? 'info' : 'warning', 'msg' => $res['pesan']];
    } elseif ($f === 'reset_data') {
        $perpustakaan->resetDataAwal();
        $alert = ['type' => 'primary', 'msg' => 'Data direset ke 15 buku awal.'];
    }
}
$filterKategori = $_GET['kategori'] ?? 'Semua';
$keywordCari = $_GET['cari'] ?? '';
$bukuTampil = $perpustakaan->getDaftarBuku($filterKategori, $keywordCari);
$statistik = $perpustakaan->getStatistik();
$daftarKategori = $perpustakaan->getKategoriUnik();
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Sistem Manajemen Perpustakaan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-4">
<h1 class="h3 fw-bold">Sistem Manajemen Perpustakaan</h1>
<p class="text-muted small">Aplikasi PHP OOP, Percabangan & Perulangan</p>
<?php if ($alert): ?><div class="alert alert-<?= $alert['type'] ?>"><?= $alert['msg'] ?></div><?php endif; ?>
<div class="row g-3 mb-4">
<div class="col-md-4"><div class="card p-3">Total Judul<br><b class="fs-2"><?= $statistik['total_judul'] ?></b></div></div>
<div class="col-md-4"><div class="card p-3">Total Eksemplar<br><b class="fs-2"><?= $statistik['total_eksemplar'] ?></b></div></div>
<div class="col-md-4"><div class="card p-3">Stok Kosong<br><b class="fs-2"><?= $statistik['stok_kosong'] ?></b></div></div>
</div>
<div class="row g-4"><div class="col-lg-4"><div class="card p-3"><h5>Tambah Buku</h5>
<form method="POST"><input type="hidden" name="form_aksi" value="tambah_buku">
<input name="kode" class="form-control mb-2" placeholder="BK-016" required>
<input name="judul" class="form-control mb-2" placeholder="Judul" required>
<input name="penulis" class="form-control mb-2" placeholder="Penulis" required>
<select name="kategori" class="form-select mb-2"><?php foreach ($daftarKategori as $k): ?><option><?= $k ?></option><?php endforeach; ?></select>
<input type="number" name="stok" class="form-control mb-2" value="1" min="0" required>
<button class="btn btn-primary w-100">Simpan</button></form></div></div>
<div class="col-lg-8"><div class="card p-3">
<form method="GET" class="d-flex gap-2 mb-3">
<select name="kategori" class="form-select" onchange="this.form.submit()"><option value="Semua">Semua</option><?php foreach ($daftarKategori as $k): ?><option value="<?= $k ?>" <?= $filterKategori==$k?'selected':'' ?>><?= $k ?></option><?php endforeach; ?></select>
<input name="cari" class="form-control" value="<?= htmlspecialchars($keywordCari) ?>" placeholder="Cari...">
<button class="btn btn-outline-primary">Cari</button></form>
<table class="table"><thead><tr><th>Kode</th><th>Buku</th><th>Kategori</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($bukuTampil as $buku): $s=$buku->getStatusKetersediaan(); ?><tr>
<td><?= $buku->getKode() ?></td><td><b><?= htmlspecialchars($buku->getJudul()) ?></b><br><small><?= htmlspecialchars($buku->getPenulis()) ?></small></td><td><?= $buku->getKategori() ?></td><td><?= $buku->getStok() ?></td><td><span class="badge bg-<?= $s['badge'] ?>"><?= $s['label'] ?></span></td>
<td><form method="POST" class="d-flex gap-1"><input type="hidden" name="form_aksi" value="transaksi"><input type="hidden" name="kode_buku" value="<?= $buku->getKode() ?>"><button name="aksi_transaksi" value="pinjam" class="btn btn-sm btn-outline-primary" <?= $buku->getStok()<=0?'disabled':'' ?>>Pinjam</button><button name="aksi_transaksi" value="kembali" class="btn btn-sm btn-outline-success">Kembali</button><button name="aksi_transaksi" value="hapus" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus?')">Hapus</button></form></td></tr>
<?php endforeach; ?></tbody></table></div></div></div></div></body></html> 