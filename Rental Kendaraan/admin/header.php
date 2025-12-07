<?php 
session_start();

// Cek login
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    header("Location: ../index.php?pesan=belum_login");
    exit();
}

// Ambil nama user untuk display
$nama_user = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';

// Tentukan halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Rental Kendaraan </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">


    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f4f8; }
        .header {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 0 0 12px 12px;
        }
        .header .logo { font-weight: bold; font-size: 20px; }
        .header nav a { 
            color: white; 
            text-decoration: none; 
            margin-right: 20px; 
            font-weight: 500; 
            padding: 5px 10px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .header nav a:hover { 
            text-decoration: none;
            background: rgba(255, 255, 255, 0.2);
        }
        .header nav a.active { 
            background: white; 
            color: #2575fc; 
        }
        .logout-btn {
            color: white;
            text-decoration: none;
            font-weight: 500;
            border: 1px solid white;
            padding: 5px 12px;
            border-radius: 6px;
            transition: background 0.3s, color 0.3s;
        }
        .logout-btn:hover { 
            background: white; 
            color: #2575fc; 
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
            <a href="user.php" class="<?= ($current_page == 'user.php') ? 'active' : '' ?>"><i class="fas fa-user"></i> User</a>
            <a href="kendaraan.php" class="<?= ($current_page == 'kendaraan.php') ? 'active' : '' ?>"><i class="fas fa-car"></i> Kendaraan</a>
            <a href="pinjam.php" class="<?= ($current_page == 'pinjam.php') ? 'active' : '' ?>"><i class="fas fa-calendar-alt"></i> Pinjam</a>
            <a href="../index.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
        <div>Hello, <?= htmlspecialchars($nama_user); ?></div>
    </div>