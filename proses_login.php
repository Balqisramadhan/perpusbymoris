<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($query);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['login'] = true;
    $_SESSION['username'] = $user['username'];
    $_SESSION['tipe'] = $user['level'];
    $_SESSION['nama'] = $user['nama'];
    


    switch ($user['level']) {
        case 'Admin':
            header("Location: admin/index.php?page=user");
            # code...
            break;
        case 'Operator':
            header("Location: index.php?page=buku");
            // header("Location: index.php?page=dashboard");
            // echo "anda berhasil login";
            # code...
            break;
    }
} else {
    header('location:login.php?ket=gagal');
}
