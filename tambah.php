<?php
include 'koneksi.php';
include 'header.php';

if (isset($_POST['tambah'])) {
    $kode = $_POST['kode_inventaris'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori_barang'];
    $jumlah = $_POST['jumlah_barang'];
    $kondisi = $_POST['kondisi_barang'];
    $lokasi = $_POST['lokasi_penyimpanan'];

    // Menggunakan kolom spesifik agar tidak bentrok dengan auto-increment ID
    $query = "INSERT INTO inventaris (kode_inventaris, nama_barang, kategori_barang, jumlah_barang, kondisi_barang, lokasi_penyimpanan) 
              VALUES ('$kode', '$nama', '$kategori', '$jumlah', '$kondisi', '$lokasi')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='inventaris.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data!');</script>";
    }
}
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom p-4 bg-white">
                <h4 class="mb-3">Form Input Data Inventaris</h4>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Kode Inventaris</label>
                        <input type="text" name="kode_inventaris" class="form-control" placeholder="Contoh: INV-001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" placeholder="Masukkan nama perangkat" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori Barang</label>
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
                        <label class="form-label">Kondisi Barang</label>
                        <select name="kondisi_barang" class="form-select" required>
                            <option value="Baik">Baik</option>
                            <option value="Rusak">Rusak</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lokasi Penyimpanan</label>
                        <input type="text" name="lokasi_penyimpanan" class="form-control" placeholder="Contoh: Lab Komputer 1" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="tambah" class="btn btn-primary flex-grow-1">Simpan Data</button>
                        <a href="inventaris.php" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>