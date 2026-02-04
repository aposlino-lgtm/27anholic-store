<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_pelanggan']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat_pelanggan']);
    
    // Nomor WA Anda yang sudah diformat ke 62
    $no_wa_admin = "62895395337750"; 

    $isi_pesanan = "🛍️ *PESANAN BARU - 27AN.HOLIC* 🛍️\n";
    $isi_pesanan .= "--------------------------------------------\n";
    $isi_pesanan .= "*Data Penerima:*\n";
    $isi_pesanan .= "👤 Nama: " . $nama . "\n";
    $isi_pesanan .= "📍 Alamat: " . $alamat . "\n";
    $isi_pesanan .= "--------------------------------------------\n\n";
    $isi_pesanan .= "*Rincian Belanja:*\n";

    $total_semua = 0;

    // Ambil detail barang dari session keranjang
    foreach ($_SESSION['cart'] as $variant_id => $item) {
        $subtotal = $item['harga'] * $item['qty'];
        $total_semua += $subtotal;

        $isi_pesanan .= "✨ *Product:* " . $item['nama'] . "\n";
        $isi_pesanan .= "🔢 *Jumlah:* " . $item['qty'] . " pcs\n";
        $isi_pesanan .= "💰 *Subtotal:* Rp " . number_format($subtotal) . "\n";
        $isi_pesanan .= "--------------------------------------------\n";
    }

    $isi_pesanan .= "\n💵 *TOTAL PEMBAYARAN: Rp " . number_format($total_semua) . "*\n";
    $isi_pesanan .= "--------------------------------------------\n";
    $isi_pesanan .= "Mohon diproses ya Kak! Terimakasih. 🙏";

    // Link WhatsApp
    $url_wa = "https://wa.me/" . $no_wa_admin . "?text=" . urlencode($isi_pesanan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Memproses Pesanan...</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .checkout-box { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 15px; shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .product-img-mini { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container text-center">
        <div class="checkout-box shadow">
            <div class="spinner-border text-danger mb-3" role="status"></div>
            <h4 class="fw-bold">Menyiapkan Pesanan...</h4>
            <p class="text-muted">Tunggu sebentar, rincian pesanan Anda sedang dikirim ke WhatsApp.</p>
            <hr>
            
            <div class="text-start mb-4">
                <h6>Ringkasan Belanja:</h6>
                <?php foreach($_SESSION['cart'] as $item): ?>
                    <div class="d-flex align-items-center mb-3 border-bottom pb-2">
                        <img src="uploads/<?= $item['foto']; ?>" class="product-img-mini me-3" alt="foto">
                        <div>
                            <div class="small fw-bold"><?= $item['nama']; ?></div>
                            <div class="small text-danger">Rp <?= number_format($item['harga']); ?> x <?= $item['qty']; ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="d-flex justify-content-between fw-bold mt-2">
                    <span>Total Keseluruhan:</span>
                    <span class="text-danger">Rp <?= number_format($total_semua); ?></span>
                </div>
            </div>

            <a href="<?= $url_wa; ?>" class="btn btn-success w-100 fw-bold py-2">BUKA WHATSAPP SEKARANG</a>
        </div>
    </div>

    <script>
        // Otomatis mengarahkan ke WhatsApp setelah 3 detik
        setTimeout(function(){
            window.location.href = "<?= $url_wa; ?>";
        }, 3000);
    </script>
</body>
</html>

<?php
    // Opsional: Hapus komentar di bawah ini jika ingin keranjang langsung kosong setelah checkout
    // unset($_SESSION['cart']);
    exit;
}
?>