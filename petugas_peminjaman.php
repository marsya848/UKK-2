<?php
session_start();
include "koneksi.php";

// 1. PROTEKSI
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas')) {
    header("Location: login.php"); exit;
}

// 2. LOGIKA EXCEL (REVISI: LEBIH RAPI)
if (isset($_GET['action']) && $_GET['action'] == 'export') {
    $tgl_awal_export = $_GET['tgl_awal'] ?? ''; 
    $tgl_akhir_export = $_GET['tgl_akhir'] ?? '';
    $where_export = (!empty($tgl_awal_export) && !empty($tgl_akhir_export)) ? " WHERE p.TanggalPeminjaman BETWEEN '$tgl_awal_export' AND '$tgl_akhir_export' " : "";
    
    ob_end_clean(); 
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan_Peminjaman_Perpus.xls");
    
    echo '
    <table border="1">
        <tr>
            <th colspan="6" style="background-color: #4e73df; color: white; font-size: 16pt; height: 30px;">LAPORAN PEMINJAMAN BUKU</th>
        </tr>
        <tr style="background-color: #f2f2f2; font-weight: bold; text-align: center;">
            <th width="50">No</th>
            <th width="200">Nama Peminjam</th>
            <th width="250">Judul Buku</th>
            <th width="120">Tgl Pinjam</th>
            <th width="120">Tgl Kembali</th>
            <th width="100">Status</th>
        </tr>';
    
    $sql_ex = mysqli_query($koneksi, "SELECT p.*, b.Judul, u.NamaLengkap FROM peminjaman p JOIN buku b ON p.BukuID = b.BukuID JOIN users u ON p.UserID = u.UserID $where_export ORDER BY p.PeminjamanID DESC");
    $no_ex = 1;
    while($d = mysqli_fetch_array($sql_ex)) {
        $status_color = ($d['StatusPeminjaman'] == 'dikembalikan') ? 'color: green;' : 'color: red;';
        echo "<tr>
            <td style='text-align: center;'>$no_ex</td>
            <td>{$d['NamaLengkap']}</td>
            <td>{$d['Judul']}</td>
            <td style='text-align: center;'>{$d['TanggalPeminjaman']}</td>
            <td style='text-align: center;'>{$d['TanggalPengembalian']}</td>
            <td style='text-align: center; font-weight: bold; $status_color'>".strtoupper($d['StatusPeminjaman'])."</td>
        </tr>";
        $no_ex++;
    }
    echo '</table>'; exit;
}

// 3. LOGIKA CRUD
if (isset($_POST['simpan_peminjaman'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['NamaLengkap']);
    $user = mysqli_real_escape_string($koneksi, $_POST['Username']);
    $mail = mysqli_real_escape_string($koneksi, $_POST['Email']);
    $addr = mysqli_real_escape_string($koneksi, $_POST['Alamat']);
    $bid  = $_POST['BukuID'];
    $tp   = $_POST['TanggalPeminjaman']; 
    $tk   = $_POST['TanggalPengembalian'];
    $q_u = mysqli_query($koneksi, "SELECT UserID FROM users WHERE Username = '$user'");
    if (mysqli_num_rows($q_u) > 0) { $du = mysqli_fetch_assoc($q_u); $uid = $du['UserID']; }
    else { 
        $pass = password_hash("12345", PASSWORD_DEFAULT);
        mysqli_query($koneksi, "INSERT INTO users (Username, Password, Email, NamaLengkap, Alamat, role) VALUES ('$user', '$pass', '$mail', '$nama', '$addr', 'peminjam')");
        $uid = mysqli_insert_id($koneksi);
    }
    if ($uid && mysqli_query($koneksi, "INSERT INTO peminjaman (UserID, BukuID, TanggalPeminjaman, TanggalPengembalian, StatusPeminjaman) VALUES ('$uid', '$bid', '$tp', '$tk', 'dipinjam')")) {
        mysqli_query($koneksi, "UPDATE buku SET Stok = Stok - 1 WHERE BukuID = '$bid'");
        header("Location: petugas_peminjaman.php"); exit;
    }
}

if (isset($_POST['update_peminjaman'])) {
    $id = $_POST['PeminjamanID']; $st = $_POST['StatusPeminjaman']; $tk = $_POST['TanggalPengembalian'];
    $old = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT StatusPeminjaman, BukuID FROM peminjaman WHERE PeminjamanID='$id'"));
    if (mysqli_query($koneksi, "UPDATE peminjaman SET StatusPeminjaman='$st', TanggalPengembalian='$tk' WHERE PeminjamanID='$id'")) {
        if ($old['StatusPeminjaman'] != 'dikembalikan' && $st == 'dikembalikan') { mysqli_query($koneksi, "UPDATE buku SET Stok = Stok + 1 WHERE BukuID = '{$old['BukuID']}'"); }
        header("Location: petugas_peminjaman.php"); exit;
    }
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT StatusPeminjaman, BukuID FROM peminjaman WHERE PeminjamanID='$id'"));
    if ($data['StatusPeminjaman'] != 'dikembalikan') { mysqli_query($koneksi, "UPDATE buku SET Stok = Stok + 1 WHERE BukuID = '{$data['BukuID']}'"); }
    mysqli_query($koneksi, "DELETE FROM peminjaman WHERE PeminjamanID='$id'");
    header("Location: petugas_peminjaman.php"); exit;
}

// 4. DATA TAMPILAN
$limit = 5; 
$page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1; 
$start = ($page > 1) ? ($page * $limit) - $limit : 0;
$tgl_awal = $_GET['tgl_awal'] ?? ''; 
$tgl_akhir = $_GET['tgl_akhir'] ?? '';
$where = (!empty($tgl_awal) && !empty($tgl_akhir)) ? " WHERE p.TanggalPeminjaman BETWEEN '$tgl_awal' AND '$tgl_akhir' " : "";

$total_data = mysqli_num_rows(mysqli_query($koneksi, "SELECT p.* FROM peminjaman p $where"));
$total_pages = ceil($total_data / $limit);

$query = mysqli_query($koneksi, "SELECT p.*, b.Judul, u.NamaLengkap FROM peminjaman p JOIN buku b ON p.BukuID = b.BukuID JOIN users u ON p.UserID = u.UserID $where ORDER BY p.PeminjamanID DESC LIMIT $start, $limit");

$total_p = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE StatusPeminjaman='dipinjam'"));
$total_k = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE StatusPeminjaman='dikembalikan'"));
$total_t = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE StatusPeminjaman='terlambat'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peminjaman - Perpus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fc; font-family: 'Segoe UI', sans-serif; }
        
        .card-stat { 
            background: white; border-radius: 12px; padding: 20px; 
            display: flex; align-items: center; justify-content: space-between; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.05); height: 100px; 
            border-bottom: 4px solid #ddd; transition: all 0.3s ease;
        }
        .card-stat:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 10px 20px rgba(78, 115, 223, 0.15);
            border-bottom: 4px solid #4e73df;
        }
        .stat-info .label { color: #858796; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }
        .stat-info .value { font-size: 1.6rem; font-weight: 800; color: #2d3436; }
        .stat-icon { width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        
        .blue { border-color: #4e73df; color: #4e73df; } .bg-blue { background: #eaecf4; }
        .green { border-color: #1cc88a; color: #1cc88a; } .bg-green { background: #e5f9f2; }
        .orange { border-color: #f6c23e; color: #f6c23e; } .bg-orange { background: #fdf7e6; }

        .main-card { background: white; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); padding: 25px; }
        .table thead th { background: #f8f9fc; color: #4e73df; font-size: 0.75rem; text-transform: uppercase; border: none; padding: 12px; }
        
        .badge-status { border-radius: 5px; padding: 4px 10px; font-weight: 700; font-size: 0.65rem; }
        .bg-pinjam { background: #eef2ff; color: #4e73df; }
        .bg-kembali { background: #e6fcf5; color: #1cc88a; }
        .bg-telat { background: #fff4e6; color: #f6c23e; }

        .btn-add { background: #4e73df; color: white; border-radius: 8px; font-weight: 600; padding: 10px 20px; border: none; transition: 0.3s; }
        .btn-add:hover { background: #2e59d9; transform: scale(1.02); }

        .btn-excel { background: #f8f9fc; color: #198754; border: 1px solid #198754; border-radius: 8px; font-weight: 600; padding: 10px 20px; text-decoration: none; transition: 0.3s; }
        .btn-excel:hover { background: #198754; color: white; }

        .btn-reset { background: #f8f9fc; color: #6e707e; border: 1px solid #d1d3e2; border-radius: 8px; font-weight: 600; padding: 5px 15px; text-decoration: none; transition: 0.3s; }
        .btn-reset:hover { background: #eaecf4; color: #2d3436; }

        .btn-filter:hover { background: #2e59d9 !important; }

        .btn-action { width: 35px; height: 35px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; transition: 0.3s; border: none; }
        .btn-edit { background: #eef2ff; color: #4e73df; }
        .btn-edit:hover { background: #4e73df; color: white; }
        .btn-delete { background: #fff1f0; color: #e74a3b; }
        .btn-delete:hover { background: #e74a3b; color: white; }
    </style>
</head>
<body>

<?php include('navbar_petugas.php'); ?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex gap-2">
            <button class="btn-add shadow-sm" data-bs-toggle="collapse" data-bs-target="#formTambah">
                <i class="bi bi-plus-lg me-1"></i> Tambah Peminjaman
            </button>
            <a href="?action=export&tgl_awal=<?=$tgl_awal?>&tgl_akhir=<?=$tgl_akhir?>" class="btn-excel shadow-sm">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>
        </div>
        
        <form class="d-flex gap-2 align-items-center bg-white p-2 rounded-3 border shadow-sm px-3">
            <span class="small fw-bold text-muted">Filter:</span>
            <input type="date" name="tgl_awal" class="form-control form-control-sm" value="<?=$tgl_awal?>">
            <input type="date" name="tgl_akhir" class="form-control form-control-sm" value="<?=$tgl_akhir?>">
            <button type="submit" class="btn btn-primary btn-sm rounded-2 btn-filter px-3">Filter</button>
            <?php if(!empty($tgl_awal)): ?>
                <a href="petugas_peminjaman.php" class="btn-reset btn-sm">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="collapse mb-4" id="formTambah">
        <div class="main-card border-top border-primary border-4">
            <form action="" method="POST" class="row g-3">
                <div class="col-md-3"><label class="small fw-bold">Nama</label><input type="text" name="NamaLengkap" class="form-control" required></div>
                <div class="col-md-3"><label class="small fw-bold">Username</label><input type="text" name="Username" class="form-control" required></div>
                <div class="col-md-3"><label class="small fw-bold">Email</label><input type="email" name="Email" class="form-control" required></div>
                <div class="col-md-3"><label class="small fw-bold">Alamat</label><input type="text" name="Alamat" class="form-control" required></div>
                <div class="col-md-6"><label class="small fw-bold">Buku</label>
                    <select name="BukuID" class="form-select">
                        <?php $bks=mysqli_query($koneksi,"SELECT*FROM buku WHERE Stok>0"); while($b=mysqli_fetch_assoc($bks)) echo "<option value='{$b['BukuID']}'>{$b['Judul']}</option>"; ?>
                    </select>
                </div>
                <div class="col-md-3"><label class="small fw-bold">Pinjam</label><input type="date" name="TanggalPeminjaman" class="form-control" value="<?=date('Y-m-d')?>"></div>
                <div class="col-md-3"><label class="small fw-bold">Batas</label><input type="date" name="TanggalPengembalian" class="form-control" value="<?=date('Y-m-d',strtotime('+7 days'))?>"></div>
                <div class="col-12 text-end"><button type="submit" name="simpan_peminjaman" class="btn btn-primary px-4 btn-filter">Simpan Data</button></div>
            </form>
        </div>
    </div>

    <div class="main-card mb-5">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>NO</th><th>PEMINJAM</th><th>BUKU</th><th>PINJAM</th><th>KEMBALI</th><th>STATUS</th><th class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $n=$start+1; while($row=mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td class="small text-muted"><?=$n++?></td>
                        <td class="fw-bold"><?=$row['NamaLengkap']?></td>
                        <td class="small"><?=$row['Judul']?></td>
                        <td class="small"><?=$row['TanggalPeminjaman']?></td>
                        <td class="small"><?=$row['TanggalPengembalian']?></td>
                        <td>
                            <?php 
                                $st = $row['StatusPeminjaman'];
                                $cls = ($st == 'dipinjam') ? 'bg-pinjam' : (($st == 'dikembalikan') ? 'bg-kembali' : 'bg-telat');
                            ?>
                            <span class="badge-status <?=$cls?>"><?=strtoupper($st)?></span>
                        </td>
                        <td class="text-center">
                            <a href="#" class="btn-action btn-edit me-1" data-bs-toggle="modal" data-bs-target="#editModal<?=$row['PeminjamanID']?>" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="?hapus=<?=$row['PeminjamanID']?>" class="btn-action btn-delete" onclick="return confirm('Hapus data ini?')" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    
                    <div class="modal fade" id="editModal<?=$row['PeminjamanID']?>" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:15px;">
                            <form action="" method="POST">
                                <div class="modal-header border-0 pt-4 px-4"><h5 class="fw-bold text-primary">Update Status</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body p-4">
                                    <input type="hidden" name="PeminjamanID" value="<?=$row['PeminjamanID']?>">
                                    <div class="mb-3"><label class="small fw-bold mb-1">Status Peminjaman</label>
                                        <select name="StatusPeminjaman" class="form-select">
                                            <option value="dipinjam" <?=$row['StatusPeminjaman']=='dipinjam'?'selected':''?>>DIPINJAM</option>
                                            <option value="dikembalikan" <?=$row['StatusPeminjaman']=='dikembalikan'?'selected':''?>>DIKEMBALIKAN</option>
                                            <option value="terlambat" <?=$row['StatusPeminjaman']=='terlambat'?'selected':''?>>TERLAMBAT</option>
                                        </select>
                                    </div>
                                    <div class="mb-4"><label class="small fw-bold mb-1">Tgl Pengembalian</label><input type="date" name="TanggalPengembalian" class="form-control" value="<?=$row['TanggalPengembalian']?>"></div>
                                    <button type="submit" name="update_peminjaman" class="btn btn-primary w-100 fw-bold py-2 btn-filter">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div></div>
                    </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <nav class="mt-3">
            <ul class="pagination justify-content-center">
                <li class="page-item <?=($page<=1)?'disabled':''?>"><a class="page-link" href="?halaman=<?=$page-1?>&tgl_awal=<?=$tgl_awal?>&tgl_akhir=<?=$tgl_akhir?>">Prev</a></li>
                <?php for($i=1;$i<=$total_pages;$i++): ?><li class="page-item <?=($i==$page)?'active':''?>"><a class="page-link" href="?halaman=<?=$i?>&tgl_awal=<?=$tgl_awal?>&tgl_akhir=<?=$tgl_akhir?>"><?=$i?></a></li><?php endfor; ?>
                <li class="page-item <?=($page>=$total_pages)?'disabled':''?>"><a class="page-link" href="?halaman=<?=$page+1?>&tgl_awal=<?=$tgl_awal?>&tgl_akhir=<?=$tgl_akhir?>">Next</a></li>
            </ul>
        </nav>
    </div>

    <div class="row g-4">
        <div class="col-md-4"><div class="card-stat blue"><div class="stat-info"><div class="label">Dipinjam</div><div class="value"><?=$total_p?></div></div><div class="stat-icon bg-blue"><i class="bi bi-journal-bookmark"></i></div></div></div>
        <div class="col-md-4"><div class="card-stat green"><div class="stat-info"><div class="label">Kembali</div><div class="value"><?=$total_k?></div></div><div class="stat-icon bg-green"><i class="bi bi-check2-all"></i></div></div></div>
        <div class="col-md-4"><div class="card-stat orange"><div class="stat-info"><div class="label">Terlambat</div><div class="value"><?=$total_t?></div></div><div class="stat-icon bg-orange"><i class="bi bi-clock-history"></i></div></div></div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>