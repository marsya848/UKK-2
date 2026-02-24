<?php
session_start();
include "koneksi.php";

// Pastikan user sudah login
if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit;
}

$userID = $_SESSION['UserID'];

// 1. Ambil data user
$queryUser = mysqli_query($koneksi, "SELECT Username, NamaLengkap, Email, Alamat FROM users WHERE UserID = '$userID'");
$user = mysqli_fetch_assoc($queryUser);

// 2. Ambil riwayat peminjaman
$queryRiwayat = mysqli_query($koneksi, "SELECT p.*, b.Judul, b.Cover 
    FROM peminjaman p 
    JOIN buku b ON p.BukuID = b.BukuID 
    WHERE p.UserID = '$userID' 
    ORDER BY p.TanggalPeminjaman DESC");

// 3. Logika inisial
$inisial = strtoupper(substr($user['NamaLengkap'], 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Saya - <?= htmlspecialchars($user['NamaLengkap']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --dark: #1e293b;
            --blue: #2563eb;
            --yellow: #f1c40f;
            --border-thickness: 3px;
        }
        body { 
            background-color: #f1f5f9;
            background-image: radial-gradient(#000 0.5px, transparent 0.5px);
            background-size: 24px 24px;
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }

        /* Neo-Brutalism Card Style */
        .neo-card {
            background: #fff;
            border: var(--border-thickness) solid var(--dark);
            box-shadow: 8px 8px 0px var(--dark);
            border-radius: 20px;
            margin-bottom: 25px;
            overflow: hidden;
        }

        .profile-header-neo {
            background: var(--blue);
            padding: 30px;
            color: white;
            border-bottom: var(--border-thickness) solid var(--dark);
            text-align: center;
        }

        .avatar-neo {
            width: 100px; height: 100px;
            background: var(--yellow);
            border: var(--border-thickness) solid var(--dark);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 3rem; font-weight: 800; color: var(--dark);
            margin: 0 auto 15px;
            transform: rotate(-3deg);
            box-shadow: 4px 4px 0px var(--dark);
        }

        .info-label { 
            color: #64748b; 
            font-size: 0.75rem; 
            font-weight: 800; 
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .info-value { 
            color: var(--dark); 
            font-weight: 700; 
            margin-bottom: 15px;
            font-size: 1.1rem;
        }

        /* Table Style */
        .table-neo {
            border-collapse: separate;
            border-spacing: 0 10px;
        }
        .table-neo thead th {
            border: none;
            color: #64748b;
            text-transform: uppercase;
            font-size: 0.75rem;
            padding: 10px 15px;
        }
        .table-neo tbody tr {
            background: white;
            border: 2px solid var(--dark);
            box-shadow: 4px 4px 0px var(--dark);
            transition: 0.2s;
        }
        .table-neo tbody td {
            border-top: 2px solid var(--dark) !important;
            border-bottom: 2px solid var(--dark) !important;
            padding: 15px;
        }
        .table-neo tbody td:first-child { border-left: 2px solid var(--dark) !important; border-radius: 12px 0 0 12px; }
        .table-neo tbody td:last-child { border-right: 2px solid var(--dark) !important; border-radius: 0 12px 12px 0; }

        .status-badge {
            border: 2px solid var(--dark);
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 800;
            display: inline-block;
        }

        .btn-neo {
            border: var(--border-thickness) solid var(--dark);
            box-shadow: 4px 4px 0px var(--dark);
            border-radius: 12px;
            font-weight: 800;
            transition: 0.2s;
            text-decoration: none;
        }
        .btn-neo:hover { transform: translate(-2px, -2px); box-shadow: 6px 6px 0px var(--dark); color: inherit; }
    </style>
</head>
<body>

<?php include('navbar_peminjam.php'); ?>

<div class="container py-5">
    <div class="row g-4">
        
        <div class="col-lg-4">
            <div class="neo-card">
                <div class="profile-header-neo">
                    <div class="avatar-neo"><?= $inisial; ?></div>
                    <h4 class="fw-800 mb-0"><?= strtoupper($user['NamaLengkap']); ?></h4>
                    <small class="fw-bold" style="opacity: 0.8;">@<?= htmlspecialchars($user['Username']); ?></small>
                </div>
                <div class="p-4">
                    <div class="info-label">Email Address</div>
                    <div class="info-value"><?= htmlspecialchars($user['Email']); ?></div>
                    
                    <div class="info-label">Alamat</div>
                    <div class="info-value"><?= !empty($user['Alamat']) ? htmlspecialchars($user['Alamat']) : '-'; ?></div>
                    
                    <hr border="2">
                    <div class="d-grid mt-4">
                        <a href="logout.php" class="btn btn-neo btn-danger py-2 text-white">KELUAR AKUN</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="neo-card p-4">
                <h5 class="fw-800 mb-4"><i class="bi bi-clock-history me-2 text-primary"></i>RIWAYAT PEMINJAMAN</h5>
                
                <?php if (mysqli_num_rows($queryRiwayat) > 0) : ?>
                <div class="table-responsive">
                    <table class="table table-neo align-middle">
                        <thead>
                            <tr>
                                <th>Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($queryRiwayat)) : ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div style="border: 2px solid var(--dark); border-radius: 8px; overflow: hidden; margin-right: 15px;">
                                            <img src="uploads/<?= $row['Cover']; ?>" width="45" height="60" style="object-fit: cover;" onerror="this.src='https://via.placeholder.com/45x60?text=Buku'">
                                        </div>
                                        <span class="fw-800" style="font-size: 0.9rem;"><?= htmlspecialchars($row['Judul']); ?></span>
                                    </div>
                                </td>
                                <td class="fw-bold text-muted" style="font-size: 0.85rem;"><?= $row['TanggalPeminjaman']; ?></td>
                                <td>
                                    <?php if ($row['StatusPeminjaman'] == 'dipinjam') : ?>
                                        <span class="status-badge bg-primary text-white">DIPINJAM</span>
                                    <?php elseif ($row['StatusPeminjaman'] == 'terlambat') : ?>
                                        <span class="status-badge bg-danger text-white">TERLAMBAT</span>
                                    <?php else : ?>
                                        <span class="status-badge bg-warning text-dark">SELESAI</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="detail_pinjaman.php?id=<?= $row['PeminjamanID']; ?>" class="btn btn-neo btn-light btn-sm px-3">DETAIL</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else : ?>
                    <div class="text-center py-5">
                        <i class="bi bi-emoji-frown display-4 text-muted"></i>
                        <p class="text-muted fw-bold mt-3">Kamu belum pernah meminjam buku apapun.</p>
                        <a href="daftar_buku.php" class="btn btn-neo btn-primary text-white mt-2">CARI BUKU SEKARANG</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>