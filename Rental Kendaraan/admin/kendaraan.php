<?php 
include 'header.php'; 
include '../koneksi.php'; 
?>

<div class="container mt-4">

    <!-- Judul & Tombol Tambah Kendaraan -->
    <h3 class="mb-3">
        <i class="fas fa-car-side"></i> Data Kendaraan
    </h3>

    <a href="kendaraan_tambah.php" class="btn btn-primary btn-sm mb-3">
        <i class="fas fa-plus"></i> Tambah Kendaraan
    </a>

    <!-- Tabel Kendaraan -->
    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-info text-center">
            <tr>
                <th>No</th>
                <th><i class="fas fa-hashtag"></i> Nomor Kendaraan</th>
                <th><i class="fas fa-car"></i> Nama</th>
                <th><i class="fas fa-list"></i> Tipe</th>
                <th><i class="fas fa-money-bill-wave"></i> Harga / Hari</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $query = mysqli_query($koneksi, "SELECT * FROM kendaraan");
            $no = 1;
            while($d = mysqli_fetch_assoc($query)) { 
            ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= htmlspecialchars($d['kendaraan_nomor']); ?></td>
                    <td><?= htmlspecialchars($d['kendaraan_nama']); ?></td>
                    <td><?= htmlspecialchars($d['kendaraan_tipe']); ?></td>
                    <td class="text-center">
                        <span class="badge bg-primary">
                            Rp <?= number_format($d['kendaraan_harga_perhari'], 0, ',', '.'); ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="kendaraan_edit.php?nomor=<?= $d['kendaraan_nomor']; ?>" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="kendaraan_hapus.php?nomor=<?= $d['kendaraan_nomor']; ?>" 
                           onclick="return confirm('Hapus kendaraan ini?')" 
                           class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

</div>
