<?php
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM pinjam WHERE pinjam_id='$id'");
if(mysqli_num_rows($data) == 0){
    echo "<script>alert('Data tidak ditemukan'); window.location='pinjam.php';</script>";
    exit;
}
$d = mysqli_fetch_assoc($data);

if(isset($_POST['update'])){
    $kendaraan  = $_POST['kendaraan'];
    $user       = $_POST['user'];
    $pinjam     = $_POST['tgl_pinjam'];
    $kembali    = $_POST['tgl_kembali'];
    $status     = $_POST['pinjam_status'];

    mysqli_query($koneksi,
        "UPDATE pinjam SET 
            kendaraan_nomor='$kendaraan',
            user_id='$user',
            tgl_pinjam='$pinjam',
            tgl_kembali='$kembali',
            pinjam_status='$status'
         WHERE pinjam_id='$id'"
    );

    // Redirect agar header tetap tampil normal
    header("Location: pinjam.php?pesan=sukses_edit");
    exit();
}
?>

<div class="container mt-4">
    <h3><i class="fas fa-edit"></i> Edit Peminjaman</h3>

    <form method="POST" class="mt-3">
        <div class="mb-2">
            <label>Nomor Kendaraan</label>
            <select name="kendaraan" class="form-control" required>
                <?php
                $k = mysqli_query($koneksi, "SELECT * FROM kendaraan ORDER BY kendaraan_nama");
                while($x = mysqli_fetch_assoc($k)){
                    $sel = ($x['kendaraan_nomor'] == $d['kendaraan_nomor']) ? "selected" : "";
                    echo "<option value='".htmlspecialchars($x['kendaraan_nomor'])."' $sel>".htmlspecialchars($x['kendaraan_nomor'].' - '.$x['kendaraan_nama'])."</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-2">
            <label>User</label>
            <select name="user" class="form-control" required>
                <?php
                $u = mysqli_query($koneksi, "SELECT * FROM user ORDER BY user_nama");
                while($x = mysqli_fetch_assoc($u)){
                    $sel = ($x['user_id'] == $d['user_id']) ? "selected" : "";
                    echo "<option value='".htmlspecialchars($x['user_id'])."' $sel>".htmlspecialchars($x['user_nama'])."</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-2">
            <label>Tgl Pinjam</label>
            <input type="date" name="tgl_pinjam" value="<?= htmlspecialchars($d['tgl_pinjam']); ?>" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Tgl Kembali</label>
            <input type="date" name="tgl_kembali" value="<?= htmlspecialchars($d['tgl_kembali']); ?>" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Status</label>
            <select name="pinjam_status" class="form-control">
                <option value="pinjam" <?= $d['pinjam_status']=="dipinjam"?"selected":""; ?>>Dipinjam</option>
                <option value="kembali" <?= $d['pinjam_status']=="kembali"?"selected":""; ?>>Kembali</option>
            </select>
        </div>

        <button type="submit" name="update" class="btn btn-primary">
            <i class="fas fa-save"></i> Update
        </button>

        <a href="pinjam.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
