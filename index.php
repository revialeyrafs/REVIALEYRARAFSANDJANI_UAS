<?php
include 'koneksi.php';

// Proses Tambah Data (Create)
if (isset($_POST['tambah'])) {
    $kode = $_POST['kode_inventaris'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori_barang'];
    $jumlah = $_POST['jumlah_barang'];
    $kondisi = $_POST['kondisi_barang'];
    $lokasi = $_POST['lokasi_penyimpanan'];

    $query = "INSERT INTO inventaris VALUES ('', '$kode', '$nama', '$kategori', '$jumlah', '$kondisi', '$lokasi')";
    mysqli_query($koneksi, $query);
    header("Location: index.php");
}

// Proses Hapus Data (Delete)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM inventaris WHERE id=$id");
    header("Location: index.php");
}

// Ambil data untuk Dashboard Card
$total_barang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah_barang) as total FROM inventaris"))['total'] ?? 0;
$total_baik = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah_barang) as total FROM inventaris WHERE kondisi_barang='Baik'"))['total'] ?? 0;
$total_rusak = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah_barang) as total FROM inventaris WHERE kondisi_barang='Rusak'"))['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UAS - Manajemen Inventaris STTI NIIT</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="#">STTI NIIT - Lab Komputer</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mb-5">
        <div class="p-4 bg-white rounded shadow-sm mb-4">
            <h2>Sistem Informasi Inventaris Laboratorium</h2>
            <p class="text-muted">Website ini digunakan oleh Admin Laboratorium untuk mempermudah pengelolaan, pencarian, dan pembaruan data inventaris perangkat IT secara efektif dan real-time.</p>
        </div>

        <!-- Dashboard Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card card-custom bg-primary text-white p-3 mb-3">
                    <h5>Total Item Barang</h5>
                    <h3><?php echo $total_barang; ?> Unit</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-custom bg-success text-white p-3 mb-3">
                    <h5>Kondisi Baik</h5>
                    <h3><?php echo $total_baik; ?> Unit</h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-custom bg-danger text-white p-3 mb-3">
                    <h5>Kondisi Rusak</h5>
                    <h3><?php echo $total_rusak; ?> Unit</h3>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Form Input Data -->
            <div class="col-md-4 mb-4">
                <div class="card card-custom p-4 bg-white">
                    <h4 class="mb-3">Tambah Inventaris</h4>
                    <form action="index.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Kode Inventaris</label>
                            <input type="text" name="kode_inventaris" class="form-connected form-control" placeholder="Contoh: INV-001" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori_barang" class="form-select" required>
                                <option value="Komputer">Komputer</option>
                                <option value="Monitor">Monitor</option>
                                <option value="Keyboard">Keyboard</option>
                                <option value="Mouse">Mouse</option>
                                <option value="Proyektor">Proyektor</option>
                                <option value="Printer">Printer</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jumlah Barang</label>
                            <input type="number" name="jumlah_barang" class="form-control" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kondisi</label>
                            <select name="kondisi_barang" class="form-select" required>
                                <option value="Baik">Baik</option>
                                <option value="Rusak">Rusak</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lokasi Penyimpanan</label>
                            <input type="text" name="lokasi_penyimpanan" class="form-control" placeholder="Contoh: Lab 1" required>
                        </div>
                        <button type="submit" name="tambah" class="btn btn-primary w-100">Simpan Data</button>
                    </form>
                </div>
            </div>

            <!-- Tabel Data -->
            <div class="col-md-8">
                <div class="card card-custom p-4 bg-white">
                    <h4 class="mb-3">Daftar Inventaris Laboratorium</h4>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                    <th>Kondisi</th>
                                    <th>Lokasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $result = mysqli_query($koneksi, "SELECT * FROM inventaris ORDER BY id DESC");
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $badge = ($row['kondisi_barang'] == 'Baik') ? 'bg-success' : 'bg-danger';
                                    echo "<tr>";
                                    echo "<td>" . $row['kode_inventaris'] . "</td>";
                                    echo "<td>" . $row['nama_barang'] . "</td>";
                                    echo "<td>" . $row['kategori_barang'] . "</td>";
                                    echo "<td>" . $row['jumlah_barang'] . "</td>";
                                    echo "<td><span class='badge $badge'>" . $row['kondisi_barang'] . "</span></td>";
                                    echo "<td>" . $row['lokasi_penyimpanan'] . "</td>";
                                    echo "<td>
                                            <a href='edit.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm'>Edit</a>
                                            <a href='index.php?hapus=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin mau hapus?\")'>Hapus</a>
                                          </td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer text-center">
        <div class="container">
            <small>&copy; 2026 STTI NIIT Jakarta Selatan. All Rights Reserved.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>