<?php
// Mendeteksi nama file aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
  /* Warna khusus untuk menu yang sedang aktif */
  .nav-link.active-custom {
    color: #00d4ff !important; /* Biru muda light */
    font-weight: bold;
  }
  
  /* Efek hover agar senada dengan warna active */
  .nav-link:hover {
    color: #00d4ff !important;
  }
</style>

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #003366;">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="uploads/buku.png" alt="buku" width="45" class="me-3">
      <div style="line-height: 1.2;">
        <span class="fw-bold d-block" style="font-size: 1.1rem; letter-spacing: 0.5px;">PUSTAKA MATCHA</span>
        <small class="text-white-50" style="font-size: 0.75rem;">perpustakaan Makassar</small>
      </div>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link text-white px-3 <?= ($current_page == 'dashboard_peminjam.php') ? 'active-custom' : ''; ?>" href="dashboard_peminjam.php">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white px-3 <?= ($current_page == 'daftar_buku.php') ? 'active-custom' : ''; ?>" href="daftar_buku.php">Daftar Buku</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white px-3 <?= ($current_page == 'wishlist.php') ? 'active-custom' : ''; ?>" href="wishlist.php">wishlist</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white px-3 <?= ($current_page == 'bantuan.php') ? 'active-custom' : ''; ?>" href="bantuan.php">Bantuan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link btn btn-primary btn-sm ms-lg-3 px-4 text-white <?= ($current_page == 'akun_peminjam.php') ? 'active' : ''; ?>" href="akun_peminjam.php" style="background-color: #0056b3; border: none;">Akun</a>
        </li>
      </ul>
    </div>
  </div>
</nav>