<?php
session_start();
include 'config.php';

/** @var mysqli $conn */ //

// Logika Tambah Item ke Keranjang
if (isset($_POST['tambah_keranjang'])) {
    $id = $_POST['id_produk'];
    $qty = $_POST['jumlah'];
    
    $res = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
    $p = mysqli_fetch_assoc($res);
    
    if ($p['stok'] >= $qty) {
        $_SESSION['keranjang'][] = [
            'id' => $id,
            'nama' => $p['nama_produk'],
            'harga' => $p['harga'],
            'jumlah' => $qty,
            'subtotal' => $p['harga'] * $qty
        ];
    } else {
        echo "<script>alert('Stok tidak mencukupi!');</script>";
    }
}

// Logika Selesai Belanja & Kurangi Stok
if (isset($_POST['bayar'])) {
    if (!empty($_SESSION['keranjang'])) {
        foreach ($_SESSION['keranjang'] as $item) {
            $id_p = $item['id'];
            $juml = $item['jumlah'];
            mysqli_query($conn, "UPDATE produk SET stok = stok - $juml WHERE id = $id_p");
        }
        unset($_SESSION['keranjang']);
        echo "<script>alert('Transaksi Berhasil!'); window.location='sistem_kasir.php';</script>";
    } else {
        echo "<script>alert('Keranjang masih kosong!');</script>";
    }
}

// Logika Reset/Kosongkan Keranjang
if (isset($_GET['reset'])) {
    unset($_SESSION['keranjang']);
    header("Location: sistem_kasir.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Kasir Modern - Adnan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @media print { .no-print { display: none !important; } }
        .card-kasir { border-radius: 15px; border-left: 5px solid #4f46e5; }
        /* Style tambahan agar link detail tidak mengganggu fungsi klik tombol produk */
        .btn-detail-pos {
            position: absolute;
            top: 5px;
            right: 5px;
            z-index: 10;
            font-size: 0.65rem !important;
            padding: 1px 4px !important;
            border-radius: 4px;
            background-color: rgba(255, 255, 255, 0.8);
        }
        .btn-detail-pos:hover {
            background-color: #ef4444;
            color: white !important;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 no-print">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">Adnan.Kasir</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="btn btn-outline-warning btn-sm my-1" href="/">&larr; Kembali ke Beranda Utama</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="sistem_kasir.php">Transaksi</a></li>
                <li class="nav-item"><a class="nav-link" href="kelola_produk.php">Kelola Stok (CRUD)</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <div class="row g-4">
        
        <div class="col-md-5 no-print">
            <div class="card p-4 shadow-sm card-kasir">
                <h5 class="mb-3 fw-bold text-dark">Pilih Menu</h5>
                <form method="POST">
                    
                    <div class="row g-2 mb-3" style="max-height: 380px; overflow-y: auto;">
                        <?php
                        $data = mysqli_query($conn, "SELECT * FROM produk WHERE stok > 0");
                        if (mysqli_num_rows($data) > 0):
                            while($d = mysqli_fetch_assoc($data)):
                        ?>
                        <div class="col-6 position-relative">
                            <a href="/detail-produk.php?id=<?= $d['id'] ?>" class="btn-detail-pos text-primary text-decoration-none fw-bold">
                                Detail
                            </a>
                            
                            <input type="radio" class="btn-check" name="id_produk" id="btn-check-<?= $d['id'] ?>" value="<?= $d['id'] ?>" autocomplete="off" required>
                            <label class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3 text-center" for="btn-check-<?= $d['id'] ?>" style="min-height: 90px;">
                                <small class="fw-bold text-truncate w-100"><?= $d['nama_produk'] ?></small>
                                <span class="badge bg-light text-dark mt-1 border">Rp <?= number_format($d['harga']) ?></span>
                                <div class="text-muted mt-1" style="font-size: 0.65rem;">Stok: <?= $d['stok'] ?></div>
                            </label>
                        </div>
                        <?php 
                            endwhile;
                        else:
                            echo "<div class='col-12 text-center text-muted py-4'>Tidak ada produk tersedia / stok habis.</div>";
                        endif;
                        ?>
                    </div>

                    <div class="input-group mb-3">
                        <span class="input-group-text bg-white">Qty</span>
                        <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                    </div>
                    
                    <button type="submit" name="tambah_keranjang" class="btn btn-primary w-100 py-2 fw-bold">
                        Tambah ke Keranjang
                    </button>
                </form>
            </div>
            
            <div class="card p-3 mt-4 shadow-sm">
                <canvas id="myChart"></canvas>
            </div>
        </div>

        <div class="col-md-7">
            <div id="area-cetak" class="card p-4 shadow-sm h-100">
                <div class="text-center mb-3">
                    <h4 class="fw-bold mb-1">STRUK PEMBAYARAN</h4>
                    <small class="text-muted">Adnan Store - Universitas Ma'arif Nahdlatul Ulama</small>
                </div>
                <hr>
                
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total = 0; 
                        if(!empty($_SESSION['keranjang'])): 
                            foreach($_SESSION['keranjang'] as $i): 
                                $total += $i['subtotal'];
                        ?>
                                <tr>
                                    <td><strong class="text-dark"><?= $i['nama'] ?></strong></td>
                                    <td class="text-end">Rp <?= number_format($i['harga']) ?></td>
                                    <td class="text-center"><?= $i['jumlah'] ?></td>
                                    <td class="text-end fw-bold text-secondary">Rp <?= number_format($i['subtotal']) ?></td>
                                </tr>
                        <?php 
                            endforeach; 
                        else:
                        ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada item di keranjang.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                
                <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-3 mt-4">
                    <h4 class="mb-0 fw-bold text-dark">TOTAL AKHIR:</h4>
                    <h3 class="mb-0 fw-bold text-success">Rp <?= number_format($total) ?></h3>
                </div>
                
                <form method="POST" class="no-print mt-4">
                    <div class="row g-2">
                        <div class="col-6">
                            <button type="button" onclick="window.print()" class="btn btn-outline-success w-100 py-2">
                                Cetak Struk
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="submit" name="bayar" class="btn btn-primary w-100 py-2 fw-bold" <?= empty($_SESSION['keranjang']) ? 'disabled' : '' ?>>
                                Selesaikan Transaksi
                            </button>
                        </div>
                    </div>
                </form>
                <div class="text-center no-print mt-3">
                    <a href="sistem_kasir.php?reset=1" class="btn btn-link btn-sm text-danger text-decoration-none" onclick="return confirm('Kosongkan semua isi keranjang belanja?')">Reset Kasir</a>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    new Chart("myChart", {
        type: "bar",
        data: {
            labels: ["Senin", "Selasa", "Rabu", "Kamis", "Jumat"],
            datasets: [{ 
                label: 'Transaksi',
                backgroundColor: "#4f46e5", 
                data: [12, 19, 3, 5, 2],
                borderRadius: 5
            }]
        },
        options: { 
            responsive: true,
            plugins: { 
                title: { display: true, text: 'Tren Penjualan Mingguan', font: { weight: 'bold' } },
                legend: { display: false }
            } 
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>