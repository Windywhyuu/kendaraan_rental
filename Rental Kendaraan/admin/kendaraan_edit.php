<?php
// kendaraan_edit.php
include 'header.php';
include '../koneksi.php';

// cek parameter nomor
if(!isset($_GET['nomor'])) {
    echo "<script>alert('Nomor kendaraan tidak ditemukan'); window.location='kendaraan.php';</script>";
    exit;
}

$nomor = $_GET['nomor'];

// ambil data kendaraan
$q = mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE kendaraan_nomor = '$nomor'");
if(!$q || mysqli_num_rows($q) == 0){
    echo "<script>alert('Data kendaraan tidak ditemukan'); window.location='kendaraan.php';</script>";
    exit;
}

$data = mysqli_fetch_assoc($q);

// proses update data
if(isset($_POST['update'])){
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $tipe  = mysqli_real_escape_string($koneksi, $_POST['tipe']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);

    if($nama == "" || $tipe == "" || $harga == ""){
        echo "<div class='container mt-3'><div class='alert alert-danger'>Semua field harus diisi.</div></div>";
    } else {
        $sql = "UPDATE kendaraan SET 
                    kendaraan_nama = '$nama',
                    kendaraan_tipe = '$tipe',
                    kendaraan_harga_perhari = '$harga'
                WHERE kendaraan_nomor = '$nomor'";

        $res = mysqli_query($koneksi, $sql);

        if($res){
            echo "<script>alert('Data kendaraan berhasil diperbarui'); window.location='kendaraan.php';</script>";
            exit;
        } else {
            echo "<div class='container mt-3'><div class='alert alert-danger'>Update gagal: ".mysqli_error($koneksi)."</div></div>";
        }
    }
}
?>

<div class="container mt-4">
    <h3><i class="fas fa-edit"></i> Edit Kendaraan</h3>

    <form method="POST" class="mt-3">
        <div class="mb-2">
            <label>Nomor Kendaraan</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($data['kendaraan_nomor']); ?>" disabled>
        </div>

        <div class="mb-2">
            <label>Nama Kendaraan</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['kendaraan_nama']); ?>" required>
        </div>

        <div class="mb-2">
            <label>Tipe Kendaraan</label>
            <input type="text" name="tipe" class="form-control" value="<?= htmlspecialchars($data['kendaraan_tipe']); ?>" required>
        </div>

        <div class="mb-2">
            <label>Harga Per Hari</label>
            <input type="number" name="harga" class="form-control" value="<?= htmlspecialchars($data['kendaraan_harga_perhari']); ?>" required>
        </div>

        <button type="submit" name="update" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
        <a href="kendaraan.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>
