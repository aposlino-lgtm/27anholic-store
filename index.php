<?php 
include 'config.php'; 
// Memastikan session aktif untuk menghitung jumlah keranjang
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta property="og:title" content="27AN.HOLIC - Katalog Skincare Terpercaya">
<meta property="og:description" content="Sedia Skincare & Kosmetik. Pesan mudah via WhatsApp!">
<meta property="og:image" content="https://alamat-web-anda.com/uploads/logo.jpg">
<meta property="og:url" content="https://alamat-web-anda.com">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>27AN.HOLIC - Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --shopee-orange: #ee4d2d; }
        body { background-color: #f5f5f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background-color: white; border-bottom: 2px solid var(--shopee-orange); box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        
        /* Tampilan Grid: 2 kolom di HP, 4 kolom di Laptop */
        .product-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; padding: 10px; }
        @media (min-width: 768px) { .product-grid { grid-template-columns: repeat(4, 1fr); gap: 20px; } }

        .product-card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: 0.3s; background: #fff; border-radius: 8px; overflow: hidden; height: 100%; }
        .product-card:hover { transform: translateY(-3px); }
        
        /* Pastikan tinggi gambar seragam agar kotak tidak naik turun */
        .img-container { height: 180px; overflow: hidden; background: #f8f8f8; position: relative; }
        .img-container img { width: 100%; height: 100%; object-fit: cover; }
        
        .price { color: var(--shopee-orange); font-weight: bold; font-size: 1rem; }
        .btn-buy { background-color: var(--shopee-orange); color: white; border: none; font-weight: bold; }
        .btn-buy:hover { background-color: #d73211; color: white; }
        
        /* Tombol WA Melayang */
        .wa-float { position: fixed; bottom: 20px; left: 20px; background: #25d366; color: white; border-radius: 50px; padding: 10px 15px; text-decoration: none; z-index: 1000; font-weight: bold; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
    </style>
</head>
<body>
    <a href="https://wa.me/62895395337750" class="wa-float" target="_blank">💬 Chat Admin</a>

    <nav class="navbar navbar-expand navbar-light sticky-top mb-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-danger" href="index.php">27AN.HOLIC</a>
            <div class="ms-auto">
                <a href="keranjang.php" class="btn btn-outline-danger btn-sm position-relative">
                    🛒 Keranjang
                    <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?= count($_SESSION['cart']); ?>
                    </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="product-grid">
        <?php
        $filter_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : null;
        $sql = $filter_id ? "SELECT * FROM products WHERE id = '$filter_id'" : "SELECT * FROM products ORDER BY id DESC";
        
        $res = mysqli_query($conn, $sql);
        if(mysqli_num_rows($res) > 0) {
            while ($p = mysqli_fetch_array($res)) :
                $v_res = mysqli_query($conn, "SELECT * FROM product_variants WHERE product_id = ".$p['id']." LIMIT 1");
                $v_def = mysqli_fetch_assoc($v_res);

                $harga_tampil = isset($v_def['harga']) ? number_format($v_def['harga']) : '0';
                $foto_tampil  = (isset($v_def['foto_variant']) && $v_def['foto_variant'] != '') ? $v_def['foto_variant'] : 'default.jpg';
        ?>
            <div class="product-card d-flex flex-column">
                <div class="img-container">
                    <img id="main-img-<?= $p['id']; ?>" src="uploads/<?= $foto_tampil; ?>" alt="produk">
                </div>
                <div class="card-body p-2 d-flex flex-column justify-content-between">
                    <div>
                        <p class="mb-1 text-truncate fw-bold small text-dark"><?= htmlspecialchars($p['nama_produk']); ?></p>
                        <p class="price mb-2" id="main-price-<?= $p['id']; ?>">Rp <?= $harga_tampil; ?></p>
                    </div>
                    
                    <?php if ($v_def): ?>
                    <form action="keranjang.php" method="POST" class="mt-auto">
                        <input type="hidden" name="product_id" value="<?= $p['id']; ?>">
                        
                        <select name="variant_id" class="form-select form-select-sm mb-2" 
                                onchange="changeProduct(this, <?= $p['id']; ?>)" required style="font-size: 0.8rem;">
                            <?php
                            $all_v = mysqli_query($conn, "SELECT * FROM product_variants WHERE product_id = ".$p['id']);
                            while ($v = mysqli_fetch_array($all_v)) :
                            ?>
                            <option value="<?= $v['id']; ?>" 
                                    data-img="uploads/<?= $v['foto_variant']; ?>" 
                                    data-price="<?= number_format($v['harga']); ?>">
                                <?= htmlspecialchars($v['nama_varian']); ?>
                            </option>
                            <?php endwhile; ?>
                        </select>

                        <div class="input-group input-group-sm mb-2">
                            <input type="number" name="qty" class="form-control text-center px-1" value="1" min="1" required>
                            <button type="submit" class="btn btn-buy">Beli</button>
                        </div>
                    </form>
                    <button type="button" class="btn btn-light btn-sm w-100 border" onclick="shareProduct('<?= $p['id']; ?>')" style="font-size: 0.7rem;">🔗 Bagi Link</button>
                    <?php else: ?>
                        <span class="badge bg-secondary w-100 mt-auto">Stok Kosong</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; 
        } else {
            echo "<p class='text-center col-12 py-5'>Belum ada produk yang diunggah.</p>";
        } ?>
        </div> 
    </div>

    <script>
    function changeProduct(el, pid) {
        let opt = el.options[el.selectedIndex];
        document.getElementById('main-img-' + pid).src = opt.getAttribute('data-img');
        document.getElementById('main-price-' + pid).innerText = 'Rp ' + opt.getAttribute('data-price');
    }

    function shareProduct(id) {
        // Mendapatkan link satu produk
        const url = window.location.origin + window.location.pathname + '?id=' + id;
        navigator.clipboard.writeText(url).then(() => {
            alert("Link produk berhasil disalin! Silakan bagikan ke WhatsApp.");
        });
    }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>