<?php
include 'koneksi.php';
include 'header.php';

// Ambil data statistik untuk Card
$total_barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah_barang) as total FROM inventaris"))['total'] ?? 0;
$total_baik = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah_barang) as total FROM inventaris WHERE kondisi_barang='Baik'"))['total'] ?? 0;
$total_rusak = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah_barang) as total FROM inventaris WHERE kondisi_barang='Rusak'"))['total'] ?? 0;
?>

<div class="container">
    <!-- Deskripsi Singkat -->
    <div class="p-5 bg-white rounded shadow-sm mb-4">
        <h2>Sistem Informasi Inventaris Laboratorium Komputer</h2>
        <p class="text-muted lead">Website ini dirancang khusus untuk Admin Laboratorium STTI NIIT guna mengelola, memantau, dan memperbarui seluruh data inventaris perangkat IT secara digital, cepat, dan akurat.</p>
        <hr>
        <a href="inventaris.php" class="btn btn-primary">Lihat Semua Data Inventaris</a>
    </div>

    <!-- 3 Card Bootstrap -->
    <div class="row">
        <div class="col-md-4">
            <div class="card card-custom bg-primary text-white p-4 mb-3">
                <h5>Total Data Inventaris</h5>
                <h3><?php echo $total_barang; ?> <small>Unit</small></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom bg-success text-white p-4 mb-3">
                <h5>Barang Kondisi Baik</h5>
                <h3><?php echo $total_baik; ?> <small>Unit</small></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom bg-danger text-white p-4 mb-3">
                <h5>Barang Kondisi Rusak</h5>
                <h3><?php echo $total_rusak; ?> <small>Unit</small></h3>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>