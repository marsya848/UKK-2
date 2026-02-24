<?php
include "koneksi.php";
session_start();

// 1. Proteksi Admin/Petugas
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas')) {
    header("Location: index.php"); exit;
}

$edit = null;
$show_form = false; 

// 2. LOGIKA DELETE
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $cek = mysqli_query($koneksi, "SELECT Cover FROM buku WHERE BukuID='$id'");
    $data = mysqli_fetch_assoc($cek);
    if ($data['Cover'] && file_exists("uploads/" . $data['Cover'])) {
        unlink("uploads/" . $data['Cover']);
    }
    mysqli_query($koneksi, "DELETE FROM buku WHERE BukuID='$id'");
    header("Location: tambah_buku.php"); exit;
}

// 3. LOGIKA EDIT
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $query_edit = mysqli_query($koneksi, "SELECT b.*, kr.KategoriID FROM buku b LEFT JOIN kategoribuku_relasi kr ON b.BukuID = kr.BukuID WHERE b.BukuID='$id'");
    $edit = mysqli_fetch_assoc($query_edit);
    $show_form = true; 
}

// 4. LOGIKA SIMPAN & UPDATE
if (isset($_POST['simpan']) || isset($_POST['update'])) {
    $judul      = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penulis    = mysqli_real_escape_string($koneksi, $_POST['penulis']);
    $penerbit   = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
    $tahun      = $_POST['tahun'];
    $stok       = $_POST['stok']; // Tambahan Stok
    $deskripsi  = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $kategori   = $_POST['kategori'];
    
    $filename = $_POST['cover_lama'] ?? '';
    if ($_FILES['cover']['name']) {
        $ext = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION);
        $filename = time() . "." . $ext;
        move_uploaded_file($_FILES['cover']['tmp_name'], "uploads/" . $filename);
        if (isset($_POST['update']) && $_POST['cover_lama'] && file_exists("uploads/".$_POST['cover_lama'])) {
            unlink("uploads/".$_POST['cover_lama']);
        }
    }

    if (isset($_POST['simpan'])) {
        // Tambahkan 'Stok' ke query INSERT
        mysqli_query($koneksi, "INSERT INTO buku (Judul, Penulis, Penerbit, TahunTerbit, Stok, Deskripsi, Cover) VALUES ('$judul', '$penulis', '$penerbit', '$tahun', '$stok', '$deskripsi', '$filename')");
        $last_id = mysqli_insert_id($koneksi);
        mysqli_query($koneksi, "INSERT INTO kategoribuku_relasi (BukuID, KategoriID) VALUES ('$last_id', '$kategori')");
    } else {
        $id = $_POST['BukuID'];
        // Tambahkan 'Stok' ke query UPDATE
        mysqli_query($koneksi, "UPDATE buku SET Judul='$judul', Penulis='$penulis', Penerbit='$penerbit', TahunTerbit='$tahun', Stok='$stok', Deskripsi='$deskripsi', Cover='$filename' WHERE BukuID='$id'");
        mysqli_query($koneksi, "UPDATE kategoribuku_relasi SET KategoriID='$kategori' WHERE BukuID='$id'");
    }
    header("Location: tambah_buku.php"); exit;
}

$buku = mysqli_query($koneksi, "SELECT b.*, k.NamaKategori FROM buku b LEFT JOIN kategoribuku_relasi kr ON b.BukuID = kr.BukuID LEFT JOIN kategoribuku k ON kr.KategoriID = k.KategoriID ORDER BY b.BukuID DESC");
$kategori_list = mysqli_query($koneksi, "SELECT * FROM kategoribuku");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Buku | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #004aad;
            --dark-blue: #002d6b;
            --soft-blue: #eef4ff;
            --white: #ffffff;
            --bg-gray: #f4f7fa;
        }

        body { 
            background-color: var(--bg-gray); 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #1e293b; 
        }

        .card-custom { 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            background: var(--white); 
            overflow: hidden;
        }

        .header-blue { 
            background: linear-gradient(135deg, var(--dark-blue), var(--primary-blue)); 
            color: var(--white); 
            padding: 20px 30px; 
        }

        .btn-add-primary {
            background: var(--primary-blue);
            color: var(--white);
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        .btn-add-primary:hover {
            background: var(--dark-blue);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 74, 173, 0.3);
            color: var(--white);
        }

        .form-label { font-weight: 600; font-size: 0.9rem; color: #475569; }
        
        .custom-input { 
            border-radius: 12px; 
            padding: 12px 15px; 
            border: 1px solid #d1d5db; 
            background: var(--white); 
            transition: 0.3s;
        }
        .custom-input:focus { 
            border-color: var(--primary-blue); 
            box-shadow: 0 0 0 4px rgba(0, 74, 173, 0.1); 
        }

        .img-preview-box { 
            width: 140px; 
            height: 190px; 
            border-radius: 15px; 
            border: 2px dashed #cbd5e1; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            background: #f8fafc; 
            margin: 0 auto;
        }
        .img-preview-box img { width: 100%; height: 100%; object-fit: cover; border-radius: 13px; }

        .btn-save-action { 
            background: var(--primary-blue); 
            border: none; 
            border-radius: 12px; 
            padding: 14px 30px; 
            font-weight: 700; 
            color: var(--white); 
            transition: 0.3s;
        }
        .btn-save-action:hover { background: var(--dark-blue); transform: scale(1.02); }

        .table-custom thead th { 
            background: var(--soft-blue); 
            color: var(--dark-blue); 
            font-weight: 700; 
            padding: 18px; 
            border: none;
        }
        .table-custom tbody td { padding: 18px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }

        .badge-kategori { 
            background: var(--soft-blue); 
            color: var(--primary-blue); 
            padding: 6px 12px; 
            border-radius: 8px; 
            font-weight: 700; 
            font-size: 0.75rem; 
        }

        .stok-badge {
            background: #f0fdf4;
            color: #16a34a;
            padding: 5px 12px;
            border-radius: 10px;
            font-weight: 800;
            border: 1px solid #dcfce7;
        }
        .stok-warning { background: #fff7ed; color: #ea580c; border-color: #ffedd5; }
        .stok-danger { background: #fef2f2; color: #dc2626; border-color: #fee2e2; }

        .btn-action-outline {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: 0.3s;
            border: 1px solid #e2e8f0;
            color: #64748b;
        }
        .btn-action-outline:hover { background: var(--soft-blue); color: var(--primary-blue); border-color: var(--primary-blue); }
        .btn-delete:hover { background: #fee2e2; color: #ef4444; border-color: #ef4444; }
    </style>
</head>
<body>

<?php include('navbar_petugas.php'); ?>

<div class="container py-5">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-1">Manajemen Koleksi Buku</h2>
            <p class="text-muted mb-0">Kelola stok dan detail informasi buku perpustakaan.</p>
        </div>
        <button class="btn btn-add-primary d-flex align-items-center gap-2" type="button" data-bs-toggle="collapse" data-bs-target="#formBuku">
            <i class="bi <?= $edit ? 'bi-pencil-square' : 'bi-plus-circle-fill' ?> fs-5"></i>
            <?= $edit ? 'Mode Edit Data' : 'Tambah Buku Baru' ?>
        </button>
    </div>

    <div class="collapse <?= $show_form ? 'show' : '' ?> mb-5" id="formBuku">
        <div class="card card-custom shadow-lg">
            <div class="header-blue d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-file-earmark-plus me-2"></i>
                    <?= $edit ? 'Perbarui Informasi Buku' : 'Lengkapi Detail Buku' ?>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-toggle="collapse" data-bs-target="#formBuku"></button>
            </div>
            <div class="card-body p-4 p-md-5">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="BukuID" value="<?= $edit['BukuID'] ?? '' ?>">
                    <input type="hidden" name="cover_lama" value="<?= $edit['Cover'] ?? '' ?>">

                    <div class="row g-4">
                        <div class="col-lg-3">
                            <label class="form-label d-block text-center mb-3">Cover Buku</label>
                            <div class="img-preview-box mb-3 shadow-sm" id="preview-box">
                                <?php if($edit && $edit['Cover']): ?>
                                    <img src="uploads/<?= $edit['Cover'] ?>" id="img-show">
                                <?php else: ?>
                                    <i class="bi bi-image-fill fs-1 text-light-emphasis" id="icon-empty"></i>
                                    <img src="" id="img-show" style="display:none;">
                                <?php endif; ?>
                            </div>
                            <input type="file" name="cover" id="input-file" class="form-control custom-input form-control-sm" accept="image/*">
                        </div>

                        <div class="col-lg-9">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label">Judul Buku</label>
                                    <input type="text" name="judul" class="form-control custom-input" placeholder="Masukkan judul..." required value="<?= $edit['Judul'] ?? '' ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Kategori</label>
                                    <select name="kategori" class="form-select custom-input" required>
                                        <option value="">Pilih Kategori</option>
                                        <?php mysqli_data_seek($kategori_list, 0); while($k = mysqli_fetch_assoc($kategori_list)) { ?>
                                            <option value="<?= $k['KategoriID'] ?>" <?= (isset($edit['KategoriID']) && $edit['KategoriID']==$k['KategoriID'])?'selected':''; ?>>
                                                <?= $k['NamaKategori'] ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Penulis</label>
                                    <input type="text" name="penulis" class="form-control custom-input" value="<?= $edit['Penulis'] ?? '' ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Penerbit</label>
                                    <input type="text" name="penerbit" class="form-control custom-input" value="<?= $edit['Penerbit'] ?? '' ?>">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Tahun</label>
                                    <input type="number" name="tahun" class="form-control custom-input" value="<?= $edit['TahunTerbit'] ?? '' ?>">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label text-primary">Stok Buku</label>
                                    <input type="number" name="stok" class="form-control custom-input border-primary" required value="<?= $edit['Stok'] ?? '0' ?>">
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label">Sinopsis Singkat</label>
                                    <textarea name="deskripsi" class="form-control custom-input" rows="3"><?= $edit['Deskripsi'] ?? '' ?></textarea>
                                </div>
                            </div>

                            <div class="mt-4 d-flex justify-content-end gap-3">
                                <button type="submit" name="<?= $edit ? 'update' : 'simpan' ?>" class="btn btn-save-action px-5">
                                    <?= $edit ? 'Update Data' : 'Simpan Buku' ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="p-4 border-bottom bg-white">
            <h5 class="mb-0 fw-bold text-dark">Daftar Koleksi & Persediaan</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-custom align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Cover</th>
                        <th>Info Buku</th>
                        <th>Kategori</th>
                        <th class="text-center">Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($b = mysqli_fetch_assoc($buku)) { 
                        // Logika warna stok
                        $stok_class = 'stok-badge';
                        if($b['Stok'] <= 0) $stok_class .= ' stok-danger';
                        elseif($b['Stok'] < 5) $stok_class .= ' stok-warning';
                    ?>
                    <tr>
                        <td class="ps-4 fw-bold text-muted"><?= $no++ ?></td>
                        <td>
                            <img src="uploads/<?= $b['Cover'] ?: 'no-cover.jpg' ?>" class="rounded" style="width: 45px; height: 60px; object-fit: cover;">
                        </td>
                        <td>
                            <div class="fw-bold text-dark"><?= htmlspecialchars($b['Judul']) ?></div>
                            <div class="text-muted small"><?= $b['Penulis'] ?> (<?= $b['TahunTerbit'] ?>)</div>
                        </td>
                        <td><span class="badge-kategori"><?= $b['NamaKategori'] ?: 'Umum' ?></span></td>
                        <td class="text-center">
                            <span class="<?= $stok_class ?>">
                                <?= $b['Stok'] ?> Unit
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="?edit=<?= $b['BukuID'] ?>" class="btn-action-outline"><i class="bi bi-pencil"></i></a>
                                <a href="?hapus=<?= $b['BukuID'] ?>" class="btn-action-outline btn-delete" onclick="return confirm('Hapus buku?')"><i class="bi bi-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const input = document.getElementById('input-file');
    const imgShow = document.getElementById('img-show');
    const iconEmpty = document.getElementById('icon-empty');

    input.onchange = evt => {
        const [file] = input.files;
        if (file) {
            imgShow.src = URL.createObjectURL(file);
            imgShow.style.display = 'block';
            if(iconEmpty) iconEmpty.style.display = 'none';
        }
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>