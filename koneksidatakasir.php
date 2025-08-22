<?php
require 'koneksi.php'; // Pastikan file koneksi ke database terhubung

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama_kasir = $_POST['namakasir'];
    $alamat = $_POST['alamat'];
    $notelp= $_POST['notelp'];
    $password= $_POST['password'];
    

    // Query untuk memasukkan data ke tabel barang
    $sql = "INSERT INTO tbkasir_19023 (namakasir, alamat, notelp, password)
            VALUES ('$nama_kasir', '$alamat', '$notelp', '$password')";

    // Eksekusi query
    if (mysqli_query($koneksi, $sql)) {
        echo "Kasir berhasil ditambahkan.";
        // Redirect kembali ke halaman daftar barang
        header("Location: kasirtampil.php");
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
    }
}
?>