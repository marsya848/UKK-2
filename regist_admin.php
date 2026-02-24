<?php
session_start();
include "koneksi.php";

// 1. Keamanan: Pastikan hanya Admin/Petugas yang bisa mendaftarkan akun
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas')) {
    echo "<script>alert('Akses Ditolak!'); window.location='index.php';</script>";
    exit;
}

// 2. Logika Hapus User
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);
    mysqli_query($koneksi, "DELETE FROM users WHERE UserID='$id'");
    // Tetap di halaman regist_admin.php
    header("Location: regist_admin.php"); 
    exit;
}

// 3. Logika Ambil Data untuk Edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = mysqli_real_escape_string($koneksi, $_GET['edit']);
    $query_edit = mysqli_query($koneksi, "SELECT * FROM users WHERE UserID='$id_edit'");
    $edit_data = mysqli_fetch_assoc($query_edit);
}

// 4. Proses Simpan (Tambah atau Update)
if (isset($_POST['submit_akun'])) {
    $username     = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email        = mysqli_real_escape_string($koneksi, $_POST['email']);
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $alamat       = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $role         = $_POST['role'];
    $user_id      = $_POST['user_id'] ?? '';

    if ($user_id == "") {
        // PROSES TAMBAH BARU
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE Username='$username'");
        if (mysqli_num_rows($cek) > 0) {
            echo "<script>alert('Username sudah digunakan!');</script>";
        } else {
            mysqli_query($koneksi, "INSERT INTO users (Username, Password, Email, NamaLengkap, Alamat, role) 
                                    VALUES ('$username', '$password', '$email', '$nama_lengkap', '$alamat', '$role')");
            echo "<script>alert('Akun berhasil dibuat!'); window.location='regist_admin.php';</script>";
        }
    } else {
        // PROSES UPDATE
        $sql_update = "UPDATE users SET Username='$username', Email='$email', NamaLengkap='$nama_lengkap', Alamat='$alamat', role='$role'";
        
        if (!empty($_POST['password'])) {
            $pass_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $sql_update .= ", Password='$pass_hash'";
        }
        
        $sql_update .= " WHERE UserID='$user_id'";
        mysqli_query($koneksi, $sql_update);
        echo "<script>alert('Data berhasil diperbarui!'); window.location='regist_admin.php';</script>";
    }
}

// Ambil semua user untuk tabel
$query_users = mysqli_query($koneksi, "SELECT * FROM users ORDER BY UserID DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Akun | SMAN 1 Singkohor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #0056b3;
            --dark-blue: #002d5a;
            --soft-blue: #f0f7ff;
            --white: #ffffff;
        }

        body { 
            background-color: #f4f7fa; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #334155; 
        }

        .collapsing {
            transition: height 0.8s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        .card-custom { 
            border: none; 
            border-radius: 20px; 
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05); 
            background: var(--white);
            overflow: hidden;
        }

        .header-gradient {
            background: linear-gradient(135deg, var(--dark-blue), var(--primary-blue));
            color: white;
            padding: 20px 30px;
        }

        .btn-add-main {
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 14px;
            font-weight: 700;
            transition: 0.4s;
        }
        .btn-add-main:hover {
            background: var(--dark-blue);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 86, 179, 0.3);
            color: white;
        }

        .custom-input {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            background: #fdfdfd;
            transition: 0.3s;
        }
        .custom-input:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px rgba(0, 86, 179, 0.1);
            background: #fff;
        }

        .table-custom thead th {
            background: var(--soft-blue);
            color: var(--dark-blue);
            font-weight: 700;
            padding: 18px;
            border: none;
            text-transform: uppercase;
            font-size: 0.8rem;
        }
        .table-custom tbody td {
            padding: 18px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .role-badge {
            padding: 6px 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.75rem;
        }
        .role-admin { background: #dcfce7; color: #166534; }
        .role-petugas { background: #fef9c3; color: #854d0e; }
        .role-peminjam { background: #e0e7ff; color: #3730a3; }

        .action-icon {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: 0.3s;
            text-decoration: none;
        }
        .btn-edit-icon { color: #0056b3; border: 1px solid #e2e8f0; }
        .btn-edit-icon:hover { background: #0056b3; color: white; border-color: #0056b3; }
        .btn-delete-icon { color: #e11d48; border: 1px solid #e2e8f0; }
        .btn-delete-icon:hover { background: #e11d48; color: white; border-color: #e11d48; }
    </style>
</head>
<body>

<?php include('navbar_admin.php'); ?>

<div class="container py-5">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-1">Manajemen Pengguna</h2>
            <p class="text-muted mb-0">Kelola hak akses akun sistem perpustakaan.</p>
        </div>
        <button class="btn btn-add-main shadow d-flex align-items-center gap-2" type="button" data-bs-toggle="collapse" data-bs-target="#formRegistrasi">
            <i class="bi bi-person-plus-fill fs-5"></i>
            <span><?= $edit_data ? 'Mode Edit Data' : '+ Registrasi Akun' ?></span>
        </button>
    </div>

    <div class="collapse <?= $edit_data ? 'show' : '' ?> mb-5" id="formRegistrasi">
        <div class="card card-custom shadow-lg border-0">
            <div class="header-gradient d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="bi <?= $edit_data ? 'bi-pencil-square' : 'bi-shield-lock-fill' ?> me-2"></i> 
                    <?= $edit_data ? 'Edit Data Pengguna' : 'Formulir Registrasi Akun Baru' ?>
                </h5>
                <a href="regist_admin.php" class="btn-close btn-close-white"></a>
            </div>
            
            <div class="card-body p-4 p-md-5">
                <form action="regist_admin.php" method="POST">
                    <input type="hidden" name="user_id" value="<?= $edit_data['UserID'] ?? '' ?>">
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Username</label>
                            <input type="text" name="username" class="form-control custom-input" value="<?= $edit_data['Username'] ?? '' ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Password <?= $edit_data ? '(Kosongkan jika tetap)' : 'Sementara' ?></label>
                            <input type="password" name="password" class="form-control custom-input" <?= $edit_data ? '' : 'required' ?>>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control custom-input" value="<?= $edit_data['NamaLengkap'] ?? '' ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email Aktif</label>
                            <input type="email" name="email" class="form-control custom-input" value="<?= $edit_data['Email'] ?? '' ?>" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Role / Hak Akses</label>
                            <select name="role" class="form-select custom-input fw-bold" required>
                                <option value="" disabled>-- Pilih Hak Akses --</option>
                                <option value="admin" <?= (isset($edit_data['role']) && $edit_data['role'] == 'admin') ? 'selected' : '' ?>>Administrator</option>
                                <option value="petugas" <?= (isset($edit_data['role']) && $edit_data['role'] == 'petugas') ? 'selected' : '' ?>>Petugas</option>
                                <option value="peminjam" <?= (isset($edit_data['role']) && $edit_data['role'] == 'peminjam') ? 'selected' : '' ?>>Peminjam</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control custom-input" rows="3"><?= $edit_data['Alamat'] ?? '' ?></textarea>
                        </div>
                        <div class="col-md-12 text-end mt-4">
                            <?php if ($edit_data): ?>
                                <a href="regist_admin.php" class="btn btn-light rounded-pill px-4 me-2">Batal</a>
                            <?php endif; ?>
                            <button type="submit" name="submit_akun" class="btn btn-add-main px-5 py-3 rounded-pill shadow">
                                <i class="bi bi-check-circle-fill me-2"></i> <?= $edit_data ? 'Simpan Perubahan' : 'Proses Registrasi' ?>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card card-custom">
        <div class="p-4 border-bottom bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark">Data Pengguna Terdaftar</h5>
            <span class="badge bg-primary px-3 py-2 rounded-pill"><?= mysqli_num_rows($query_users) ?> Pengguna</span>
        </div>
        <div class="table-responsive">
            <table class="table table-custom table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>User & Email</th>
                        <th>Nama Lengkap</th>
                        <th>Hak Akses</th>
                        <th>Alamat</th>
                        <th class="text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no=1; while($row = mysqli_fetch_assoc($query_users)) { ?>
                    <tr>
                        <td class="ps-4 text-muted fw-bold"><?= $no++ ?></td>
                        <td>
                            <div class="fw-bold text-dark"><?= $row['Username'] ?></div>
                            <div class="small text-muted"><?= $row['Email'] ?></div>
                        </td>
                        <td class="fw-semibold"><?= $row['NamaLengkap'] ?></td>
                        <td>
                            <span class="role-badge role-<?= $row['role'] ?>">
                                <?= strtoupper($row['role']) ?>
                            </span>
                        </td>
                        <td class="small text-muted"><?= substr($row['Alamat'], 0, 30) ?>...</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="regist_admin.php?edit=<?= $row['UserID'] ?>" class="action-icon btn-edit-icon" title="Edit Akun">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <a href="regist_admin.php?hapus=<?= $row['UserID'] ?>" class="action-icon btn-delete-icon" onclick="return confirm('Hapus pengguna ini selamanya?')" title="Hapus Akun">
                                    <i class="bi bi-trash3-fill"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>