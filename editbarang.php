<?php
require "koneksi.php";

// Check if 'id' is passed via GET and fetch the data
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($koneksi, "SELECT * FROM tbbarang_19023 WHERE idbarang = '$id'");
    $data = mysqli_fetch_array($query);
}

// Check if the update form is submitted
if (isset($_POST['update'])) {
    $nama = $_POST['namabarang'];
    $harga = $_POST['hargabarang'];
    $satuan = $_POST['satuan'];
    $stok = $_POST['stokbarang'];

    // Update the database with the new values
    $query = mysqli_query($koneksi, "UPDATE tbbarang_19023 SET namabarang = '$nama', hargabarang = '$harga', satuan = '$satuan', stokbarang = '$stok' WHERE idbarang = '$id'");

    // If the query is successful, redirect to index.php
    if ($query) {
        header("Location: index.php");
        exit(); // Always use exit() after header redirect to stop script execution
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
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
            background-color: #007bff; /* Blue */
            cursor: pointer;
        }
        .btn-reset {
            background-color: #dc3545; /* Red */
        }
    </style>
</head>
<body>
    <h1>Edit Barang</h1>
    <form method="post">
        <label>Nama Barang:</label>
        <input type="text" name="namabarang" value="<?php echo htmlspecialchars($data['namabarang']); ?>" required>
        <br>
        <label>Harga Barang:</label>
        <input type="number" name="hargabarang" value="<?php echo htmlspecialchars($data['hargabarang']); ?>" required>
        <br>
        <label>Satuan:</label>
        <input type="text" name="satuan" value="<?php echo htmlspecialchars($data['satuan']); ?>" required>
        <br>
        <label>Stok Barang:</label>
        <input type="number" name="stokbarang" value="<?php echo htmlspecialchars($data['stokbarang']); ?>" required>
        <br>
        <button type="submit" name="update" class="btn">Simpan</button>
    </form>
</body>
</html>