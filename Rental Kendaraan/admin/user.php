<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container mt-4">
    <h3 class="mb-3">Data User</h3>

    <a href="user_tambah.php" class="btn btn-primary mb-3">+ Tambah User</a>

    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Alamat</th>
                <th>Username</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM user");
        $no = 1;

        while($row = mysqli_fetch_assoc($query)) {
            echo "
            <tr>
                <td>{$no}</td>
                <td>{$row['user_nama']}</td>
                <td>{$row['user_alamat']}</td>
                <td>{$row['username']}</td>
                <td>{$row['user_status']}</td>
                <td>
                    <a href='user_edit.php?id={$row['user_id']}' class='btn btn-warning btn-sm'>Edit</a>
                    <a href='user_hapus.php?id={$row['user_id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin hapus?\")'>Hapus</a>
                </td>
            </tr>
            ";
            $no++;
        }
        ?>
        </tbody>
    </table>
</div>
  <?php
// Include footer tepat sebelum </body>
include '../footer.php';
?>

</body>
</html>