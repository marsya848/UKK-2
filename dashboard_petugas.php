<?php
session_start();
include 'koneksi.php';

// Mengatur zona waktu ke Makassar (WITA)
date_default_timezone_set('Asia/Makassar');

if ($_SESSION['role'] != 'petugas' && $_SESSION['role'] != 'admin') {
    header("location:login.php?pesan=gagal");
}

// 1. Data Statistik (Card)
$totalBuku = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM buku"));
$totalPinjam = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE StatusPeminjaman='dipinjam'"));
$totalUser = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM users WHERE role='peminjam'"));
$totalUlasan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM ulasanbuku"));

// 2. Data Logika Grafik (7 Hari Terakhir)
$label_hari = [];
$data_dipinjam = [];
$data_kembali = [];
$data_terlambat = [];

for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $label_hari[] = date('D', strtotime($tgl)); 
    
    // Hitung per status di tanggal tersebut
    $q_pinjam = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE TanggalPeminjaman = '$tgl' AND StatusPeminjaman = 'dipinjam'");
    $q_kembali = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE TanggalPeminjaman = '$tgl' AND StatusPeminjaman = 'dikembalikan'");
    $q_lambat = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE TanggalPeminjaman = '$tgl' AND StatusPeminjaman = 'terlambat'");

    $data_dipinjam[] = mysqli_num_rows($q_pinjam);
    $data_kembali[] = mysqli_num_rows($q_kembali);
    $data_terlambat[] = mysqli_num_rows($q_lambat);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas | Digital Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --primary-blue: #0d6efd;
            --dark-blue: #0a192f;
            --warning-yellow: #ffc107;
            --success-green: #198754;
            --danger-red: #dc3545;
        }

        body { 
            background-color: #f1f5f9; 
            font-family: 'Inter', sans-serif;
            color: #334155;
        }

        .greeting-card {
            background: linear-gradient(135deg, var(--dark-blue) 0%, #1e293b 100%);
            color: white; border-radius: 20px; padding: 30px; margin-bottom: 30px; border: none;
        }

        .stat-card {
            border: none; border-radius: 16px; padding: 20px; transition: all 0.3s ease;
            background: white; border-left: 5px solid transparent;
        }
        
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .card-buku { border-left-color: var(--primary-blue); }
        .card-pinjam { border-left-color: var(--warning-yellow); }
        .card-user { border-left-color: #10b981; }
        .card-ulasan { border-left-color: #6366f1; }

        .custom-card {
            border: none; border-radius: 20px; background: white;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); height: 100%;
        }

        .icon-box {
            width: 45px; height: 45px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; font-size: 1.2rem; margin-bottom: 10px;
        }
    </style>
</head>
<body>

<?php include 'navbar_petugas.php'; ?>

<div class="container py-4">
    <div class="greeting-card d-flex justify-content-between align-items-center shadow-sm">
        <div>
            <h2 class="fw-bold mb-1">Halo, Petugas! 👋</h2>
            <p class="mb-0 opacity-75">Sistem memantau aktivitas secara real-time di zona WITA.</p>
        </div>
        <div class="text-end d-none d-md-block">
            <h5 class="mb-0 fw-bold"><?php echo date('H:i'); ?> WITA</h5>
            <small class="opacity-75"><?php echo date('d F Y'); ?></small>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card card-buku shadow-sm">
                <div class="icon-box bg-primary bg-opacity-10 text-primary"><i class="fa fa-book"></i></div>
                <small class="text-muted fw-bold">TOTAL BUKU</small>
                <h3 class="fw-bold mb-0"><?php echo $totalBuku; ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card card-pinjam shadow-sm">
                <div class="icon-box bg-warning bg-opacity-10 text-warning"><i class="fa fa-receipt"></i></div>
                <small class="text-muted fw-bold">AKTIF PINJAM</small>
                <h3 class="fw-bold mb-0"><?php echo $totalPinjam; ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card card-user shadow-sm">
                <div class="icon-box bg-success bg-opacity-10 text-success"><i class="fa fa-users"></i></div>
                <small class="text-muted fw-bold">TOTAL ANGGOTA</small>
                <h3 class="fw-bold mb-0"><?php echo $totalUser; ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card card-ulasan shadow-sm">
                <div class="icon-box bg-info bg-opacity-10 text-info"><i class="fa fa-star"></i></div>
                <small class="text-muted fw-bold">ULASAN</small>
                <h3 class="fw-bold mb-0"><?php echo $totalUlasan; ?></h3>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="custom-card shadow-sm overflow-hidden">
                <div class="p-4 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="mb-0 fw-bold"><i class="fa fa-history me-2 text-secondary"></i>4 Transaksi Terbaru</h5>
                    <a href="peminjaman.php" class="btn btn-sm btn-light border fw-bold text-primary">Lihat Semua</a>
                </div>
                <div class="table-responsive p-3">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr class="small text-muted text-uppercase">
                                <th>Peminjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Query dibatasi 5 data terbaru
                            $query_recent = mysqli_query($koneksi, "SELECT peminjaman.*, users.NamaLengkap, buku.Judul 
                                            FROM peminjaman 
                                            JOIN users ON peminjaman.UserID = users.UserID 
                                            JOIN buku ON peminjaman.BukuID = buku.BukuID 
                                            ORDER BY PeminjamanID DESC LIMIT 4");
                            
                            if(mysqli_num_rows($query_recent) > 0) {
                                while($data = mysqli_fetch_array($query_recent)):
                            ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?php echo $data['NamaLengkap']; ?></div>
                                    <small class="text-muted"><?php echo $data['Judul']; ?></small>
                                </td>
                                <td>
                                    <?php 
                                    if($data['StatusPeminjaman'] == 'dipinjam') echo '<span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Dipinjam</span>';
                                    elseif($data['StatusPeminjaman'] == 'terlambat') echo '<span class="badge bg-danger px-3 py-2 rounded-pill">Terlambat</span>';
                                    else echo '<span class="badge bg-success px-3 py-2 rounded-pill">Kembali</span>';
                                    ?>
                                </td>
                            </tr>
                            <?php 
                                endwhile; 
                            } else {
                                echo "<tr><td colspan='2' class='text-center text-muted py-4'>Tidak ada transaksi terbaru</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="custom-card shadow-sm p-4">
                <h5 class="fw-bold mb-4"><i class="fa fa-chart-bar me-2 text-primary"></i>Status Peminjaman Mingguan</h5>
                <div style="height: 300px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const ctxStatus = document.getElementById('statusChart').getContext('2d');
    new Chart(ctxStatus, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($label_hari); ?>,
            datasets: [
                {
                    label: 'Dipinjam',
                    data: <?php echo json_encode($data_dipinjam); ?>,
                    backgroundColor: '#ffc107',
                    borderRadius: 5
                },
                {
                    label: 'Dikembalikan',
                    data: <?php echo json_encode($data_kembali); ?>,
                    backgroundColor: '#198754',
                    borderRadius: 5
                },
                {
                    label: 'Terlambat',
                    data: <?php echo json_encode($data_terlambat); ?>,
                    backgroundColor: '#dc3545',
                    borderRadius: 5
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>