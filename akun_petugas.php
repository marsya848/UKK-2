<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['UserID']) || $_SESSION['role'] != 'petugas') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['UserID'];
$hari_ini = date('Y-m-d');

// 1. DATA PETUGAS
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE UserID = '$user_id'");
$data = mysqli_fetch_assoc($query);

// 2. STATISTIK
$res_pinjam = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE StatusPeminjaman = 'dipinjam'");
$total_pinjam = mysqli_fetch_assoc($res_pinjam)['total'] ?? 0;

$res_kembali = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE StatusPeminjaman = 'dikembalikan'");
$total_kembali = mysqli_fetch_assoc($res_kembali)['total'] ?? 0;

// 3. LOG HARIAN (Limit 4)
$query_log = mysqli_query($koneksi, "
    SELECT p.*, b.Judul, u.NamaLengkap 
    FROM peminjaman p 
    JOIN buku b ON p.BukuID = b.BukuID 
    JOIN users u ON p.UserID = u.UserID 
    ORDER BY p.PeminjamanID DESC 
    LIMIT 4
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petugas Panel - <?= htmlspecialchars($data['NamaLengkap']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --dark: #1e293b;
            --blue: #2563eb;
            --yellow: #f1c40f;
        }
        body { 
            background-color: #f1f5f9;
            background-image: radial-gradient(#000 0.5px, transparent 0.5px);
            background-size: 24px 24px;
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }

        .neo-card {
            background: #fff;
            border: 3px solid var(--dark);
            box-shadow: 8px 8px 0px var(--dark);
            border-radius: 20px;
            margin-bottom: 25px;
            overflow: hidden;
        }

        .profile-header {
            background: var(--blue);
            padding: 30px;
            color: white;
            border-bottom: 3px solid var(--dark);
            text-align: center;
        }

        .avatar-box {
            width: 80px; height: 80px;
            background: var(--yellow);
            border: 3px solid var(--dark);
            border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem; font-weight: 800; color: var(--dark);
            margin: 0 auto 15px;
            transform: rotate(-3deg);
        }

        .stat-box {
            background: #fff;
            border: 3px solid var(--dark);
            box-shadow: 4px 4px 0px var(--dark);
            border-radius: 15px;
            padding: 15px;
            text-align: center;
            transition: 0.2s;
        }
        .stat-box:hover { transform: translate(-2px, -2px); box-shadow: 6px 6px 0px var(--dark); }

        .log-item {
            padding: 10px 15px;
            border: 2px solid var(--dark);
            background: #fff;
            margin-bottom: 10px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-neo {
            border: 3px solid var(--dark);
            box-shadow: 4px 4px 0px var(--dark);
            border-radius: 12px;
            font-weight: 800;
            transition: 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-neo:hover { transform: translate(-2px, -2px); box-shadow: 6px 6px 0px var(--dark); color: white; }
    </style>
</head>
<body>

<?php include 'navbar_petugas.php'; ?>

<div class="container py-5">
    <div class="row g-4">
        
        <div class="col-lg-4">
            <div class="neo-card">
                <div class="profile-header">
                    <div class="avatar-box"><?= strtoupper(substr($data['NamaLengkap'], 0, 1)); ?></div>
                    <h4 class="fw-800 mb-0"><?= strtoupper($data['NamaLengkap']); ?></h4>
                </div>
                <div class="p-4">
                    <div class="mb-3">
                        <label class="small fw-bold text-muted text-uppercase">Email System</label>
                        <p class="fw-bold mb-0 text-dark"><?= htmlspecialchars($data['Email']); ?></p>
                    </div>
                    <div class="mb-4">
                        <label class="small fw-bold text-muted text-uppercase">Posisi</label>
                        <p class="fw-bold mb-0 text-primary">Petugas Perpustakaan</p>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="logout.php" class="btn btn-neo btn-danger py-2 text-white text-center">KELUAR</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="stat-box">
                        <span class="small fw-bold text-muted">TOTAL PINJAM</span>
                        <h2 class="fw-800 mb-0 text-primary"><?= $total_pinjam; ?></h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="stat-box" style="background: #fffbeb;">
                        <span class="small fw-bold text-muted">TOTAL KEMBALI</span>
                        <h2 class="fw-800 mb-0 text-warning"><?= $total_kembali; ?></h2>
                    </div>
                </div>
            </div>

            <div class="neo-card">
                <div class="p-3 border-bottom bg-light">
                    <h6 class="fw-800 mb-0">AKTIVITAS TERBARU</h6>
                </div>
                <div class="p-3">
                    <?php if (mysqli_num_rows($query_log) > 0): ?>
                        <?php while ($log = mysqli_fetch_assoc($query_log)): ?>
                            <div class="log-item">
                                <div>
                                    <div class="fw-800" style="font-size: 0.9rem;"><?= htmlspecialchars($log['Judul']); ?></div>
                                    <small class="text-muted fw-bold"><?= htmlspecialchars($log['NamaLengkap']); ?></small>
                                </div>
                                <span class="badge border border-2 border-dark <?= ($log['StatusPeminjaman'] == 'dipinjam') ? 'bg-primary text-white' : 'bg-warning text-dark'; ?> fw-800" style="font-size: 0.65rem;">
                                    <?= strtoupper($log['StatusPeminjaman']); ?>
                                </span>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-center text-muted py-3">Belum ada aktivitas.</p>
                    <?php endif; ?>

                    <div class="mt-3">
                        <a href="petugas_peminjaman.php" class="btn btn-neo btn-primary w-100 py-2 text-white text-center">KELOLA TRANSAKSI</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>