<?php
require "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($koneksi, "SELECT * FROM tbkasir_19023 WHERE idkasir='$id'");

    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_array($result);
    } else {
        echo "Data kasir tidak ditemukan.";
        exit;
    }
} else {
    // Redirect jika tidak ada ID yang diberikan
    header("Location: kasirtampil.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $namakasir = $_POST['namakasir'];
    $alamat = $_POST['alamat'];
    $notelp = $_POST['notelp'];

    if (mysqli_query($koneksi, "UPDATE tbkasir_19023 SET namakasir='$namakasir', alamat='$alamat', notelp='$notelp' WHERE idkasir='$id'")) {
        header("Location: kasirtampil.php");
        exit;
    } else {
        echo "Gagal memperbarui data kasir.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kasir</title>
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
    </style>
</head>
<body>
    <h1>Edit Kasir</h1>
    <form method="post">
        <label>Nama Kasir:</label>
        <input type="text" name="namakasir" value="<?php echo htmlspecialchars($data['namakasir']); ?>" required>
        <br>
        <label>Alamat:</label>
        <input type="text" name="alamat" value="<?php echo htmlspecialchars($data['alamat']); ?>" required>
        <br>
        <label>No Telp:</label>
        <input type="text" name="notelp" value="<?php echo htmlspecialchars($data['notelp']); ?>" required>
        <br>
        <button type="submit" class="btn">Simpan</button>
    </form>
</body>
</html>
