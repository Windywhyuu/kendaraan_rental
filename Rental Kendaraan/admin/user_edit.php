<?php
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM user WHERE user_id='$id'");
$user = mysqli_fetch_assoc($data);

if(isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $username = $_POST['username'];
    $status = $_POST['status'];

    mysqli_query($koneksi, "UPDATE user SET 
        user_nama='$nama',
        user_alamat='$alamat',
        username='$username',
        user_status='$status'
        WHERE user_id='$id'
    ");

    header("Location: user.php?pesan=sukses_edit");
}
?>

<div class="container mt-4">
    <h3 class="mb-3">Edit User</h3>

    <form method="POST">

        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="nama" value="<?= $user['user_nama'] ?>" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Alamat</label>
            <input type="text" name="alamat" value="<?= $user['user_alamat'] ?>" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Username</label>
            <input type="text" name="username" value="<?= $user['username'] ?>" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="aktif" <?= $user['user_status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= $user['user_status'] == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="user.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
 

</body>
</html>
