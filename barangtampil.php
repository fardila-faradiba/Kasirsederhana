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
    <style>
        body {
            background-color: #f8f9fa;
        }
        .table-container {
            margin: 50px auto;
            max-width: 90%;
        }
        .table-header {
            background-color: #2c3e50;
            color: white;
            padding: 10px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .table-responsive {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
            overflow: hidden;
        }
        
    </style>
</head>
<body>


    <!-- Tabel Barang -->
    <div class="container table-container">
        <div class="table-header">
            <h3>Data Barang</h3>
        </div>
                       <!-- Search Container -->
                    <div class="search-container">
                        <form method="GET" action="barangtampil.php">
                            <input type="text" name="search" placeholder="Pencarian Barang....." required>
                            <button type="submit">Cari</button>
                        </form>
                    </div>
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Harga Barang</th>
                        <th>Satuan</th>
                        <th>Stok Barang</th>
                        <th>OPSI</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Tambahkan data barang lainnya di sini -->
                    <?php
                require "koneksi.php";
                if (isset($_GET['search'])) {
                    $search = $_GET['search'];
                    $sql = mysqli_query($koneksi, "SELECT * FROM tbbarang_19023 WHERE namabarang LIKE '%$search%' ORDER BY idbarang DESC");
                } else {
                    $sql = mysqli_query($koneksi, "SELECT * FROM tbbarang_19023 ORDER BY idbarang DESC");
                }
                $no = 1;
                while ($data = mysqli_fetch_array($sql)) {
                ?>

                    <tr>
                        <td><?php echo $no++ ?></td>
                        <td><?php echo $data['namabarang'] ?></td>
                        <td><?php echo $data['hargabarang'] ?></td>
                        <td><?php echo $data['satuan'] ?></td>
                        <td><?php echo $data['stokbarang'] ?></td>
                        <td>
                        <a href="editbarang.php?id=<?= $data['idbarang'] ?>"><i class="fas fa-edit"></i> Edit</a>
                        <a href="hapusbarang.php?id=<?php echo $data['idbarang']; ?>" onclick="return confirm('Yakin akan menghapus data?');"><i class="fas fa-trash"></i> Hapus</a>
                        </td>
                        </td>
                    </tr>
                    <?php
                    }
                    ?>

                    <header>
                        <div class="header-buttons">
                                <a href="tambahbarang.php" class="btn">Tambah Barang</a>
                        </div>
                    </header>   

                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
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