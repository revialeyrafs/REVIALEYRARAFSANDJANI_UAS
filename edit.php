<?php
include 'koneksi.php';
include 'header.php';

$id = $_GET['id'];
$result = mysqli_query($koneksi, "SELECT * FROM inventaris WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $kode = $_POST['kode_inventaris'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['kategori_barang'];
    $jumlah = $_POST['jumlah_barang'];
    $kondisi = $_POST['kondisi_barang'];
    $lokasi = $_POST['lokasi_penyimpanan'];

    $query = "UPDATE inventaris SET 
              kode_inventaris='$kode', 
              nama_barang='$nama', 
              kategori_barang='$kategori', 
              jumlah_barang='$jumlah', 
              kondisi_barang='$kondisi', 
              lokasi_penyimpanan='$lokasi' 
              WHERE id=$id";
              
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='inventaris.php';</script>";
    }
}
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-custom p-4 bg-white">
                <h4 class="mb-3">Edit Data Inventaris</h4>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Kode Inventaris</label>
                        <input type="text" name="kode_inventaris" class="form-control" value="<?php echo $data['kode_inventaris']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" value="<?php echo $data['nama_barang']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori Barang</label>
                        <select name="kategori_barang" class="form-select" required>
                            <option value="Komputer" <?php if($data['kategori_barang'] == 'Komputer') echo 'selected'; ?>>Komputer</option>
                            <option value="Monitor" <?php if($data['kategori_barang'] == 'Monitor') echo 'selected'; ?>>Monitor</option>
                            <option value="Keyboard" <?php if($data['kategori_barang'] == 'Keyboard') echo 'selected'; ?>>Keyboard</option>
                            <option value="Mouse" <?php if($data['kategori_barang'] == 'Mouse') echo 'selected'; ?>>Mouse</option>
                            <option value="Proyektor" <?php if($data['kategori_barang'] == 'Proyektor') echo 'selected'; ?>>Proyektor</option>
                            <option value="Printer" <?php if($data['kategori_barang'] == 'Printer') echo 'selected'; ?>>Printer</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jumlah Barang</label>
                        <input type="number" name="jumlah_barang" class="form-control" value="<?php echo $data['jumlah_barang']; ?>" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kondisi Barang</label>
                        <select name="kondisi_barang" class="form-select" required>
                            <option value="Baik" <?php if($data['kondisi_barang'] == 'Baik') echo 'selected'; ?>>Baik</option>
                            <option value="Rusak" <?php if($data['kondisi_barang'] == 'Rusak') echo 'selected'; ?>>Rusak</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Lokasi Penyimpanan</label>
                        <input type="text" name="lokasi_penyimpanan" class="form-control" value="<?php echo $data['lokasi_penyimpanan']; ?>" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="update" class="btn btn-success flex-grow-1">Perbarui Data</button>
                        <a href="inventaris.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>