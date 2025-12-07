<?php
include 'header.php';
include '../koneksi.php';

if(isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $status = $_POST['status'];

    mysqli_query($koneksi, 
        "INSERT INTO user (user_nama, user_alamat, username, password, user_status)
         VALUES ('$nama', '$alamat', '$username', '$password', '$status')"
    );

    header("Location: user.php?pesan=sukses_tambah");
}
?>

<div class="container mt-4">
    <h3 class="mb-3">Tambah User</h3>

    <form method="POST">
        <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-2">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <a href="user.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>
