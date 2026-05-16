<?php
session_start();
include 'config.php'; // Mengambil koneksi database di folder public

/** @var mysqli $conn */

// 1. Tangkap parameter ID dari URL dengan aman
if (isset($_GET['id'])) {
    $id_produk = mysqli_real_escape_string($conn, $_GET['id']);
    
    // 2. Ambil data satu produk spesifik berdasarkan ID
    $query = mysqli_query($conn, "SELECT * FROM produk WHERE id = '$id_produk'");
    $produk = mysqli_fetch_assoc($query);

    // Antisipasi jika ID acak diketik di URL dan data tidak ada
    if (!$produk) {
        echo "<script>alert('Produk tidak ditemukan!'); window.location='sistem_kasir.php';</script>";
        exit;
    }
} else {
    // Jika ada yang mencoba akses langsung tanpa ID
    header("Location: sistem_kasir.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - <?= htmlspecialchars($produk['nama_produk']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8fafc;
        }
        .card-detail { 
            border: none;
            border-radius: 20px; 
            border-top: 6px solid #4f46e5; 
            overflow: hidden;
        }
        .product-icon-box {
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
            border-radius: 15px;
            min-height: 280px;
        }
        .badge-status {
            font-size: 0.85rem;
            padding: 6px 12px;
            border-radius: 30px;
        }
        .price-tag {
            font-size: 2rem;
            font-weight: 800;
            color: #10b981;
        }
        .stock-tag {
            font-size: 2rem;
            font-weight: 800;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-5 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="sistem_kasir.php">
            <i class="bi bi-cpu-fill text-warning me-2"></i>Adnan.Kasir
        </a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="sistem_kasir.php"><i class="bi bi-cart3 me-1"></i> Transaksi</a></li>
                <li class="nav-item"><a class="nav-link" href="kelola_produk.php"><i class="bi bi-boxes me-1"></i> Kelola Stok (CRUD)</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mb-5">
    <div class="mb-4">
        <a href="sistem_kasir.php" class="btn btn-outline-secondary rounded-pill px-4 btn-sm fw-bold">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Aplikasi Kasir
        </a>
    </div>

    <div class="card p-4 shadow card-detail">
        <div class="row g-5 align-items-center">
            
            <div class="col-md-5 text-center">
                <div class="product-icon-box d-flex flex-column align-items-center justify-content-center shadow-sm p-4">
                    <i class="bi bi-bag-check-fill text-indigo text-primary" style="font-size: 5rem;"></i>
                    <h4 class="text-dark fw-bold mt-3 mb-0"><?= htmlspecialchars($produk['nama_produk']) ?></h4>
                    <span class="text-muted mt-1 small">SKU-ID: #00<?= $produk['id'] ?></span>
                </div>
            </div>

            <div class="col-md-7">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="badge bg-primary rounded-pill px-3 py-2"><i class="bi bi-info-circle me-1"></i> Detail Riil POS</span>
                    <?php if($produk['stok'] > 0): ?>
                        <span class="badge bg-light-success text-success border border-success badge-status fw-bold">
                            <i class="bi bi-check-circle-fill me-1"></i> Tersedia
                        </span>
                    <?php else: ?>
                        <span class="badge bg-light-danger text-danger border border-danger badge-status fw-bold">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Stok Habis
                        </span>
                    <?php endif; ?>
                </div>

                <h1 class="fw-bold text-dark mb-1"><?= htmlspecialchars($produk['nama_produk']) ?></h1>
                <p class="text-muted">Manajemen Data Kasir Terintegrasi Lokal MySQLi</p>
                <hr class="my-4">

                <div class="row mb-4">
                    <div class="col-6 border-end">
                        <small class="text-muted d-block fw-bold text-uppercase tracking-wider">Harga Jual</small>
                        <span class="price-tag">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></span>
                    </div>
                    <div class="col-6 ps-4">
                        <small class="text-muted d-block fw-bold text-uppercase tracking-wider">Sisa Stok</small>
                        <span class="stock-tag <?= $produk['stok'] <= 5 ? 'text-danger' : 'text-dark' ?>">
                            <?= $produk['stok'] ?> <small class="fs-5 text-muted fw-normal">item</small>
                        </span>
                    </div>
                </div>

                <div class="bg-light p-3 rounded-3 mb-4 border-start border-4 border-warning">
                    <h6 class="fw-bold text-dark mb-1"><i class="bi bi-shield-fill-check text-warning me-1"></i> Proteksi Kuantitas Valid:</h6>
                    <p class="text-muted small mb-0">
                        Sistem kasir mendeteksi sisa stok di database secara *real-time*. Jumlah input Qty di bawah dikunci otomatis agar tidak dapat melampaui batas maksimal ketersediaan barang.
                    </p>
                </div>
                <hr class="my-4">

                <form action="sistem_kasir.php" method="POST">
                    <input type="hidden" name="id_produk" value="<?= $produk['id'] ?>">
                    
                    <div class="row g-3 align-items-center">
                        <div class="col-sm-4">
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-secondary text-white fw-bold">Qty</span>
                                <input type="number" name="jumlah" class="form-control text-center fw-bold" value="1" min="1" max="<?= $produk['stok'] ?>" <?= $produk['stok'] == 0 ? 'disabled' : '' ?> required>
                            </div>
                        </div>
                        <div class="col-sm-8">
                            <button type="submit" name="tambah_keranjang" class="btn btn-primary w-100 py-2-5 fw-bold shadow-sm rounded-3" <?= $produk['stok'] == 0 ? 'disabled' : '' ?>>
                                <i class="bi bi-cart-plus-fill me-2"></i> Konfirmasi & Masukkan Struk
                            </button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>