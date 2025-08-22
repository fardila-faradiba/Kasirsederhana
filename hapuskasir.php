<?php
require "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM tbkasir_19023 WHERE idkasir='$id'");
}

header("Location: kasirtampil.php");