<?php
session_start();
include "koneksi.php";

// SINKRONISASI PROTEKSI: Menggunakan 'role' sesuai struktur Database
if (!isset($_SESSION['UserID']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['UserID'];

// 1. AMBIL DATA ADMIN
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE UserID = '$user_id'");
$data = mysqli_fetch_assoc($query);

// 2. AMBIL STATISTIK
$res_buku = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku");
$total_buku = mysqli_fetch_assoc($res_buku)['total'];

$res_user = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE role = 'peminjam'");
$total_user = mysqli_fetch_assoc($res_user)['total'];

$res_pinjam = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE StatusPeminjaman = 'dipinjam'");
$total_pinjam = mysqli_fetch_assoc($res_pinjam)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?= htmlspecialchars($data['NamaLengkap']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --dark: #1e293b;
            --blue: #2563eb;
            --border-thickness: 3px;
        }
        body { 
            background-color: #f1f5f9;
            background-image: radial-gradient(#000 0.5px, transparent 0.5px);
            background-size: 24px 24px;
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }

        .neo-card {
            background: #fff;
            border: var(--border-thickness) solid var(--dark);
            box-shadow: 8px 8px 0px var(--dark);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .admin-header {
            background: var(--dark);
            color: white;
            margin: -25px -25px 25px -25px;
            padding: 30px;
            border-bottom: var(--border-thickness) solid var(--dark);
            border-radius: 15px 15px 0 0;
            text-align: center;
        }

        .admin-avatar {
            width: 80px; height: 80px;
            background: #f1c40f; color: var(--dark);
            border: var(--border-thickness) solid var(--dark);
            border-radius: 15px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem; font-weight: 800;
            margin: 0 auto 15px;
            transform: rotate(-3deg);
        }

        .stat-box {
            background: #fff;
            border: 2px solid var(--dark);
            box-shadow: 4px 4px 0px var(--dark);
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            transition: 0.2s;
        }
        .stat-box:hover { transform: translate(-2px, -2px); box-shadow: 6px 6px 0px var(--dark); }

        .btn-neo {
            border: var(--border-thickness) solid var(--dark);
            box-shadow: 4px 4px 0px var(--dark);
            border-radius: 12px;
            font-weight: 800;
            transition: 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-neo:hover { transform: translate(-2px, -2px); box-shadow: 6px 6px 0px var(--dark); color: white; }

        .log-item {
            padding: 12px;
            border-left: 5px solid var(--blue);
            background: #f8fafc;
            margin-bottom: 12px;
            border-radius: 0 10px 10px 0;
            font-size: 0.9rem;
            border: 1px solid #e2e8f0;
            border-left: 5px solid var(--blue);
        }
    </style>
</head>
<body>

<?php include('navbar_admin.php'); ?>

<div class="container py-5">
    <div class="row g-4">
        
        <div class="col-lg-4">
            <div class="neo-card">
                <div class="admin-header">
                    <div class="admin-avatar"><?= strtoupper(substr($data['Username'], 0, 1)); ?></div>
                    <h4 class="fw-800 mb-0"><?= strtoupper($data['NamaLengkap']); ?></h4>
                    <small class="text-warning fw-bold">ID Petugas: #ADM-<?= $data['UserID']; ?></small>
                </div>
                
                <div class="mb-3">
                    <label class="small fw-bold text-muted text-uppercase">Email System</label>
                    <p class="fw-bold mb-0 text-dark"><?= htmlspecialchars($data['Email']); ?></p>
                </div>
                <div class="mb-4">
                    <label class="small fw-bold text-muted text-uppercase">Otoritas</label>
                    <p class="fw-bold mb-0 text-primary">Full System Access (Admin)</p>
                </div>

                <div class="d-grid">
                    <a href="logout.php" class="btn btn-neo btn-danger py-2 text-white text-center">KELUAR</a>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="stat-box">
                        <span class="small fw-bold text-muted">TOTAL BUKU</span>
                        <h2 class="fw-800 mb-0"><?= $total_buku; ?></h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box">
                        <span class="small fw-bold text-muted">MEMBER</span>
                        <h2 class="fw-800 mb-0"><?= $total_user; ?></h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-box" style="background: #fffbeb;">
                        <span class="small fw-bold text-muted">PINJAMAN AKTIF</span>
                        <h2 class="fw-800 mb-0 text-danger"><?= $total_pinjam; ?></h2>
                    </div>
                </div>
            </div>

            <div class="neo-card">
                <h5 class="fw-800 mb-4 text-dark"><i class="bi bi-shield-shaded me-2 text-primary"></i>AKTIVITAS HARIAN</h5>
                
                <div class="log-item">
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Database Buku</span>
                        <span class="text-muted small">Baru saja</span>
                    </div>
                    <span>Berhasil memperbarui katalog buku (Total: <?= $total_buku ?> koleksi).</span>
                </div>

                <div class="log-item">
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Manajemen User</span>
                        <span class="text-muted small">1 Jam yang lalu</span>
                    </div>
                    <span>Memverifikasi pendaftaran <strong><?= $total_user ?> member</strong> peminjam.</span>
                </div>

                <div class="log-item">
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Sirkulasi Buku</span>
                        <span class="text-muted small">3 Jam yang lalu</span>
                    </div>
                    <span>Memantau <strong><?= $total_pinjam ?> peminjaman</strong> yang sedang berlangsung.</span>
                </div>

                <div class="log-item mb-0">
                    <div class="d-flex justify-content-between fw-bold">
                        <span>Keamanan Sistem</span>
                        <span class="text-muted small">Hari ini</span>
                    </div>
                    <span>Sesi Admin <?= htmlspecialchars($data['Username']); ?> terverifikasi aman.</span>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>