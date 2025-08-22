<?php
require  "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM tbbarang_19023 WHERE idbarang='$id'");
}

header("Location: barangtampil.php");