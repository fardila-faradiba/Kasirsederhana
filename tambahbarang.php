<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SESSION['status'] != "login") {
    echo "
    <script>
        document.location = 'login.php';
    </script>
    ";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            padding: 20px;
        }
        form {
            max-width: 600px;
            margin: auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        label {
            display: block;
            margin-bottom: 10px;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            color: white;
            background-color: #007bff;
            cursor: pointer;
        }
        .btn-reset {
            background-color: #dc3545;
        }
    </style>
</head>
<body>
<header>
    <h1>Form Tambah Barang</h1>
</header>

<div class="container">
    <form action="koneksitambahbarang.php" method="POST">
        <label for="namabarang">Nama Barang:</label>
        <input type="text" id="namabarang" name="namabarang" placeholder="Masukkan nama barang" required>

        <label for="hargabarang">Harga Barang:</label>
        <input type="number" id="hargabarang" name="hargabarang" placeholder="Masukkan harga barang" required>

        <label for="satuan">Satuan:</label>
        <input type="text" id="satuan" name="satuan" placeholder="Masukkan satuan" required>

        <label for="stokbarang">Stok Barang:</label>
        <input type="number" id="stokbarang" name="stokbarang" placeholder="Masukkan stok barang" required>

        <button type="submit" class="btn">Simpan</button>
        <button type="reset" class="btn btn-reset">Reset</button>
    </form>
</div>
</body>
</html>
