<?php
include 'header.php';
include '../koneksi.php';

// proses simpan
if(isset($_POST['simpan'])){
    $kendaraan  = $_POST['kendaraan'];
    $user       = $_POST['user'];
    $pinjam     = $_POST['tgl_pinjam'];
    $kembali    = $_POST['tgl_kembali'];
    $status     = $_POST['pinjam_status'];

    mysqli_query($koneksi,
        "INSERT INTO pinjam (kendaraan_nomor, user_id, tgl_pinjam, tgl_kembali, pinjam_status)
         VALUES ('$kendaraan', '$user', '$pinjam', '$kembali', '$status')"
    );

    header("Location: pinjam.php?pesan=sukses_tambah");
}
?>

<div class="container mt-4">
    <h3><i class="fas fa-plus-circle"></i> Tambah Peminjaman</h3>

    <form method="POST" class="mt-3">

        <div class="mb-2">
            <label>Nomor Kendaraan</label>
            <select name="kendaraan" class="form-control" required>
                <option value="">-- Pilih Kendaraan --</option>
                <?php
                $k = mysqli_query($koneksi, "SELECT * FROM kendaraan ORDER BY kendaraan_nama ASC");
                while($d = mysqli_fetch_assoc($k)){
                    echo "<option value='{$d['kendaraan_nomor']}'>{$d['kendaraan_nomor']} - {$d['kendaraan_nama']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-2">
            <label>Nama User</label>
            <select name="user" class="form-control" required>
                <option value="">-- Pilih User --</option>
                <?php
                $u = mysqli_query($koneksi, "SELECT * FROM user ORDER BY user_nama ASC");
                while($d = mysqli_fetch_assoc($u)){
                    echo "<option value='{$d['user_id']}'>{$d['user_nama']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-2">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Status</label>
            <select name="pinjam_status" class="form-control">
                <option value="dipinjam">Dipinjam</option>
                <option value="kembali">Kembali</option>
            </select>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">
            <i class="fas fa-save"></i> Simpan
        </button>

        <a href="pinjam.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
