<?php 
session_start();

// Cek login
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("Location: ../index.php?pesan=belum_login");
    exit();
}

// Ambil nama user untuk display
$nama_user = isset($_SESSION['user_nama']) ? $_SESSION['user_nama'] : 'Guest';

// Tentukan halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rental Kendaraan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f4f8; margin:0; }

/* Header */
.header {
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
    color: white;
    padding: 10px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-radius: 0 0 12px 12px;
}

/* Logo dengan ikon mobil */
.header .logo {
    font-weight: bold; 
    font-size: 22px;
    display: flex;
    align-items: center;
}
.header .logo i {
    margin-right: 10px;
    font-size: 28px;
}

/* Menu navigasi */
.header nav {
    display: flex;
    gap: 15px;
}
.header nav a { 
    color: white; 
    text-decoration: none; 
    font-weight: 500; 
    padding: 5px 12px;
    border-radius: 5px;
    transition: background 0.3s;
}
.header nav a:hover { 
    background: rgba(255, 255, 255, 0.2);
}
.header nav a.active { 
    background: white; 
    color: #2575fc; 
}

/* Nama user di kanan */
.header .user-info {
    font-weight: 500;
    display: flex;
    align-items: center;
}
.header .user-info i {
    margin-right: 5px;
}
</style>
</head>
<body>

<div class="header">
    <div class="logo">
        <i class="fas fa-car"></i> Rental Kendaraan
    </div>

    <nav>
        <a href="index.php" class="<?= ($current_page == 'index.php') ? 'active' : '' ?>"><i class="fas fa-home"></i> Home</a>
        <a href="pinjam.php" class="<?= ($current_page == 'pinjam.php') ? 'active' : '' ?>"><i class="fas fa-calendar-alt"></i> Pinjam</a>
        <a href="../index.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>

    <div class="user-info">
        <i class="fas fa-user"></i> <?= htmlspecialchars($nama_user); ?>
    </div>
</div>
