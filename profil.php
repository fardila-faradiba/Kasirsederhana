<?php
session_start();
if ($_SESSION['status'] != "login") {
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
    <title>Profil Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Profil Styling */
        .profil-container {
            max-width: 800px;
            margin: 50px auto;
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .profil-header {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .profil-info {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 20px;
        }

        .profil-info img {
            border-radius: 50%;
            width: 120px;
            height: 120px;
            margin-bottom: 15px;
        }

        .profil-info h5 {
            font-size: 1.2rem;
            color: #34495e;
        }

        .profil-info p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="profil-container">
        <h2 class="profil-header">Profil Pengguna</h2>
        <div class="profil-info">
            <!-- Informasi Pengguna -->
            <h5>Nama: <?php echo $_SESSION['username']; ?></h5>
            <p>Level Pengguna: <?php echo $_SESSION['pengguna']; ?></p>
        </div>
        
        <div class="text-center mt-4">
            <a href="beranda.php" class="btn btn-secondary">Kembali ke Beranda</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>
