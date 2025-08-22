<?php
require 'koneksi.php'; // Pastikan file koneksi ke database terhubung

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $nama_barang = $_POST['namabarang'];
    $harga_barang = $_POST['hargabarang'];
    $satuan = $_POST['satuan'];
    $stok_barang = $_POST['stokbarang'];

    // Query untuk memasukkan data ke tabel barang
    $sql = "INSERT INTO tbbarang_19023 (namabarang, hargabarang, satuan, stokbarang) 
            VALUES ('$nama_barang', '$harga_barang', '$satuan', '$stok_barang')";

    // Eksekusi query
    if (mysqli_query($koneksi, $sql)) {
        echo "Barang berhasil ditambahkan.";
        // Redirect kembali ke halaman daftar barang
        header("Location: barangtampil.php");
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
    }
}
?>