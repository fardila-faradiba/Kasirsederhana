<?php
session_start();
if($_SESSION['status'] !="login"){
    echo "
    <script>
        document.location = 'login.php';
    </script>
    ";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Manajemen Toko</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* General Styles */
        body {
            background-color: #f8f9fa;
            font-family: 'Times New Roman', sans-serif;
        }
        
        /* Header Styling */
        header {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            text-align: center;
        }
        
        /* Sidebar Styling */
        .sidebar {
            background-color: #34495e;
            min-height: 100vh;
            padding-top: 20px;
            position: fixed;
            width: 250px;
            top: 0;
            left: 0;
            z-index: 100;
        }

        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 15px;
            font-size: 16px;
            transition: background 0.3s;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 10px;
        }

        .sidebar .nav-link:hover {
            background-color: #1abc9c;
            color: white;
        }
        
        /* Content Styling */
        .content {
            margin-left: 250px; /* Matches the width of the sidebar */
            padding: 40px;
            background-color: white;
            min-height: 100vh;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .content h2 {
            font-size: 2rem;
            color: #2c3e50;
        }
        
        /* Footer Styling */
        footer {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            text-align: center;
            position: fixed;
            bottom: 0;
            width: calc(100% - 250px);
            margin-left: 250px;
        }

        /* Responsiveness */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }

            .content {
                margin-left: 0;
                margin-top: 20px;
            }

            footer {
                width: 100%;
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header>
        <h1>Aplikasi Manajemen Toko</h1>
    </header>
  
    <!-- Sidebar -->
    <div class="sidebar">
    <ul class="nav flex-column">

            <?php
                if ($_SESSION['pengguna']=="admin"){

                ?>
            <li class="nav-item">
                <a class="nav-link" href="beranda.php"><i class="fas fa-home"></i> Beranda</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="barangtampil.php"><i class="fas fa-box"></i> Data Barang</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="kasirtampil.php"><i class="fas fa-user-tie"></i> Data Kasir</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#"><i class="fas fa-exchange-alt"></i> Transaksi</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#"><i class="fas fa-file-alt"></i> Laporan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="profil.php"><i class="fas fa-exchange-alt"></i> Profile</a>
            </li>
            </ul>
            <?php
            }elseif ($_SESSION['pengguna']=="kasir"){

                ?>
            <li class="nav-item">
                <a class="nav-link" href="beranda.php"><i class="fas fa-home"></i> Beranda</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="barangtampil.php"><i class="fas fa-box"></i> Data Barang</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#"><i class="fas fa-exchange-alt"></i> Transaksi</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="profil.php"><i class="fas fa-exchange-alt"></i> Profile</a>
            </li>
            <?php
            }
            ?>

    </div>

    <!-- Main Content -->
    <main class="content">
        <h2>Selamat Datang</h2>
        <p>Selamat Datang di Aplikasi Manajemen Toko Sederhana
Aplikasi Manajemen Toko Sederhana adalah solusi efisien yang dirancang untuk membantu pemilik dan pengelola toko dalam mengelola berbagai aspek operasional dengan mudah dan efektif. Dengan antarmuka yang ramah pengguna dan fitur-fitur intuitif, aplikasi ini bertujuan untuk meningkatkan produktivitas serta mempermudah pengelolaan inventaris dan transaksi penjualan.

Fitur Utama
Pengelolaan Inventaris:

Tambahkan, edit, dan hapus data barang dengan mudah.
Pantau stok barang secara real-time untuk memastikan ketersediaan produk.
Data Kasir:

Kelola informasi kasir dan karyawan dengan efisien.
Fasilitas untuk menambah dan mengedit data karyawan.
Transaksi Penjualan:

Proses transaksi penjualan dengan cepat.
Simpan riwayat transaksi untuk laporan keuangan yang lebih baik.
Laporan Penjualan:

Buat laporan penjualan yang mudah dipahami untuk analisis performa toko.
Pantau tren penjualan untuk pengambilan keputusan yang lebih baik.</p> <br>Silahkan pilih menu di samping kiri</br>

    </main>

    <!-- Footer -->
    <footer>
        &copy; FardilaFaradiba
    </footer>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
</body>
</html>

