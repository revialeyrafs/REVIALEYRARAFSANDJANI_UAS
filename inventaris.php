<?php
include 'koneksi.php';
include 'header.php';

// Proses Hapus Data jika ada request
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM inventaris WHERE id=$id");
    echo "<script>alert('Data berhasil dihapus!'); window.location='inventaris.php';</script>";
}
?>

<div class="container">
    <div class="card card-custom p-4 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Daftar Inventaris Laboratorium</h4>
            <a href="tambah.php" class="btn btn-primary btn-sm">+ Tambah Baru</a>
        </div>
        
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Kode Inventaris</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Lokasi Penyimpanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($koneksi, "SELECT * FROM inventaris ORDER BY id DESC");
                    while ($row = mysqli_fetch_assoc($result)) {
                        $badge = ($row['kondisi_barang'] == 'Baik') ? 'bg-success' : 'bg-danger';
                        echo "<tr>";
                        echo "<td><strong>" . $row['kode_inventaris'] . "</strong></td>";
                        echo "<td>" . $row['nama_barang'] . "</td>";
                        echo "<td>" . $row['kategori_barang'] . "</td>";
                        echo "<td>" . $row['jumlah_barang'] . "</td>";
                        echo "<td><span class='badge $badge'>" . $row['kondisi_barang'] . "</span></td>";
                        echo "<td>" . $row['lokasi_penyimpanan'] . "</td>";
                        echo "<td>
                                <a href='edit.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm'>Edit</a>
                                <a href='inventaris.php?hapus=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a>
                              </td>";
                        echo "</tr>";
                    }
                    if (mysqli_num_rows($result) == 0) {
                        echo "<tr><td colspan='7' class='text-center text-muted'>Belum ada data inventaris.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>