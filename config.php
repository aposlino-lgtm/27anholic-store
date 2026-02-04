<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah sedang di Laptop atau di Hosting
if ($_SERVER['SERVER_NAME'] == 'localhost') {
    // --- SETTING UNTUK LAPTOP (XAMPP) ---
    $db_host = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "skincare_db"; 
} else {
    // --- SETTING UNTUK HOSTING (000WEBHOST) ---
    // GANTI SESUAI DATA DI DATABASE MANAGER HOSTING ANDA!
    $db_host = "localhost";
    $db_user = "id22334455_user_anda"; 
    $db_pass = "PasswordDatabaseAnda123";
    $db_name = "id22334455_nama_db_anda";
}

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Gagal terhubung ke database: " . mysqli_connect_error());
}
?>