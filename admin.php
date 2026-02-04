<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin GlowStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container" style="max-width: 800px;">
        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white">Tambah Produk & Varian</div>
            <div class="card-body">
                <form action="proses_simpan.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label>Nama Produk Utama</label>
                        <input type="text" name="nama_produk" class="form-control" placeholder="Contoh: Serum Acne" required>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                    </div>
                    <hr>
                    <h6>Varian (Harga & Foto Per Warna/Ukuran)</h6>
                    <div id="list-varian">
                        <div class="row g-2 mb-3 align-items-end border-bottom pb-3">
                            <div class="col-md-3">
                                <label class="small">Nama Varian</label>
                                <input type="text" name="varian[]" class="form-control" placeholder="Shade 01" required>
                            </div>
                            <div class="col-md-3">
                                <label class="small">Harga</label>
                                <input type="number" name="harga[]" class="form-control" required>
                            </div>
                            <div class="col-md-2">
                                <label class="small">Stok</label>
                                <input type="number" name="stok[]" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="small">Foto Varian</label>
                                <input type="file" name="foto_v[]" class="form-control" accept="image/*" required>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary" onclick="addBaris()">+ Tambah Varian</button>
                    <button type="submit" class="btn btn-primary w-100 mt-4">Simpan Produk</button>
                </form>
            </div>
        </div>
    </div>

    <script>
    function addBaris() {
        let area = document.getElementById('list-varian');
        let html = `<div class="row g-2 mb-3 align-items-end border-bottom pb-3">
            <div class="col-md-3"><input type="text" name="varian[]" class="form-control" required></div>
            <div class="col-md-3"><input type="number" name="harga[]" class="form-control" required></div>
            <div class="col-md-2"><input type="number" name="stok[]" class="form-control" required></div>
            <div class="col-md-4"><input type="file" name="foto_v[]" class="form-control" accept="image/*" required></div>
        </div>`;
        area.insertAdjacentHTML('beforeend', html);
    }
    </script>
</body>
</html>