<?php
session_start();
include('../config/database.php');

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($koneksi, $query);

$data = mysqli_fetch_assoc($result);

if ($data) {
    $_SESSION['username'] = $data['username'];

    echo "<script>
        alert('Login berhasil!');
        window.location.href='../dashboard/index.php';
    </script>";
} else {
    echo "<script>
        alert('Login gagal!');
        window.location.href='login.php';
    </script>";
}
?>