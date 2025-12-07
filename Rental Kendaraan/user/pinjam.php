<?php 
include 'header.php'; 
include '../koneksi.php'; 
?>

<div class="container mt-4">

    <!-- Data Peminjaman -->
    <h3 class="mb-3">
        <i class="fas fa-calendar-check"></i> Data Peminjaman
    </h3>

    <a href="pinjam_tambah.php" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Peminjaman
    </a>

    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-info text-center">
            <tr>
                <th>No</th>
                <th>Nomor Kendaraan</th>
                <th>Nama User</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $query = mysqli_query($koneksi, 
                "SELECT pinjam.*, user.user_nama 
                 FROM pinjam 
                 LEFT JOIN user ON pinjam.user_id = user.user_id
                 ORDER BY pinjam_id DESC"
            );

            $no = 1;
            while($d = mysqli_fetch_assoc($query)) { 
                $status = strtolower(trim($d['pinjam_status']));
            ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= htmlspecialchars($d['kendaraan_nomor']); ?></td>
                    <td><?= htmlspecialchars($d['user_nama']); ?></td>
                    <td class="text-center"><?= htmlspecialchars($d['tgl_pinjam']); ?></td>
                    <td class="text-center"><?= htmlspecialchars($d['tgl_kembali']); ?></td>
                    <td class="text-center">
                        <?php 
                        if($status == "kembali") { ?>
                            <span class="badge bg-success">
                                <i class="fas fa-check-circle"></i> Kembali
                            </span>
                        <?php } elseif($status == "pinjam") { ?>
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-hourglass-half"></i> Dipinjam
                            </span>
                        <?php } else { ?>
                            <span class="badge bg-secondary">Unknown</span>
                        <?php } ?>
                    </td>
                    <td class="text-center">
                        <a href="pinjam_hapus.php?id=<?= $d['pinjam_id']; ?>" 
                           onclick="return confirm('Hapus data peminjaman ini?')" 
                           class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </a>
                        <a href="pinjam_edit.php?id=<?= $d['pinjam_id']; ?>" 
                           class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- Data Kendaraan -->
    <h3 class="mt-5 mb-3">
        <i class="fas fa-car-side"></i> Data Kendaraan
    </h3>

    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-info text-center">
            <tr>
                <th>No</th>
                <th><i class="fas fa-hashtag"></i> Nomor Kendaraan</th>
                <th><i class="fas fa-car"></i> Nama</th>
                <th><i class="fas fa-list"></i> Tipe</th>
                <th><i class="fas fa-money-bill-wave"></i> Harga / Hari</th>
            </tr>
        </thead>

        <tbody>
        <?php
        $query2 = mysqli_query($koneksi, "SELECT * FROM kendaraan");
        $no2 = 1;

        while($d2 = mysqli_fetch_assoc($query2)) {
        ?>
            <tr>
                <td class="text-center"><?= $no2++; ?></td>
                <td><?= htmlspecialchars($d2['kendaraan_nomor']); ?></td>
                <td><?= htmlspecialchars($d2['kendaraan_nama']); ?></td>
                <td><?= htmlspecialchars($d2['kendaraan_tipe']); ?></td>
                <td class="text-center">
                    <span class="badge bg-primary">
                        Rp <?= number_format($d2['kendaraan_harga_perhari'], 0, ',', '.'); ?>
                    </span>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

 