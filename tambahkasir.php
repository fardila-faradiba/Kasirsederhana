<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if($_SESSION['status'] != "login"){
    echo "
    <script>
        document.location = 'login.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kasir</title>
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
            background-color: #007bff; /* Blue */
            cursor: pointer;
        }
        .btn-reset {
            background-color: #dc3545; /* Red */
        }
    </style>
</head>
<body>
<header>
        <h7>Form Tambah Kasir</h7>
    </header>

    <div class="form-container">
    <form action="koneksidatakasir.php" method="POST">
            <label for="namakasir">Nama Kasir:</label>
            <input type="text" id="namakasir" name="namakasir" placeholder="Masukkan nama kasir" required>

            <label for="alamat">Alamat:</label>
            <input type="text" id="alamat" name="alamat" placeholder="Masukkan alamat anda" required>

            <label for="notelp">No Telp:</label>
            <input type="text" id="notelp" name="notelp" placeholder="Masukkan notelp" required>

            <label for="password">Password:</label>
            <input type="text" id="password" name="password" placeholder="Masukkan password" required>

            <button type="submit" class="btn">Simpan</button>
            <button type="reset" class="btn btn-reset">Reset</button>
        </form>

    </div>
    </form>
</body>
</html>