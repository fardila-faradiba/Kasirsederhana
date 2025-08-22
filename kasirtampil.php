<?php
session_start();
if ($_SESSION['status'] != "login") {
    echo "<script>document.location = 'login.php';</script>";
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
        }

        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 15px;
            font-size: 16px;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s;
        }

        .sidebar .nav-link:hover {
            background-color: #1abc9c;
            color: white;
        }

        /* Content Styling */
        .content {
            margin-left: 250px;
            padding: 40px;
            background-color: white;
            min-height: 100vh;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Table Styling */
        .table-container {
            margin: 30px auto;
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

        /* Buttons */
        .btn {
            background-color: #2c3e50;
            color: white;
            transition: background 0.3s;
        }

        .btn:hover {
            background-color: #1abc9c;
            color: white;
        }

        /* Search Box */
        .search-container form {
            display: flex;
            justify-content: center;
            gap: 5px;
            margin: 15px 0;
        }

        .search-container input[type="text"] {
            width: 200px;
            padding: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        .search-container button {
            background-color: #2c3e50;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 5px 10px;
            cursor: pointer;
        }

        .search-container button:hover {
            background-color: #1abc9c;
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
            <?php if ($_SESSION['pengguna'] == "admin") { ?>
                <li class="nav-item"><a class="nav-link" href="beranda.php"><i class="fas fa-home"></i> Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="barangtampil.php"><i class="fas fa-box"></i> Data Barang</a></li>
                <li class="nav-item"><a class="nav-link" href="kasirtampil.php"><i class="fas fa-user-tie"></i> Data Kasir</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-exchange-alt"></i> Transaksi</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-file-alt"></i> Laporan</a></li>
                <li class="nav-item"><a class="nav-link" href="profil.php"><i class="fas fa-user"></i> Profile</a></li>
            <?php } elseif ($_SESSION['pengguna'] == "kasir") { ?>
                <li class="nav-item"><a class="nav-link" href="beranda.php"><i class="fas fa-home"></i> Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="barangtampil.php"><i class="fas fa-box"></i> Data Barang</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-exchange-alt"></i> Transaksi</a></li>
                <li class="nav-item"><a class="nav-link" href="profil.php"><i class="fas fa-user"></i> Profile</a></li>
            <?php } ?>
        </ul>
    </div>

    <!-- Main Content -->
    <main class="content">
        <div class="table-container">
            <div class="table-header">
                <h3>Data Kasir</h3>
            </div>
            <div class="search-container">
                <form method="GET" action="kasirtampil.php">
                    <input type="text" name="search" placeholder="Pencarian kasir..." required>
                    <button type="submit">Cari</button>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Id Kasir</th>
                            <th>Nama Kasir</th>
                            <th>Alamat</th>
                            <th>No Telp</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        require "koneksi.php";
                        $search = isset($_GET['search']) ? $_GET['search'] : '';
                        $sql = $search ?
                            mysqli_query($koneksi, "SELECT * FROM tbkasir_19023 WHERE namakasir LIKE '%$search%' ORDER BY idkasir DESC") :
                            mysqli_query($koneksi, "SELECT * FROM tbkasir_19023 ORDER BY idkasir DESC");

                        $no = 1;
                        while ($data = mysqli_fetch_array($sql)) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $data['namakasir']; ?></td>
                                <td><?php echo $data['alamat']; ?></td>
                                <td><?php echo $data['notelp']; ?></td>
                                <td>
                                    <?php if ($_SESSION['pengguna'] == "admin") { ?>
                                        <a href="editkasir.php?id=<?= $data['idkasir']; ?>"><i class="fas fa-edit"></i> Edit</a>
                                        <a href="hapuskasir.php?id=<?php echo $data['idkasir']; ?>" onclick="return confirm('Yakin akan menghapus data?');"><i class="fas fa-trash"></i> Hapus</a>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <?php if ($_SESSION['pengguna'] == "admin") { ?>
                <header>
                    <a href="tambahkasir.php" class="btn">Tambah Kasir</a>
                </header>
            <?php } ?>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        &copy; FardilaFaradiba
    </footer>

    <!-- Bootstrap JS and FontAwesome -->
    <script src="https://
