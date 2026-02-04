<?php
include 'config.php';
// Cek jika folder uploads belum ada, maka buat secara otomatis
if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_p = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $desc_p = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // 1. Simpan Produk Utama
    $sql_produk = "INSERT INTO products (nama_produk, deskripsi) VALUES ('$nama_p', '$desc_p')";
    if (mysqli_query($conn, $sql_produk)) {
        $id_baru = mysqli_insert_id($conn);

        // 2. Simpan Varian & Upload Gambar
        foreach ($_POST['varian'] as $key => $val) {
            $nama_v  = mysqli_real_escape_string($conn, $val);
            $harga_v = $_POST['harga'][$key];
            $stok_v  = $_POST['stok'][$key];

            // Proses File Foto
            $foto_name = $_FILES['foto_v']['name'][$key];
            $foto_tmp  = $_FILES['foto_v']['tmp_name'][$key];
            $foto_ext  = pathinfo($foto_name, PATHINFO_EXTENSION);
            $nama_baru = time() . "_" . $key . "." . $foto_ext; // Nama unik agar tidak bentrok
            $target    = "uploads/" . $nama_baru;

            if (move_uploaded_file($foto_tmp, $target)) {
                mysqli_query($conn, "INSERT INTO product_variants (product_id, nama_varian, harga, stok, foto_variant) 
                                     VALUES ('$id_baru', '$nama_v', '$harga_v', '$stok_v', '$nama_baru')");
            }
        }
        echo "<script>alert('Data Berhasil Disimpan!'); window.location='index.php';</script>";
    }
}
?>