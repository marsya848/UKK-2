<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['UserID'])) {
    $_SESSION['UserID'] = 1; 
}
$userID = $_SESSION['UserID'];

// --- LOGIC SEARCH & FILTER ---
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$filter_kategori = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;

// LOGIC FAVORIT (Toggle Mode)
if (isset($_GET['like'])) {
    $bukuID = (int)$_GET['like'];
    $cek = mysqli_query($koneksi, "SELECT * FROM favorit_buku WHERE UserID='$userID' AND BukuID='$bukuID'");
    
    if (mysqli_num_rows($cek) == 0) {
        mysqli_query($koneksi, "INSERT INTO favorit_buku (UserID, BukuID) VALUES ('$userID','$bukuID')");
        $status = "ditambah";
    } else {
        mysqli_query($koneksi, "DELETE FROM favorit_buku WHERE UserID='$userID' AND BukuID='$bukuID'");
        $status = "dihapus";
    }
    header("Location: daftar_buku.php?search=$search&kategori=$filter_kategori&msg=$status");
    exit();
}

$kategori_list = mysqli_query($koneksi, "SELECT * FROM kategoribuku ORDER BY NamaKategori ASC");

// QUERY BUKU
$query_sql = "
    SELECT b.*, 
           GROUP_CONCAT(DISTINCT k.NamaKategori SEPARATOR ', ') AS kategori,
           AVG(u.Rating) as rata_rating,
           COUNT(u.UlasanID) as total_ulasan,
           (SELECT COUNT(*) FROM favorit_buku f WHERE f.BukuID = b.BukuID AND f.UserID = '$userID') as is_fav
    FROM buku b
    LEFT JOIN kategoribuku_relasi kr ON b.BukuID = kr.BukuID
    LEFT JOIN kategoribuku k ON kr.KategoriID = k.KategoriID
    LEFT JOIN ulasanbuku u ON b.BukuID = u.BukuID
    WHERE (b.Judul LIKE '%$search%' OR b.Penulis LIKE '%$search%')
";

if ($filter_kategori > 0) {
    $query_sql .= " AND b.BukuID IN (SELECT BukuID FROM kategoribuku_relasi WHERE KategoriID = '$filter_kategori')";
}

$query_sql .= " GROUP BY b.BukuID ORDER BY b.BukuID DESC";
$buku = mysqli_query($koneksi, $query_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Modern Library | Katalog</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --bg: #f8fafc;
            --text-dark: #0f172a;
        }

        body { 
            background-color: var(--bg); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-up {
            opacity: 0;
            animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.4s; }

        .hero-section {
            position: relative;
            padding: 100px 0 60px;
            background: #ffffff;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.05) 0%, rgba(255, 255, 255, 0) 70%);
            border-radius: 50%;
            z-index: 0;
        }

        .hero-title {
            font-weight: 800;
            font-size: 3rem;
            letter-spacing: -1.5px;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #1e293b 0%, #4f46e5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            color: #64748b;
            font-size: 1.1rem;
            margin-bottom: 40px;
            font-weight: 500;
        }

        .search-wrapper {
            max-width: 700px;
            margin: 0 auto;
            background: #ffffff;
            padding: 10px;
            border-radius: 24px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .search-wrapper:focus-within {
            border-color: var(--primary);
            box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.1);
        }

        .category-wrapper {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 50px;
        }

        .pill-link {
            text-decoration: none;
            padding: 12px 26px;
            border-radius: 100px;
            background: #ffffff;
            color: #475569;
            font-weight: 600;
            font-size: 0.9rem;
            border: 1px solid #e2e8f0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: inline-flex;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .pill-link:hover {
            background-color: #f5f3ff;
            color: var(--primary);
            border-color: var(--primary-light);
            transform: translateY(-5px);
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.15);
        }

        .pill-link.active {
            background: var(--primary);
            color: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
        }

        .main-content { 
            max-width: 1200px; 
            margin: 40px auto 100px; 
            padding: 0 20px; 
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 30px;
        }

        /* --- HOVER EFFECT TERBARU --- */
        .book-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            padding: 12px;
            height: 100%;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }

        .book-card:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 30px 60px -12px rgba(50, 50, 93, 0.25), 0 18px 36px -18px rgba(0, 0, 0, 0.3);
            border-color: var(--primary-light);
            z-index: 10;
        }

        .img-wrapper {
            position: relative;
            width: 100%;
            height: 300px;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 15px;
        }

        .img-wrapper img { 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            transition: transform 0.6s ease;
        }

        /* Gambar sedikit zoom saat card di hover */
        .book-card:hover .img-wrapper img {
            transform: scale(1.1);
        }

        .search-input { border: none !important; box-shadow: none !important; padding: 12px 15px; width: 100%; }
        .search-btn { background: var(--primary); color: white; border: none; padding: 12px 30px; border-radius: 18px; font-weight: 700; transition: 0.3s; }
        .book-title { font-weight: 800; font-size: 1rem; color: var(--text-dark); transition: color 0.3s; }
        .book-card:hover .book-title { color: var(--primary); }
        .heart-btn { position: absolute; top: 10px; right: 10px; width: 38px; height: 38px; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(8px); border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 5; transition: 0.3s; }
        .heart-btn:hover { transform: scale(1.2); background: rgba(79, 70, 229, 0.9); }
        .rating-tag { position: absolute; top: 10px; left: 10px; background: #ffffff; padding: 4px 10px; border-radius: 8px; font-size: 0.75rem; font-weight: 700; box-shadow: 0 2px 5px rgba(0,0,0,0.1); z-index: 5; }
    </style>
</head>
<body>

<?php include('navbar_peminjam.php'); ?>

<section class="hero-section">
    <div class="container hero-content text-center">
        <h1 class="hero-title animate-fade-up">Mau baca apa hari ini?</h1>
        <p class="hero-subtitle animate-fade-up delay-1">Jelajahi ribuan koleksi buku digital dalam genggamanmu.</p>
        
        <form action="" method="GET" class="animate-fade-up delay-2">
            <div class="search-wrapper">
                <i class="bi bi-search search-icon" style="margin-left:15px; color:#94a3b8;"></i>
                <input type="text" name="search" class="form-control search-input" 
                       placeholder="Cari judul buku, penulis, atau genre..." 
                       value="<?= htmlspecialchars($search) ?>">
                <button class="search-btn" type="submit">Cari</button>
            </div>
        </form>

        <div class="category-wrapper animate-fade-up delay-3">
            <a href="daftar_buku.php?search=<?= $search ?>" class="pill-link <?= $filter_kategori == 0 ? 'active' : '' ?>">
                <span class="me-2">✨</span> Semua Koleksi
            </a>
            <?php mysqli_data_seek($kategori_list, 0); 
            $i = 1;
            while($kat = mysqli_fetch_assoc($kategori_list)) { 
                $cat_delay = 0.4 + ($i * 0.05); 
            ?>
                <a href="?kategori=<?= $kat['KategoriID'] ?>&search=<?= $search ?>" 
                    class="pill-link <?= $filter_kategori == $kat['KategoriID'] ? 'active' : '' ?>"
                    style="animation-delay: <?= $cat_delay ?>s">
                    <?= htmlspecialchars($kat['NamaKategori']) ?>
                </a>
            <?php $i++; } ?>
        </div>
    </div>
</section>

<div class="main-content">
    <div class="book-grid">
    <?php if (mysqli_num_rows($buku) > 0) { ?>
        <?php while($b = mysqli_fetch_assoc($buku)) { ?>
        <div class="book-card animate-fade-up delay-3">
            <div class="img-wrapper">
                <div class="rating-tag">
                    <i class="bi bi-star-fill text-warning"></i>
                    <?= $b['rata_rating'] ? number_format($b['rata_rating'], 1) : '0.0' ?>
                </div>

                <a href="?like=<?= $b['BukuID'] ?>&search=<?= $search ?>&kategori=<?= $filter_kategori ?>" 
                    class="heart-btn" title="Tambah Favorit">
                    <i class="bi bi-heart-fill heart-icon" style="color: <?= $b['is_fav'] > 0 ? '#ff4d4d' : '#fff' ?>;"></i>
                </a>

                <img src="uploads/<?= htmlspecialchars($b['Cover']) ?>" alt="Cover" 
                      onerror="this.src='https://via.placeholder.com/300x400?text=No+Cover'">
            </div>
            
            <div class="book-info">
                <a href="detail_buku.php?id=<?= $b['BukuID'] ?>" class="text-decoration-none">
                    <div class="book-title"><?= htmlspecialchars($b['Judul']) ?></div>
                </a>
                <div class="book-author" style="font-size:0.85rem; color:#64748b;">Oleh <?= htmlspecialchars($b['Penulis']) ?></div>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="category-tag" style="background: #f1f5f9; padding: 4px 12px; border-radius: 6px; font-size: 0.7rem; font-weight: 700; color: #475569;"><?= $b['kategori'] ? explode(', ', $b['kategori'])[0] : 'Umum' ?></span>
                    <a href="detail_buku.php?id=<?= $b['BukuID'] ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">Detail</a>
                </div>
            </div>
        </div>
        <?php } ?>
    <?php } else { ?>
        <div class="col-12 text-center py-5 animate-fade-up">
            <h5 class="text-muted">Maaf, buku tidak ditemukan...</h5>
        </div>
    <?php } ?>
    </div>
</div>

<script>
    const urlParams = new URLSearchParams(window.location.search);
    const msg = urlParams.get('msg');
    if (msg) {
        Swal.fire({
            icon: msg === 'ditambah' ? 'success' : 'info',
            title: msg === 'ditambah' ? 'Favorit Ditambahkan!' : 'Favorit Dihapus',
            text: msg === 'ditambah' ? 'Buku ini sekarang ada di koleksi favoritmu.' : 'Buku telah dikeluarkan dari koleksi favorit.',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            customClass: { popup: 'rounded-4' }
        });
    }
</script>
</body>
</html>