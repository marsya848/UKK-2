<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit;
}

$userID = $_SESSION['UserID'];

// Logika Hapus (Tetap Sama)
if (isset($_GET['hapus'])) {
    $favoritID = (int)$_GET['hapus'];
    $delete = mysqli_query($koneksi, "DELETE FROM favorit_buku WHERE FavoritID = '$favoritID' AND UserID = '$userID'");
    if($delete) {
        header("Location: wishlist.php?status=deleted");
        exit;
    }
}

$sql = "SELECT f.FavoritID, b.BukuID, b.Judul, b.Penulis, b.Cover 
        FROM favorit_buku f 
        JOIN buku b ON f.BukuID = b.BukuID 
        WHERE f.UserID = '$userID'
        ORDER BY f.FavoritID DESC";
        
$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist | Modern Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary-grad: linear-gradient(135deg, #8b5cf6, #1e40af);
            --dark: #0f172a;
            --bg: #f8fafc;
            --soft-purple: #8b5cf6;
        }

        body { 
            background-color: var(--bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--dark);
            overflow-x: hidden;
        }

        /* --- Animasi Ketik --- */
        .typing-container {
            display: flex;
            justify-content: center;
            margin-bottom: 0.5rem;
        }

        .typing-text {
            font-weight: 800;
            font-size: 2.8rem;
            letter-spacing: -1.5px;
            background: var(--primary-grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            border-right: 3px solid #8b5cf6;
            white-space: nowrap;
            overflow: hidden;
            width: 0;
            animation: 
                typing 2s steps(25) forwards, 
                blink 0.5s step-end 4 forwards,
                hide-border 0s forwards 2s;
        }

        @keyframes typing { from { width: 0; } to { width: 100%; max-width: 320px; } }
        @keyframes blink { from, to { border-color: transparent } 50% { border-color: #8b5cf6; } }
        @keyframes hide-border { to { border-right: none; } }

        /* --- Animasi Fade In Up untuk Sub-Header & Search --- */
        .fade-in-slow {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 1s ease forwards;
        }

        .delay-1 { animation-delay: 0.5s; }
        .delay-2 { animation-delay: 0.8s; }

        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }

        .sub-header {
            color: #1e293b;
            font-weight: 700;
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* --- Custom Search Form --- */
        .search-wrapper {
            max-width: 500px; /* Diperbesar sedikit */
            margin: 30px auto;
        }

        .input-group-custom {
            background: white;
            border-radius: 15px;
            padding: 5px 15px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .input-group-custom:focus-within {
            border-color: var(--soft-purple);
            box-shadow: 0 10px 15px -3px rgba(139, 92, 246, 0.2);
            transform: scale(1.02);
        }

        .form-search-modern {
            border: none !important;
            box-shadow: none !important;
            padding: 12px 10px !important;
            font-size: 1rem !important;
            font-weight: 500;
            width: 100%;
        }

        .form-search-modern::placeholder { color: #94a3b8; }

        /* --- Animasi Muncul Card --- */
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* --- Sleek Card --- */
        .book-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid rgba(0,0,0,0.05);
            padding: 6px;
            height: 100%;
            transition: all 0.3s ease;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.06);
        }

        .img-box {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            aspect-ratio: 2/3;
        }

        .img-box img { width: 100%; height: 100%; object-fit: cover; }

        .overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            opacity: 0;
            transition: 0.3s;
        }

        .book-card:hover .overlay { opacity: 1; }

        .btn-action {
            width: 34px; height: 34px; border-radius: 50%;
            background: white; color: var(--dark);
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; font-size: 0.85rem; transition: 0.2s;
        }

        .btn-action:hover { background: #8b5cf6; color: white; transform: scale(1.1); }

        .info-box { padding: 8px 2px 2px; text-align: center; }
        .book-title {
            font-weight: 700; font-size: 0.8rem; margin-bottom: 1px;
            display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;
        }
        .book-author { font-size: 0.7rem; color: #64748b; }
    </style>
</head>
<body>

<?php include('navbar_peminjam.php'); ?>

<header class="py-5">
    <div class="container text-center">
        <div class="typing-container">
            <div style="display: inline-block;">
                <h1 class="typing-text">Wishlist Saya</h1>
            </div>
        </div>

        <p class="sub-header fade-in-slow delay-1">
            Kelola buku-buku yang ingin Anda baca nanti.
        </p>
        
        <div class="search-wrapper fade-in-slow delay-2">
            <div class="input-group-custom">
                <i class="bi bi-search text-muted ms-2" style="font-size: 1.2rem;"></i>
                <input type="text" id="wishlistSearch" class="form-control form-search-modern" 
                       placeholder="Cari judul buku favoritmu...">
            </div>
        </div>
    </div>
</header>

<div class="container pb-5">
    <div class="row g-3" id="wishlistGrid">
        <?php if ($query && mysqli_num_rows($query) > 0) : ?>
            <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                <div class="col-6 col-sm-4 col-md-3 col-lg-2 wishlist-item reveal" 
                     data-title="<?= strtolower($row['Judul']); ?>">
                    
                    <div class="book-card shadow-sm">
                        <div class="img-box">
                            <div class="overlay">
                                <a href="detail_buku.php?id=<?= $row['BukuID']; ?>" class="btn-action" title="Lihat">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="javascript:void(0)" onclick="confirmDelete(<?= $row['FavoritID']; ?>)" class="btn-action text-danger" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                            <img src="uploads/<?= $row['Cover']; ?>" alt="Cover" 
                                 onerror="this.src='https://via.placeholder.com/200x300?text=No+Cover'">
                        </div>

                        <div class="info-box">
                            <h6 class="book-title"><?= htmlspecialchars($row['Judul']); ?></h6>
                            <p class="book-author mb-0"><?= htmlspecialchars($row['Penulis']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else : ?>
            <div class="col-12 text-center py-5 reveal">
                <i class="bi bi-bookmark-heart text-muted opacity-25" style="font-size: 3rem;"></i>
                <h6 class="mt-3 text-muted">Belum ada buku.</h6>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // Reveal Scroll/Load Animation
    function triggerReveal() {
        const reveals = document.querySelectorAll('.reveal');
        reveals.forEach((el, index) => {
            setTimeout(() => {
                el.classList.add('active');
            }, index * 60);
        });
    }

    window.onload = triggerReveal;

    // Search Filter Logic
    document.getElementById('wishlistSearch').addEventListener('input', function(e) {
        const term = e.target.value.toLowerCase();
        document.querySelectorAll('.wishlist-item').forEach(item => {
            const title = item.getAttribute('data-title');
            item.style.display = title.includes(term) ? 'block' : 'none';
        });
    });

    // Delete Confirmation
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Buku?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#8b5cf6',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'wishlist.php?hapus=' + id;
            }
        });
    }
</script>

</body>
</html>