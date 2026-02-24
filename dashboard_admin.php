<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas')) {
    header("Location: index.php"); exit;
}

// Data Statistik
$count_buku = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku"))['total'];
$count_user = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE role='peminjam'"))['total'];
$count_pinjam = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE StatusPeminjaman='dipinjam'"))['total'];
$count_ulasan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM ulasanbuku"))['total'];

$recent_logs = mysqli_query($koneksi, "SELECT p.*, u.NamaLengkap, b.Judul FROM peminjaman p 
                                       JOIN users u ON p.UserID = u.UserID 
                                       JOIN buku b ON p.BukuID = b.BukuID 
                                       ORDER BY p.PeminjamanID DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Dashboard | SMAN 1 Singkohor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --main-blue: #0061ff;
            --light-blue: #60a5fa;
            --cyan-blue: #22d3ee;
            --dark-blue: #1e40af;
            --glass: rgba(255, 255, 255, 0.8);
        }

        body {
            background-color: #f0f7ff;
            background-image: 
                radial-gradient(circle at 20% 20%, rgba(0, 97, 255, 0.05) 0%, transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(34, 211, 238, 0.05) 0%, transparent 40%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #0f172a;
            min-height: 100vh;
        }

        /* --- Animasi --- */
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        @keyframes pulse-blue {
            0% { box-shadow: 0 0 0 0 rgba(0, 97, 255, 0.4); }
            70% { box-shadow: 0 0 0 15px rgba(0, 97, 255, 0); }
            100% { box-shadow: 0 0 0 0 rgba(0, 97, 255, 0); }
        }

        /* --- Header: Biru Professional --- */
        .header-card {
            background: linear-gradient(135deg, var(--main-blue) 0%, var(--dark-blue) 100%);
            border-radius: 30px;
            padding: 3rem;
            color: white;
            box-shadow: 0 20px 40px rgba(0, 97, 255, 0.2);
            position: relative;
            overflow: hidden;
            margin-bottom: 3rem;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .header-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .floating-icon-box {
            font-size: 8rem;
            color: rgba(255, 255, 255, 0.2);
            animation: float 4s ease-in-out infinite;
            display: inline-block;
        }

        .clock-pill {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(5px);
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1.5rem;
        }

        /* --- Stats Card --- */
        .stat-card {
            background: var(--glass);
            backdrop-filter: blur(15px);
            border-radius: 24px;
            padding: 1.5rem;
            border: 1px solid white;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(0,0,0,0.02);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            border-color: var(--main-blue);
            box-shadow: 0 15px 30px rgba(0, 97, 255, 0.1);
        }

        .icon-shape {
            width: 55px; height: 55px;
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
            color: var(--main-blue);
            margin-bottom: 1rem;
        }

        /* --- Action Links --- */
        .control-btn {
            background: white;
            padding: 1.2rem;
            border-radius: 20px;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #334155;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
        }

        .control-btn:hover {
            background: #f0f7ff;
            border-color: var(--main-blue);
            color: var(--main-blue);
            transform: translateX(10px);
        }

        .btn-icon {
            width: 45px; height: 45px;
            border-radius: 12px;
            background: #f1f5f9;
            display: flex; align-items: center; justify-content: center;
            margin-right: 1rem;
            font-size: 1.2rem;
        }

        /* --- Table Styling --- */
        .table-glass {
            background: var(--glass);
            border-radius: 24px;
            padding: 2rem;
            border: 1px solid white;
        }

        .status-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 5px;
            background: var(--main-blue);
            animation: pulse-blue 2s infinite;
        }

    </style>
</head>
<body>

<?php include('navbar_admin.php'); ?>

<div class="container py-5">
    
    <div class="header-card">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="clock-pill">
                    <i class="bi bi-cpu-fill"></i>
                    SYSTEM ACTIVE • <span id="time-now">00:00:00</span>
                </div>
                <h1 class="header-title">Welcome Back, <?= $_SESSION['Username'] ?>!</h1>
                <p class="opacity-75 fs-5">Digital Library Management Pustaka Matcha.</p>
            </div>
            <div class="col-md-4 text-center d-none d-md-block">
                <div class="floating-icon-box">
                    <i class="bi bi-layers-half"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="icon-shape"><i class="bi bi-book"></i></div>
                <div class="small fw-bold text-muted text-uppercase">Buku</div>
                <h2 class="fw-800 mb-0"><?= $count_buku ?></h2>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="icon-shape"><i class="bi bi-person-badge"></i></div>
                <div class="small fw-bold text-muted text-uppercase">Anggota</div>
                <h2 class="fw-800 mb-0"><?= $count_user ?></h2>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="icon-shape"><i class="bi bi-arrow-repeat"></i></div>
                <div class="small fw-bold text-muted text-uppercase">Dipinjam</div>
                <h2 class="fw-800 mb-0"><?= $count_pinjam ?></h2>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="icon-shape"><i class="bi bi-chat-left-heart"></i></div>
                <div class="small fw-bold text-muted text-uppercase">Ulasan</div>
                <h2 class="fw-800 mb-0"><?= $count_ulasan ?></h2>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="table-glass shadow-sm">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-800 mb-0"><span class="status-dot"></span> Log Aktivitas Terakhir</h5>
                    <a href="admin_peminjaman.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">Riwayat Lengkap</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0">Peminjam</th>
                                <th class="border-0">Buku</th>
                                <th class="border-0">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($recent_logs)) : ?>
                            <tr>
                                <td class="fw-bold text-primary"><?= $row['NamaLengkap'] ?></td>
                                <td class="text-muted small"><?= $row['Judul'] ?></td>
                                <td>
                                    <?php if($row['StatusPeminjaman'] == 'dikembalikan'): ?>
                                        <span class="badge rounded-pill bg-info-subtle text-info px-3">DIKEMBALIKAN</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-primary px-3">DIPINJAM</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <h5 class="fw-800 mb-4 ps-2">Quick Action.</h5>
            
            <a href="regist_admin.php" class="control-btn shadow-sm">
                <div class="btn-icon"><i class="bi bi-person-plus"></i></div>
                <div>
                    <div class="fw-bold small">Registrasi Akun</div>
                    <div class="text-muted small" style="font-size: 0.7rem;">Tambah user/petugas baru</div>
                </div>
            </a>

            <a href="tambah_buku.php" class="control-btn shadow-sm">
                <div class="btn-icon"><i class="bi bi-journal-plus"></i></div>
                <div>
                    <div class="fw-bold small">Update Data Buku</div>
                    <div class="text-muted small" style="font-size: 0.7rem;">Input koleksi buku baru</div>
                </div>
            </a>

            <a href="admin_peminjaman.php" class="control-btn shadow-sm">
                <div class="btn-icon"><i class="bi bi-file-earmark-pdf"></i></div>
                <div>
                    <div class="fw-bold small">Export Data</div>
                    <div class="text-muted small" style="font-size: 0.7rem;">Generate laporan bulanan</div>
                </div>
            </a>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const options = { hour: '2-digit', minute: '2-digit', second: '2-digit' };
        document.getElementById('time-now').innerText = now.toLocaleTimeString('id-ID', options);
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>