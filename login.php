<?php
session_start();
require "koneksi.php";

if (isset($_POST['login'])) { // Pengecekan apakah tombol login diklik
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = mysqli_query($koneksi, "SELECT * FROM tbadmin_19023 WHERE username = '$user' AND password = MD5('$pass')");
    if (mysqli_num_rows($sql) > 0) {
        $_SESSION['status'] = "login";
        $_SESSION['pengguna'] = "admin";
        $_SESSION['username'] = "$user";
        echo "
            <script>
                document.location = 'index.php';
            </script>
        ";
    } else {
        $sql = mysqli_query($koneksi, "SELECT * FROM tbkasir_19023 WHERE notelp = '$user' AND password = MD5 ('$pass')");
        if (mysqli_num_rows($sql) > 0) {
            $_SESSION['status'] = "login";
            $_SESSION['pengguna'] = "kasir";
            $_SESSION['username'] = "$user";  
            echo "
                <script>
                    document.location = 'index.php';
                </script>
            ";
        } else {
            echo "
                <script>
                    alert('Username atau password salah!');
                </script>
            ";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Style for the eye icon */
        .password-wrapper {
            position: relative;
        }
        .eye-icon {
            position: absolute;
            top: 70%;
            right: 10px;
            transform: translateY(-50%);
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow p-4" style="width: 100%; max-width: 400px;">
            <h1 class="text-center mb-4">Login</h1>
            <form method="post">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="mb-3 password-wrapper">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                    <span class="eye-icon" onclick="togglePassword()">
                        <img src="https://cdn-icons-png.flaticon.com/512/709/709612.png" alt="Show Password" width="20">
                    </span>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="rememberMe" name="rememberMe">
                    <label class="form-check-label" for="rememberMe">Ingat Saya</label>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary" name="login">Login</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript to toggle password visibility -->
    <script>
        function togglePassword() {
            var passwordInput = document.getElementById("password");
            var eyeIcon = document.querySelector(".eye-icon img");
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeIcon.src = "https://cdn-icons-png.flaticon.com/512/565/565655.png"; // Icon for "hide password"
            } else {
                passwordInput.type = "password";
                eyeIcon.src = "https://cdn-icons-png.flaticon.com/512/709/709612.png"; // Icon for "show password"
            }
        }
    </script>
</body>
</html>
