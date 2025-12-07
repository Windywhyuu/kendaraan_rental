<?php
include 'header.php';
include '../koneksi.php';

// generate nomor kendaraan otomatis
$q_nomor = mysqli_query($koneksi, "SELECT kendaraan_nomor FROM kendaraan ORDER BY kendaraan_nomor DESC LIMIT 1");
if(mysqli_num_rows($q_nomor) > 0){
    $d = mysqli_fetch_assoc($q_nomor);
    $last = intval(substr($d['kendaraan_nomor'], 4));
    $nomor_baru = "KND-" . str_pad($last + 1, 3, "0", STR_PAD_LEFT);
} else {
    $nomor_baru = "KND-001";
}

// proses simpan data
if(isset($_POST['simpan'])){
    $nomor = !empty($_POST['nomor']) ? mysqli_real_escape_string($koneksi, $_POST['nomor']) : $nomor_baru;
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $tipe  = mysqli_real_escape_string($koneksi, $_POST['tipe']);
    $harga = mysqli_real_escape_string($koneksi, $_POST['harga']);

    if($nomor == "" || $nama == "" || $tipe == "" || $harga == ""){
        $error = "Semua field harus diisi!";
    } else {
        $sql = "INSERT INTO kendaraan (kendaraan_nomor, kendaraan_nama, kendaraan_tipe, kendaraan_harga_perhari)
                VALUES ('$nomor', '$nama', '$tipe', '$harga')";
        $res = mysqli_query($koneksi, $sql);

        if($res){
            header("Location: kendaraan.php?pesan=sukses");
            exit;
        } else {
            $error = "Gagal menyimpan data: " . mysqli_error($koneksi);
        }
    }
}
?>

<div class="container mt-4">
    <h3><i class="fas fa-plus"></i> Tambah Kendaraan</h3>

    <?php if(isset($error)) { ?>
        <div class="alert alert-danger mt-2"><?= $error ?></div>
    <?php } ?>

    <form method="POST" class="mt-3">
        <div class="mb-2">
            <label><i class="fas fa-hashtag"></i> Nomor Kendaraan</label>
            <input type="text" name="nomor" class="form-control" value="<?= $nomor_baru ?>">
        </div>

        <div class="mb-2">
            <label><i class="fas fa-car"></i> Nama Kendaraan</label>
            <input type="text" name="nama" class="form-control" placeholder="Contoh: Avanza" required>
        </div>

        <div class="mb-2">
            <label><i class="fas fa-list"></i> Tipe Kendaraan</label>
            <input type="text" name="tipe" class="form-control" placeholder="Contoh: MPV" required>
        </div>

        <div class="mb-2">
            <label><i class="fas fa-money-bill-wave"></i> Harga per Hari</label>
            <input type="number" name="harga" class="form-control" placeholder="Contoh: 250000" required>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">
            <i class="fas fa-save"></i> Simpan
        </button>

        <a href="kendaraan.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </form>
</div>

</body>
</html>
