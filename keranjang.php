<?php
include 'config.php';

// --- LOGIKA 1: MENAMBAHKAN KE KERANJANG ---
if (isset($_POST['variant_id'])) {
    $variant_id = $_POST['variant_id'];
    $qty = 1; // Default beli 1, bisa dikembangkan dengan input qty

    // Ambil detail produk dan varian dari database
    $sql = "SELECT p.nama_produk, v.nama_varian, v.harga, v.foto_variant 
            FROM product_variants v 
            JOIN products p ON v.product_id = p.id 
            WHERE v.id = '$variant_id'";
    $query = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        // Simpan ke dalam Session Keranjang
        // Kita gunakan variant_id sebagai kunci agar produk yang sama tidak double baris
        if (isset($_SESSION['cart'][$variant_id])) {
            $_SESSION['cart'][$variant_id]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$variant_id] = [
                'nama'  => $data['nama_produk'] . " - " . $data['nama_varian'],
                'harga' => $data['harga'],
                'foto'  => $data['foto_variant'],
                'qty'   => $qty
            ];
        }
    }
    header("Location: keranjang.php"); // Refresh ke halaman keranjang
    exit;
}

// --- LOGIKA 2: MENGHAPUS ITEM ---
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    unset($_SESSION['cart'][$id_hapus]);
    header("Location: keranjang.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Keranjang Belanja - 27AN.HOLIC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .img-cart { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; }
        .btn-checkout { background-color: #ee4d2d; color: white; border: none; padding: 10px 20px; font-weight: bold; }
        .btn-checkout:hover { background-color: #d73211; color: white; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-light bg-white border-bottom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-danger" href="index.php">← Kembali ke Toko</a>
        <span class="navbar-text fw-bold text-dark">Keranjang Belanja</span>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th colspan="2">Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_belanja = 0;
                    if (!empty($_SESSION['cart'])): 
                        foreach ($_SESSION['cart'] as $id => $item): 
                            $subtotal = $item['harga'] * $item['qty'];
                            $total_belanja += $subtotal;
                    ?>
                    <tr>
                        <td><img src="uploads/<?= $item['foto']; ?>" class="img-cart"></td>
                        <td>
                            <div class="fw-bold"><?= $item['nama']; ?></div>
                        </td>
                        <td>Rp <?= number_format($item['harga']); ?></td>
                        <td><?= $item['qty']; ?></td>
                        <td class="fw-bold text-danger">Rp <?= number_format($subtotal); ?></td>
                        <td>
                            <a href="keranjang.php?hapus=<?= $id; ?>" class="btn btn-sm btn-outline-secondary">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Keranjang Anda kosong. Yuk belanja dulu!</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php if (!empty($_SESSION['cart'])): ?>
            <div class="d-flex justify-content-between align-items-center mt-4">
                <h4>Total: <span class="text-danger">Rp <?= number_format($total_belanja); ?></span></h4>
                <a href="https://wa.me/628123456789?text=<?= urlencode("Halo Admin, saya mau pesan:\n" . (isset($item) ? "..." : "") . "\nTotal: Rp " . number_format($total_belanja)); ?>" 
                   class="btn btn-checkout">PESAN VIA WHATSAPP</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>