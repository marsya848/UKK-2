<?php
session_start();
include "koneksi.php";

$username = isset($_SESSION['Username']) ? $_SESSION['Username'] : 'Pembaca';

function getIconSVG($nama) {
    $nama = strtolower($nama);
    $color = "#1e3a8a"; 
    if (strpos($nama, 'agama') !== false) return '<svg width="35" height="35" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3L20 9V21H4V9L12 3Z"/><path d="M12 11V15"/><path d="M10 13H14"/></svg>';
    if (strpos($nama, 'sosial') !== false) return '<svg width="35" height="35" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>';
    if (strpos($nama, 'terapan') !== false || strpos($nama, 'teknologi') !== false) return '<svg width="35" height="35" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="1.5"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>';
    if (strpos($nama, 'sastra') !== false || strpos($nama, 'novel') !== false || strpos($nama, 'horor') !== false) return '<svg width="35" height="35" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>';
    return '<svg width="35" height="35" viewBox="0 0 24 24" fill="none" stroke="'.$color.'" stroke-width="1.5"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>';
}

$queryKatLimit = mysqli_query($koneksi, "SELECT * FROM kategoribuku LIMIT 5");
$queryAllKat = mysqli_query($koneksi, "SELECT * FROM kategoribuku");
$queryPopuler = mysqli_query($koneksi, "SELECT b.*, COUNT(u.UlasanID) as total_ulasan, AVG(u.Rating) as rata_rating FROM buku b LEFT JOIN ulasanbuku u ON b.BukuID = u.BukuID GROUP BY b.BukuID ORDER BY total_ulasan DESC LIMIT 6");
$queryTopReaders = mysqli_query($koneksi, "SELECT u.NamaLengkap, u.Username, u.UserID, (SELECT COUNT(*) FROM peminjaman p WHERE p.UserID = u.UserID) as total_pinjam FROM users u WHERE u.role = 'peminjam' ORDER BY total_pinjam DESC LIMIT 3");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pustaka Matcha | Digital Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary: #1e3a8a; --accent: #3b82f6; --soft-bg: #f8fbfe; --dark: #0f172a; }
        
        body { background-color: var(--soft-bg); font-family: 'Plus Jakarta Sans', sans-serif; color: #1e293b; overflow-x: hidden; }

        .reveal { opacity: 0; transform: translateY(30px); transition: 0.8s all ease; }
        .reveal.active { opacity: 1; transform: translateY(0); }

        /* ROBOT ANIMATION */
        .robot-wrapper { position: relative; width: 160px; height: 160px; margin-bottom: 20px; animation: float-bot 3s ease-in-out infinite; }
        .robot-svg { width: 100%; height: 100%; }
        .bot-body { fill: white; stroke: var(--accent); stroke-width: 2.5px; }
        .bot-eye { fill: var(--primary); transform-origin: center; }
        .bot-antenna { fill: #fbbf24; animation: pulse 1s infinite; }
        .arm-left { transform-origin: 30px 45px; animation: wave-left 2s ease-in-out infinite; }
        .arm-right { transform-origin: 70px 45px; animation: wave-right 2s ease-in-out infinite; }
        .arm-part { stroke: var(--accent); stroke-width: 6; stroke-linecap: round; }
        @keyframes wave-left { 0%, 100% { transform: rotate(0deg); } 50% { transform: rotate(15deg); } }
        @keyframes wave-right { 0%, 100% { transform: rotate(0deg); } 50% { transform: rotate(-40deg); } }
        @keyframes blink-bot { 0%, 90%, 100% { transform: scaleY(1); } 93%, 97% { transform: scaleY(0.1); } }
        @keyframes float-bot { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.5; } 100% { opacity: 1; } }

        .hero-section {
            background: linear-gradient(135deg, rgba(30, 58, 138, 0.8), rgba(59, 130, 246, 0.6)), url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&q=80&w=1890');
            background-size: cover; background-position: center; padding: 100px 0 140px; color: white; border-bottom-left-radius: 60px; border-bottom-right-radius: 60px;
        }

        /* SEARCH BAR (MODIFIED: SLIMMER & WIDE) */
        .search-bar-wrap { 
            background: white; border-radius: 50px; padding: 5px; /* Lebih tipis */
            max-width: 800px; margin: -30px auto 0; box-shadow: 0 10px 25px rgba(0,0,0,0.08); 
            display: flex; align-items: center; position: relative; z-index: 10; border: 1px solid #eee;
        }
        .search-bar-wrap input { border: none; padding-left: 20px; font-weight: 500; font-size: 0.9rem; width: 100%; }
        .search-bar-wrap input:focus { outline: none; box-shadow: none; }
        .btn-search { 
            background: var(--primary); border: none; border-radius: 50px; 
            padding: 8px 30px; /* Mengecilkan tinggi tombol */
            color: white; font-weight: 700; transition: 0.3s; font-size: 0.85rem;
        }
        .btn-search:hover { background: #000; transform: scale(1.02); }

        /* CATEGORY & CARDS */
        .subjek-container { background: white; padding: 30px; border-radius: 35px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); margin-top: 40px; }
        .cat-item { 
            text-decoration: none; transition: 0.4s ease; padding: 15px; border-radius: 20px; 
            border: 1px solid #f1f5f9; display: flex; flex-direction: column; align-items: center; background: #fff;
        }
        .cat-item:hover { transform: translateY(-8px); border-color: var(--accent); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .cat-text { font-weight: 700; font-size: 0.75rem; color: var(--primary); margin-top: 10px; }

        .smooth-card { 
            background: white; border-radius: 22px; transition: 0.4s ease; 
            border: 1px solid #f1f5f9; box-shadow: 0 4px 15px rgba(0,0,0,0.04); height: 100%; padding: 15px;
        }
        .smooth-card:hover { transform: translateY(-10px); box-shadow: 0 20px 35px rgba(0,0,0,0.1); }

        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .btn-view-more {
            background: #eef2ff; color: var(--primary); padding: 8px 18px; border-radius: 12px;
            font-weight: 800; text-decoration: none; font-size: 0.75rem; transition: 0.3s;
        }
        .btn-view-more:hover { background: var(--primary); color: white; }

        .social-box { display: flex; gap: 12px; margin-top: 25px; }
        .social-box a { 
            width: 42px; height: 42px; background: #f0f4ff; color: var(--primary); 
            display: flex; align-items: center; justify-content: center; border-radius: 12px; 
            transition: 0.3s; font-size: 1.2rem; text-decoration: none;
        }
        .social-box a:hover { background: var(--primary); color: white; transform: translateY(-5px); }

        .section-divider { margin: 70px 0; border: 0; height: 1px; background: #e2e8f0; }

        footer { background: var(--dark); color: #94a3b8; padding: 80px 0 40px; border-top-left-radius: 50px; border-top-right-radius: 50px; }
        .footer-title { color: white; font-weight: 800; margin-bottom: 25px; font-size: 1.1rem; }
        .footer-link { color: #94a3b8; text-decoration: none; transition: 0.3s; display: block; margin-bottom: 12px; font-size: 0.9rem; }
        .footer-link:hover { color: white; padding-left: 5px; }
    </style>
</head>
<body>

<?php include('navbar_peminjam.php'); ?>

<header class="hero-section text-center">
    <div class="container d-flex flex-column align-items-center">
        <div class="robot-wrapper">
            <svg class="robot-svg" viewBox="0 0 100 100">
                <line x1="50" y1="15" x2="50" y2="25" stroke="var(--accent)" stroke-width="2" />
                <circle class="bot-antenna" cx="50" cy="15" r="4" />
                <g class="arm-left"><line class="arm-part" x1="30" y1="45" x2="20" y2="60" /></g>
                <g class="arm-right"><line class="arm-part" x1="70" y1="45" x2="85" y2="30" /></g>
                <rect class="bot-body" x="30" y="25" width="40" height="45" rx="10" />
                <circle class="bot-eye" cx="42" cy="42" r="3" style="animation: blink-bot 5s infinite;" />
                <circle class="bot-eye" cx="58" cy="42" r="3" style="animation: blink-bot 5s infinite;" />
                <path d="M42 55 Q50 62 58 55" fill="none" stroke="var(--primary)" stroke-width="2.5" stroke-linecap="round" />
            </svg>
        </div>
        <h1 class="display-5 fw-800 mb-2">Hallo, <span style="color: #fbbf24;"><?= $username ?>!</span></h1>
        <p class="lead opacity-90 fw-500">Jelajahi ilmu pengetahuan di <span class="text-warning fw-bold">Pustaka Matcha</span></p>
    </div>
</header>

<div class="container">
    <div class="search-bar-wrap">
        <form action="daftar_buku.php" method="GET" class="d-flex w-100 align-items-center px-2">
            <input type="text" name="search" placeholder="Cari buku kesukaanmu...">
            <button type="submit" class="btn btn-search">Cari Buku</button>
        </form>
    </div>

    <div class="subjek-container reveal">
        <div class="row g-3 justify-content-center">
            <?php while($k = mysqli_fetch_assoc($queryKatLimit)): ?>
            <div class="col-4 col-md-2">
                <a href="daftar_buku.php?kategori=<?= $k['KategoriID']; ?>" class="cat-item">
                    <?= getIconSVG($k['NamaKategori']); ?>
                    <span class="cat-text text-uppercase"><?= $k['NamaKategori']; ?></span>
                </a>
            </div>
            <?php endwhile; ?>
            <div class="col-4 col-md-2">
                <div class="cat-item" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalKategori">
                    <svg width="35" height="35" viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M8 12h8M12 8v8"/></svg>
                    <span class="cat-text text-uppercase" style="color:var(--accent);">Lainnya</span>
                </div>
            </div>
        </div>
    </div>

    <hr class="section-divider">

    <section class="reveal">
        <div class="section-header">
            <h4 class="fw-800 text-primary mb-0">Koleksi Populer</h4>
            <a href="daftar_buku.php" class="btn-view-more">LIHAT SEMUA <i class="fa-solid fa-chevron-right ms-1"></i></a>
        </div>
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3">
            <?php while($bp = mysqli_fetch_assoc($queryPopuler)): ?>
            <div class="col">
                <a href="detail_buku.php?id=<?= $bp['BukuID']; ?>" class="text-decoration-none">
                    <div class="smooth-card text-center">
                        <img src="uploads/<?= $bp['Cover']; ?>" class="img-fluid rounded-3 mb-2 shadow-sm" onerror="this.src='https://via.placeholder.com/150x200'">
                        <p class="fw-bold text-dark small mb-0 text-truncate px-1"><?= htmlspecialchars($bp['Judul']); ?></p>
                        <div class="text-warning mt-1 small"><i class="fas fa-star"></i> <?= number_format($bp['rata_rating'], 1) ?></div>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <hr class="section-divider">

    <section class="reveal">
        <h4 class="fw-800 text-center mb-5">Penikmat Koleksi Tahun Ini</h4>
        <div class="row g-4">
            <?php while($tr = mysqli_fetch_assoc($queryTopReaders)): 
                $inisial = strtoupper(substr($tr['NamaLengkap'], 0, 1));
            ?>
            <div class="col-md-4">
                <div class="smooth-card text-center p-4">
                    <div class="rounded-circle bg-primary text-white mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width:60px; height:60px; font-size:1.3rem;"><?= $inisial ?></div>
                    <h6 class="fw-bold mb-1"><?= htmlspecialchars($tr['NamaLengkap']) ?></h6>
                    <p class="text-accent small mb-3">@<?= htmlspecialchars($tr['Username']) ?></p>
                    <div class="badge bg-light text-primary border rounded-pill px-3 py-2"><?= $tr['total_pinjam'] ?> Buku Dipinjam</div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

    <hr class="section-divider">

    <div class="row g-0 align-items-center mb-5 bg-white rounded-4 shadow-sm border overflow-hidden reveal">
        <div class="col-md-6">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127164.33157545643!2d119.3499709543167!3d-5.127815024443152!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dbf028d18400001%3A0x2a0885239a589f38!2sMakassar%2C%20Kota%20Makassar%2C%20Sulawesi%20Selatan!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
        <div class="col-md-6 p-5">
            <h3 class="fw-800 text-primary mb-3">PUSTAKA MATCHA</h3>
            <p class="text-muted small">Melayani kebutuhan literasi digital siswa dan guru untuk masa depan yang lebih cerah dan cerdas dengan akses tanpa batas.</p>
            <div class="social-box">
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-facebook-f"></i></a>
            </div>
        </div>
    </div>
</div>

<footer>
    <div class="container">
        <div class="row g-4 text-start">
            <div class="col-md-4">
                <h6 class="footer-title">PUSTAKA MATCHA</h6>
                <p class="small opacity-75">Platform Digital Library modern untuk memudahkan akses pengetahuan kapan saja dan di mana saja. Terpercaya sejak 2026.</p>
            </div>
            <div class="col-md-2">
                <h6 class="footer-title">MENU</h6>
                <a href="#" class="footer-link">Beranda</a>
                <a href="daftar_buku.php" class="footer-link">Koleksi</a>
                <a href="#" class="footer-link">Profil</a>
            </div>
            <div class="col-md-3">
                <h6 class="footer-title">HUBUNGI KAMI</h6>
                <p class="small mb-2"><i class="fas fa-envelope me-2"></i> admin@pustakamatcha.id</p>
                <p class="small mb-2"><i class="fas fa-phone me-2"></i> +62 811 4444 000</p>
            </div>
            <div class="col-md-3">
                <h6 class="footer-title">ALAMAT</h6>
                <p class="small opacity-75">Gedung Literasi Digital, Lt. 2, Kota Makassar, Sulawesi Selatan.</p>
            </div>
        </div>
        <hr style="border-color: rgba(255,255,255,0.1); margin: 40px 0 25px;">
        <p class="text-center small opacity-50 mb-0">© 2026 Pustaka Matcha - Makassar. All Rights Reserved.</p>
    </div>
</footer>

<div class="modal fade" id="modalKategori" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius:25px;">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold">Semua Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-2">
                    <?php mysqli_data_seek($queryAllKat, 0); while($ak = mysqli_fetch_assoc($queryAllKat)): ?>
                    <div class="col-4 col-md-3">
                        <a href="daftar_buku.php?kategori=<?= $ak['KategoriID']; ?>" class="cat-item text-decoration-none text-center">
                            <?= getIconSVG($ak['NamaKategori']); ?>
                            <span class="cat-text"><?= $ak['NamaKategori']; ?></span>
                        </a>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function reveal() {
        var reveals = document.querySelectorAll(".reveal");
        for (var i = 0; i < reveals.length; i++) {
            var windowHeight = window.innerHeight;
            var elementTop = reveals[i].getBoundingClientRect().top;
            if (elementTop < windowHeight - 100) {
                reveals[i].classList.add("active");
            }
        }
    }
    window.addEventListener("scroll", reveal);
    reveal();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>