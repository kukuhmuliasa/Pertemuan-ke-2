<?php

session_start();
$username_valid = "unnes";
$password_valid = "12345";

if(!isset($_POST['username']) || !isset($_POST['password'])) {
    header('Location: index.html');
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

echo "Welcome : " . htmlspecialchars($username, ENT_QUOTES, 'UTF-8') . "<br>";

if ($username == $username_valid && $password == $password_valid) {

    $_SESSION['login'][] = [
        'username' => $username,
        'login_at' => date('Y-m-d H:i:s')
    ];

    //jika benar

    echo "Login berhasil! ";
    $jumlah_login = count($_SESSION['login']);
    echo "Selamat Datang, $username, anda telah login sebanyak $jumlah_login kali";
    echo '<br>';
    echo '<a href="logout.php">Logout</a>';
    
    echo '<pre>';
    var_dump($_SESSION['login']);


} else {
    echo "Username atau Password salah!";
}
