<?php
session_start();
include "koneksi.php";

// 1. PROTEKSI ADMIN/PETUGAS
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas')) {
    header("Location: index.php"); exit;
}

// 2. LOGIKA EXCEL
if (isset($_GET['action']) && $_GET['action'] == 'export') {
    // Ambil ulang filter untuk query excel
    $tgl_awal_export = $_GET['tgl_awal'] ?? ''; 
    $tgl_akhir_export = $_GET['tgl_akhir'] ?? '';
    $where_export = (!empty($tgl_awal_export) && !empty($tgl_akhir_export)) ? " WHERE p.TanggalPeminjaman BETWEEN '$tgl_awal_export' AND '$tgl_akhir_export' " : "";

    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_Peminjaman_Digital_Library.xls");
    echo '<center><h2>LAPORAN PEMINJAMAN BUKU</h2></center>';
    if(!empty($tgl_awal_export)) echo "<center><p>Periode: $tgl_awal_export s/d $tgl_akhir_export</p></center>";
    
    echo '<table border="1"><tr><th>No</th><th>Peminjam</th><th>Judul Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th></tr>';
    $no = 1;
    // Query ini sekarang menggunakan $where_export
    $sql = mysqli_query($koneksi, "SELECT p.*, b.Judul, u.NamaLengkap FROM peminjaman p JOIN buku b ON p.BukuID = b.BukuID JOIN users u ON p.UserID = u.UserID $where_export ORDER BY p.StatusPeminjaman ASC");
    
    while($d = mysqli_fetch_array($sql)) {
        echo "<tr><td>$no</td><td>{$d['NamaLengkap']}</td><td>{$d['Judul']}</td><td>{$d['TanggalPeminjaman']}</td><td>{$d['TanggalPengembalian']}</td><td>".strtoupper($d['StatusPeminjaman'])."</td></tr>";
        $no++;
    }
    echo '</table>';
    exit;
}



// 3. LOGIKA CRUD (Diletakkan SEBELUM Query Tampilan agar data langsung update)
// 3. LOGIKA CRUD (Disesuaikan agar Stok Sinkron Otomatis)

// A. TAMBAH PEMINJAMAN
if (isset($_POST['simpan_peminjaman'])) {
    $uid = $_POST['UserID']; 
    $bid = $_POST['BukuID'];
    $tp = $_POST['TanggalPeminjaman']; 
    $tk = $_POST['TanggalPengembalian'];
    
    $insert = mysqli_query($koneksi, "INSERT INTO peminjaman (UserID, BukuID, TanggalPeminjaman, TanggalPengembalian, StatusPeminjaman) VALUES ('$uid', '$bid', '$tp', '$tk', 'dipinjam')");
    
    if($insert) {
        // Kurangi stok buku karena baru saja dipinjam
        mysqli_query($koneksi, "UPDATE buku SET Stok = Stok - 1 WHERE BukuID = '$bid'");
    }
    
    header("Location: admin_peminjaman.php"); exit;
}

// B. UPDATE STATUS (DIPINJAM -> DIKEMBALIKAN)
if (isset($_POST['update_peminjaman'])) {
    $id = $_POST['PeminjamanID']; 
    $st = $_POST['StatusPeminjaman']; 
    $tk = $_POST['TanggalPengembalian'];

    // Ambil data lama untuk cek status sebelum diupdate
    $cek_lama = mysqli_query($koneksi, "SELECT StatusPeminjaman, BukuID FROM peminjaman WHERE PeminjamanID='$id'");
    $data_lama = mysqli_fetch_assoc($cek_lama);
    $status_sebelumnya = $data_lama['StatusPeminjaman'];
    $bid = $data_lama['BukuID'];

    $update = mysqli_query($koneksi, "UPDATE peminjaman SET StatusPeminjaman='$st', TanggalPengembalian='$tk' WHERE PeminjamanID='$id'");
    
    if($update){
    // 1. LOGIKA TAMBAH STOK (Buku Masuk)
    // Jika status lama adalah 'dipinjam' ATAU 'terlambat', lalu diubah jadi 'dikembalikan'
    if (($status_sebelumnya == 'dipinjam' || $status_sebelumnya == 'terlambat') && $st == 'dikembalikan') {
        mysqli_query($koneksi, "UPDATE buku SET Stok = Stok + 1 WHERE BukuID = '$bid'");
    } 
    
    // 2. LOGIKA KURANGI STOK (Buku Keluar Lagi)
    // Jika admin salah input, dari 'dikembalikan' diubah lagi ke 'dipinjam' ATAU 'terlambat'
    elseif ($status_sebelumnya == 'dikembalikan' && ($st == 'dipinjam' || $st == 'terlambat')) {
        mysqli_query($koneksi, "UPDATE buku SET Stok = Stok - 1 WHERE BukuID = '$bid'");
    }
    
    // 3. JIKA PERUBAHAN HANYA ANTARA 'DIPINJAM' DAN 'TERLAMBAT'
    // Tidak perlu update stok, karena bukunya masih ada di tangan peminjam.

    header("Location: admin_peminjaman.php"); exit;

    } else {
        echo "<script>alert('Gagal update data');</script>";
    }
}

// C. HAPUS DATA
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];

    // Ambil info buku & status sebelum dihapus
    $cek_hapus = mysqli_query($koneksi, "SELECT StatusPeminjaman, BukuID FROM peminjaman WHERE PeminjamanID='$id'");
    $data_hapus = mysqli_fetch_assoc($cek_hapus);
    
    if ($data_hapus) {
        $bid = $data_hapus['BukuID'];
        // Jika data yang dihapus masih berstatus 'dipinjam', kembalikan stoknya dulu
        if ($data_hapus['StatusPeminjaman'] == 'dipinjam') {
            mysqli_query($koneksi, "UPDATE buku SET Stok = Stok + 1 WHERE BukuID = '$bid'");
        }
        mysqli_query($koneksi, "DELETE FROM peminjaman WHERE PeminjamanID='$id'");
    }

    header("Location: admin_peminjaman.php"); exit;
}

// 4. LOGIKA FILTER & PAGINATION
$tgl_awal = $_GET['tgl_awal'] ?? ''; $tgl_akhir = $_GET['tgl_akhir'] ?? '';
$where = (!empty($tgl_awal) && !empty($tgl_akhir)) ? " WHERE p.TanggalPeminjaman BETWEEN '$tgl_awal' AND '$tgl_akhir' " : "";

$limit = 5; 
$page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$start = ($page > 1) ? ($page * $limit) - $limit : 0;

$total_data = mysqli_num_rows(mysqli_query($koneksi, "SELECT p.* FROM peminjaman p $where"));
$total_pages = ceil($total_data / $limit);

$query = mysqli_query($koneksi, "SELECT p.*, b.Judul, u.NamaLengkap FROM peminjaman p 
    JOIN buku b ON p.BukuID = b.BukuID JOIN users u ON p.UserID = u.UserID $where 
    ORDER BY p.PeminjamanID DESC LIMIT $start, $limit");

// STATISTIK
$total_pinjam = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE StatusPeminjaman='dipinjam'"));
$total_kembali = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE StatusPeminjaman='dikembalikan'"));
$total_terlambat = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE StatusPeminjaman='terlambat'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7fe; font-family: 'Inter', sans-serif; }
        .main-container { background: white; border-radius: 15px; padding: 25px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
        .btn-add { background: #0066ff; color: white; border-radius: 8px; font-weight: 600; padding: 10px 20px; border:none; }
        .btn-export { background: #eefdf3; color: #198754; border: 1px solid #d1e7dd; border-radius: 8px; font-weight: 600; padding: 10px 20px; text-decoration: none; display: inline-block; }
        .status-badge { border-radius: 6px; padding: 5px 12px; font-weight: 600; font-size: 11px; text-transform: uppercase; }
        .status-dipinjam { background: #e7f1ff; color: #0d6efd; }
        .status-dikembalikan { background: #d1e7dd; color: #198754; }
        .status-terlambat { background: #f8d7da; color: #dc3545; }
        .stat-card { background: white; border-radius: 12px; padding: 20px; border: 1px solid #edf2f9; }
        .table thead th { font-size: 13px; color: #8e94a3; font-weight: 600; text-transform: uppercase; }

        /* TOMBOL TAMBAH PEMINJAM - EFEK MENYALA BIRU */
        .btn-add { 
            background: #0066ff; 
            color: white; 
            border-radius: 8px; 
            font-weight: 600; 
            padding: 10px 20px; 
            border:none;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 4px 6px rgba(0, 102, 255, 0.2);
        }
        .btn-add:hover {
            background: #0052cc;
            color: white;
            /* Efek Neon Glow Biru */
            box-shadow: 0 0 20px rgba(0, 102, 255, 0.6);
            transform: translateY(-2px);
        }
        .btn-add:active {
            background: #0040a3;
            /* Makin Menyala saat Dipencet */
            box-shadow: 0 0 30px rgba(0, 102, 255, 0.9);
            transform: scale(0.95);
        }

        /* TOMBOL EXCEL - EFEK MENYALA HIJAU */
        .btn-export { 
            background: #eefdf3; 
            color: #198754; 
            border: 1px solid #d1e7dd; 
            border-radius: 8px; 
            font-weight: 600; 
            padding: 10px 20px; 
            text-decoration: none; 
            display: inline-block;
            transition: all 0.2s ease-in-out;
        }
        .btn-export:hover {
            background: #198754;
            color: white;
            /* Efek Neon Glow Hijau */
            box-shadow: 0 0 20px rgba(25, 135, 84, 0.5);
            transform: translateY(-2px);
            border-color: #198754;
        }
        .btn-export:active {
            background: #146c43;
            /* Makin Menyala saat Dipencet */
            box-shadow: 0 0 30px rgba(25, 135, 84, 0.8);
            transform: scale(0.95);
        }
    </style>
</head>
<body>

<?php include('navbar_admin.php'); ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex gap-2">
            <button class="btn btn-add" data-bs-toggle="collapse" data-bs-target="#collapseForm"><i class="bi bi-plus-lg"></i> Tambah Peminjaman</button>
           <a href="?action=export&tgl_awal=<?= $tgl_awal ?>&tgl_akhir=<?= $tgl_akhir ?>" class="btn btn-export">
               <i class="bi bi-file-earmark-excel"></i> Export Excel
           </a>
        </div>
        <form method="GET" class="d-flex gap-2 bg-white p-2 rounded-3 border shadow-sm align-items-center">
            <span class="small fw-bold text-muted ps-2">Filter:</span>
            <input type="date" name="tgl_awal" class="form-control form-control-sm border-0 bg-light" value="<?= $tgl_awal ?>">
            <input type="date" name="tgl_akhir" class="form-control form-control-sm border-0 bg-light" value="<?= $tgl_akhir ?>">
            <button type="submit" class="btn btn-primary btn-sm px-3">Filter</button>
            <?php if($tgl_awal): ?> <a href="admin_peminjaman.php" class="btn btn-light btn-sm">Reset</a> <?php endif; ?>
        </form>
    </div>

    <div class="collapse mb-4" id="collapseForm">
        <div class="main-container border-start border-primary border-4">
            <h5 class="fw-bold mb-3">Registrasi Pinjaman</h5>
            <form action="admin_peminjaman.php" method="POST" class="row g-3">
                <div class="col-md-3">
                    <label class="small fw-bold text-muted">Peminjam</label>
                    <select name="UserID" class="form-select bg-light border-0" required>
                        <option value="">Pilih Anggota</option>
                        <?php $u_sql = mysqli_query($koneksi, "SELECT * FROM users WHERE role='peminjam'");
                        while($u = mysqli_fetch_assoc($u_sql)) echo "<option value='{$u['UserID']}'>{$u['NamaLengkap']}</option>"; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="small fw-bold text-muted">Buku</label>
                    <select name="BukuID" class="form-select bg-light border-0" required>
                        <option value="">Pilih Buku</option>
                        <?php $b_sql = mysqli_query($koneksi, "SELECT * FROM buku");
                        while($b = mysqli_fetch_assoc($b_sql)) echo "<option value='{$b['BukuID']}'>{$b['Judul']}</option>"; ?>
                    </select>
                </div>
                <div class="col-md-3"><label class="small fw-bold text-muted">Tgl Pinjam</label><input type="date" name="TanggalPeminjaman" class="form-control bg-light border-0" value="<?= date('Y-m-d') ?>"></div>
                <div class="col-md-3"><label class="small fw-bold text-muted">Batas Kembali</label><input type="date" name="TanggalPengembalian" class="form-control bg-light border-0" value="<?= date('Y-m-d', strtotime('+7 days')) ?>"></div>
                <div class="col-12 text-end"><button type="submit" name="simpan_peminjaman" class="btn btn-primary px-4">Simpan Data</button></div>
            </form>
        </div>
    </div>

    <div class="main-container mb-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr><th>No</th><th>Peminjam</th><th>Judul Buku</th><th>Pinjam</th><th>Kembali</th><th>Status</th><th class="text-center">Aksi</th></tr>
                </thead>
                <tbody>
                    <?php $no=$start+1; while($row = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td class="fw-bold text-dark"><?= $row['NamaLengkap']; ?></td>
                        <td class="text-muted small"><?= $row['Judul']; ?></td>
                        <td><small><?= $row['TanggalPeminjaman']; ?></small></td>
                        <td><small><?= $row['TanggalPengembalian']; ?></small></td>
                        <td><span class="status-badge status-<?= $row['StatusPeminjaman']; ?>"><?= $row['StatusPeminjaman']; ?></span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['PeminjamanID'] ?>">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <a href="?hapus=<?= $row['PeminjamanID']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus data ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>

                    <div class="modal fade" id="editModal<?= $row['PeminjamanID'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                                <form action="admin_peminjaman.php" method="POST">
                                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                                        <h5 class="fw-bold">Update Peminjaman</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <input type="hidden" name="PeminjamanID" value="<?= $row['PeminjamanID'] ?>">
                                        
                                        <div class="mb-3">
                                            <label class="small fw-bold text-muted mb-2">Status Saat Ini</label>
                                            <select name="StatusPeminjaman" class="form-select bg-light border-0 p-3" style="border-radius: 12px;">
                                                <option value="dipinjam" <?= $row['StatusPeminjaman'] == 'dipinjam' ? 'selected' : '' ?>>DIPINJAM</option>
                                                <option value="dikembalikan" <?= $row['StatusPeminjaman'] == 'dikembalikan' ? 'selected' : '' ?>>DIKEMBALIKAN</option>
                                                <option value="terlambat" <?= $row['StatusPeminjaman'] == 'terlambat' ? 'selected' : '' ?>>TERLAMBAT</option>
                                            </select>
                                        </div>
                                        
                                        <div class="mb-4">
                                            <label class="small fw-bold text-muted mb-2">Tanggal Pengembalian</label>
                                            <input type="date" name="TanggalPengembalian" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" value="<?= $row['TanggalPengembalian'] ?>">
                                        </div>
                                        
                                        <button type="submit" name="update_peminjaman" class="btn btn-primary w-100 p-3 fw-bold shadow-sm" style="border-radius: 12px;">
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_pages > 1): ?>
        <nav class="mt-4"><ul class="pagination justify-content-center pagination-sm">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>"><a class="page-link border-0" href="?halaman=<?= $page - 1 ?><?= $tgl_awal ? '&tgl_awal='.$tgl_awal.'&tgl_akhir='.$tgl_akhir : '' ?>">Prev</a></li>
            <?php for($i=1; $i<=$total_pages; $i++): ?>
                <li class="page-item <?= ($page == $i) ? 'active' : '' ?>"><a class="page-link border-0 mx-1 rounded-2" href="?halaman=<?= $i ?><?= $tgl_awal ? '&tgl_awal='.$tgl_awal.'&tgl_akhir='.$tgl_akhir : '' ?>"><?= $i ?></a></li>
            <?php endfor; ?>
            <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>"><a class="page-link border-0" href="?halaman=<?= $page + 1 ?><?= $tgl_awal ? '&tgl_awal='.$tgl_awal.'&tgl_akhir='.$tgl_akhir : '' ?>">Next</a></li>
        </ul></nav>
        <?php endif; ?>
    </div>

<div class="row g-3">
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center justify-content-between px-4 py-3" 
                 style="border-radius: 15px; border-bottom: 6px solid #0d6efd; background: #fff; box-shadow: 0 12px 30px rgba(13, 110, 253, 0.2); border-left: 1px solid rgba(13, 110, 253, 0.1); border-right: 1px solid rgba(13, 110, 253, 0.1); border-top: 1px solid rgba(13, 110, 253, 0.1);">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                        <i class="bi bi-newspaper text-primary fs-4"></i>
                    </div>
                    <span class="text-secondary fw-bold">Total Dipinjam</span>
                </div>
                <h2 class="fw-bold m-0 text-primary"><?= $total_pinjam ?></h2>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center justify-content-between px-4 py-3" 
                 style="border-radius: 15px; border-bottom: 6px solid #198754; background: #fff; box-shadow: 0 12px 30px rgba(25, 135, 84, 0.2); border-left: 1px solid rgba(25, 135, 84, 0.1); border-right: 1px solid rgba(25, 135, 84, 0.1); border-top: 1px solid rgba(25, 135, 84, 0.1);">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 p-2 rounded-3 me-3">
                        <i class="bi bi-check-lg text-success fs-4"></i>
                    </div>
                    <span class="text-secondary fw-bold">Total Dikembalikan</span>
                </div>
                <h2 class="fw-bold m-0 text-success"><?= $total_kembali ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card d-flex align-items-center justify-content-between px-4 py-3" 
                 style="border-radius: 15px; border-bottom: 6px solid #fd7e14; background: #fff; box-shadow: 0 12px 30px rgba(253, 126, 20, 0.2); border-left: 1px solid rgba(253, 126, 20, 0.1); border-right: 1px solid rgba(253, 126, 20, 0.1); border-top: 1px solid rgba(253, 126, 20, 0.1);">
                <div class="d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 p-2 rounded-3 me-3">
                        <i class="bi bi-exclamation-circle text-warning fs-4"></i>
                    </div>
                    <span class="text-secondary fw-bold">Total Terlambat</span>
                </div>
                <h2 class="fw-bold m-0" style="color: #fd7e14;"><?= $total_terlambat ?></h2>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>