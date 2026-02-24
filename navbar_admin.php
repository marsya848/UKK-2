<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top" style="background-color: #002d5a; border-bottom: 3px solid #0056b3;">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="dashboard_admin.php">
      <img src="uploads/buku.png" alt="buku" width="45" class="me-3">
      <div style="line-height: 1.2;">
        <span class="fw-bold d-block" style="font-size: 1.1rem; letter-spacing: 0.5px;">PUSTAKA MATCHA</span>
        <small class="text-white-50" style="font-size: 0.75rem; text-transform: uppercase;">Panel Administrasi Perpustakaan</small>
      </div>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAdmin">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNavAdmin">
      <ul class="navbar-nav ms-auto gap-lg-3 align-items-center">
        <li class="nav-item">
          <a class="nav-link text-white px-2 <?= basename($_SERVER['PHP_SELF']) == 'dashboard_admin.php' ? 'active-link' : '' ?>" href="dashboard_admin.php">Dashboard</a>
        </li>
        <li class="nav-item text-white-50 d-none d-lg-block">|</li>
        <li class="nav-item">
          <a class="nav-link text-white px-2 <?= basename($_SERVER['PHP_SELF']) == 'regist_admin.php' ? 'active-link' : '' ?>" href="regist_admin.php">Registrasi</a>
        </li>
        <li class="nav-item text-white-50 d-none d-lg-block">|</li>
        <li class="nav-item">
          <a class="nav-link text-white px-2 <?= basename($_SERVER['PHP_SELF']) == 'tambah_buku.php' ? 'active-link' : '' ?>" href="tambah_buku.php">Manajemen Buku</a>
        </li>
        <li class="nav-item text-white-50 d-none d-lg-block">|</li>
        <li class="nav-item">
          <a class="nav-link text-white px-2 <?= basename($_SERVER['PHP_SELF']) == 'admin_peminjaman.php' ? 'active-link' : '' ?>" href="admin_peminjaman.php">Kelola Peminjaman</a>
        </li>

        <li class="nav-item ms-lg-3">
          <div class="dropdown">
            <a class="btn btn-info btn-sm px-4 fw-bold text-white dropdown-toggle shadow-sm" href="" role="button" data-bs-toggle="dropdown" style="background-color: #0056b3; border: none; border-radius: 5px;">
              <i class="bi bi-person-fill-gear me-1"></i> ADMIN
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3" style="border-radius: 10px;">
              <li><a class="dropdown-item py-2" href="akun_admin.php"><i class="bi bi-person-circle me-2"></i> Profil Admin</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item py-2 text-danger" href="logout.php" onclick="return confirm('Keluar dari sistem?')"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a></li>
            </ul>
          </div>
        </li>
      </ul>
    </div>
  </div>
</nav>

<style>
  /* Efek Hover dan Active agar lebih komunikatif */
  .nav-link {
    font-size: 0.9rem;
    transition: all 0.3s ease;
    opacity: 0.85;
  }
  .nav-link:hover {
    opacity: 1;
    transform: translateY(-2px);
    color: #0dcaf0 !important;
  }
  .active-link {
    opacity: 1 !important;
    font-weight: 700;
    color: #0dcaf0 !important;
    border-bottom: 2px solid #0dcaf0;
  }
</style>