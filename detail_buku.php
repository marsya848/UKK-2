<?php
session_start();
include "koneksi.php"; 

// --- LOGIKA ASLI KAMU (TIDAK BERUBAH) ---
$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id_buku']) ? (int)$_POST['id_buku'] : 0);
if ($id <= 0) { header("Location: daftar_buku.php"); exit; }

$query = mysqli_query($koneksi, "SELECT b.*, k.NamaKategori FROM buku b 
    LEFT JOIN kategoribuku_relasi kr ON b.BukuID = kr.BukuID
    LEFT JOIN kategoribuku k ON kr.KategoriID = k.KategoriID 
    WHERE b.BukuID = '$id' LIMIT 1");
$data = mysqli_fetch_assoc($query);
if (!$data) { echo "<script>alert('Buku tidak ditemukan!'); window.location='daftar_buku.php';</script>"; exit; }

$stok_tersedia = $data['Stok'];
$is_habis = ($stok_tersedia <= 0);
$user_id_aktif = $_SESSION['UserID'] ?? 0;
$cek_user_pinjam = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE UserID = '$user_id_aktif' AND BukuID = '$id' AND StatusPeminjaman = 'dipinjam'");
$sudah_pinjam = (mysqli_num_rows($cek_user_pinjam) > 0);

$show_success_modal = false;
$id_transaksi_baru = 0;
if (isset($_POST['proses_pinjam'])) {
    if (!isset($_SESSION['UserID'])) { header("Location: login.php"); exit; }
    if (!$sudah_pinjam && !$is_habis) {
        $user_id = $_SESSION['UserID'];
        $tgl_pinjam = date('Y-m-d');
        $tgl_kembali = date('Y-m-d', strtotime('+7 days'));
        $insert = mysqli_query($koneksi, "INSERT INTO peminjaman (UserID, BukuID, TanggalPeminjaman, TanggalPengembalian, StatusPeminjaman) 
                                          VALUES ('$user_id', '$id', '$tgl_pinjam', '$tgl_kembali', 'dipinjam')");
        if ($insert) {
            $id_transaksi_baru = mysqli_insert_id($koneksi);
            mysqli_query($koneksi, "UPDATE buku SET Stok = Stok - 1 WHERE BukuID = '$id'");
            $show_success_modal = true;
        }
    }
}
if (isset($_POST['kirim_ulasan'])) {
    $user_id = $_SESSION['UserID'];
    $ulasan = mysqli_real_escape_string($koneksi, $_POST['ulasan']);
    $rating = (int)$_POST['rating'];
    mysqli_query($koneksi, "INSERT INTO ulasanbuku (UserID, BukuID, Ulasan, Rating) VALUES ('$user_id', '$id', '$ulasan', '$rating')");
    header("Location: detail_buku.php?id=$id"); exit;
}
$query_ulasan = mysqli_query($koneksi, "SELECT u.*, us.Username FROM ulasanbuku u INNER JOIN users us ON u.UserID = us.UserID WHERE u.BukuID = '$id' ORDER BY u.UlasanID DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - <?= htmlspecialchars($data['Judul']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --secondary: #64748b;
            --secondary-hover: #475569;
            --accent: #f1c40f;
            --card-border: #e2e8f0;
        }
        body { 
            background-color: #f8fafc;
            background-image: url("https://www.transparenttextures.com/patterns/cubes.png"); /* Pattern halus agar tidak polos */
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }

        /* Card Styling - Dibuat tegas & tidak polos */
        .main-card { 
            background: #ffffff; 
            border-radius: 24px; 
            border: 2px solid var(--card-border);
            box-shadow: 8px 8px 0px rgba(0,0,0,0.05); /* Shadow bergaya tegas */
            padding: 40px; 
            margin-top: 30px;
        }

        .book-cover-detail { 
            width: 100%; max-width: 300px; border-radius: 20px; 
            border: 5px solid #fff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        /* Button Styling - Warna solid & Hover seirama */
        .btn-interactive {
            border-radius: 12px; padding: 14px 24px; font-weight: 700;
            transition: all 0.2s ease;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            border: none;
        }
        .btn-pinjam { background-color: var(--primary); color: white; }
        .btn-pinjam:hover { background-color: var(--primary-hover); transform: translateY(-2px); color: white; }
        
        .btn-back { background-color: var(--secondary); color: white; }
        .btn-back:hover { background-color: var(--secondary-hover); transform: translateY(-2px); color: white; }

        /* Review Card - Dibuat sangat kentara */
        .review-card-custom {
            background: #ffffff;
            border: 2px solid var(--card-border);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            position: relative;
            box-shadow: 4px 4px 0px var(--card-border);
        }
        .avatar-box {
            width: 45px; height: 45px;
            background: var(--primary);
            color: white;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800;
        }

        /* Star Rating Visual */
        .star-active { color: var(--accent); }
        .star-muted { color: #e2e8f0; }

        /* Info Box */
        .spec-box {
            background: #f1f5f9;
            border: 1px solid var(--card-border);
            border-radius: 15px;
            padding: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

<?php include('navbar_peminjam.php'); ?>

<div class="container mb-5">
    <div class="main-card">
        <div class="row g-5">
            <div class="col-lg-4 text-center">
                <img src="uploads/<?= $data['Cover']; ?>" class="book-cover-detail mb-4" onerror="this.src='https://via.placeholder.com/300x450'">
                <div class="d-grid gap-3 px-2">
                    <?php if ($sudah_pinjam): ?>
                        <div class="alert alert-info border-2 rounded-4 fw-bold">
                            <i class="bi bi-info-circle-fill"></i> Buku sedang dipinjam
                        </div>
                    <?php elseif ($is_habis): ?>
                        <button class="btn btn-secondary btn-lg disabled py-3" style="border-radius: 12px;">Stok Habis</button>
                    <?php else: ?>
                        <form action="detail_buku.php?id=<?= $id ?>" method="POST" class="d-grid">
                            <input type="hidden" name="id_buku" value="<?= $id ?>">
                            <button type="submit" name="proses_pinjam" class="btn btn-pinjam btn-interactive btn-lg">
                                <i class="bi bi-lightning-fill"></i> Pinjam Sekarang
                            </button>
                        </form>
                    <?php endif; ?>
                    <a href="daftar_buku.php" class="btn btn-back btn-interactive btn-lg">
                        <i class="bi bi-arrow-left-circle"></i> Kembali Ke Katalog
                    </a>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-primary px-3 py-2 rounded-pill"><?= $data['NamaKategori']; ?></span>
                    <span class="badge <?= $is_habis ? 'bg-danger' : 'bg-success' ?> px-3 py-2 rounded-pill"><?= $is_habis ? 'Habis' : 'Tersedia' ?></span>
                </div>
                <h1 class="display-6 fw-800 text-dark"><?= htmlspecialchars($data['Judul']); ?></h1>
                <p class="text-secondary fs-5 mb-4 border-bottom pb-3">Karya <span class="text-primary fw-bold"><?= htmlspecialchars($data['Penulis']); ?></span></p>

                <div class="p-4 bg-light rounded-4 border-2 border-dashed mb-4" style="border: 2px dashed #cbd5e1;">
                    <h6 class="fw-bold text-dark"><i class="bi bi-chat-left-quote-fill me-2 text-primary"></i>Sinopsis</h6>
                    <p class="text-secondary mb-0" style="line-height: 1.8;"><?= nl2br(htmlspecialchars($data['Deskripsi'])); ?></p>
                </div>

                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <div class="spec-box">
                            <small class="text-muted d-block">Penerbit</small>
                            <span class="fw-bold"><?= $data['Penerbit']; ?></span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="spec-box">
                            <small class="text-muted d-block">Tahun</small>
                            <span class="fw-bold"><?= $data['TahunTerbit']; ?></span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="spec-box">
                            <small class="text-muted d-block">Sisa Stok</small>
                            <span class="fw-bold"><?= $stok_tersedia; ?> Buku</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="spec-box">
                            <small class="text-muted d-block">ID Buku</small>
                            <span class="fw-bold">#B-<?= $data['BukuID']; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div> 
    </div>

    <div class="row mt-5 g-4">
        <div class="col-lg-5">
            <div class="main-card mt-0 h-100 shadow-none" style="border-style: solid;">
                <h4 class="fw-bold mb-4 text-center">Beri Penilaian</h4>
                <form action="detail_buku.php?id=<?= $id ?>" method="POST">
                    <div class="d-flex justify-content-center mb-4">
                        <div class="star-rating d-flex flex-row-reverse gap-2">
                            <input type="radio" name="rating" id="star5" value="5" required style="display:none"><label for="star5" class="bi bi-star-fill fs-2 cursor-pointer" style="cursor:pointer"></label>
                            <input type="radio" name="rating" id="star4" value="4" style="display:none"><label for="star4" class="bi bi-star-fill fs-2" style="cursor:pointer"></label>
                            <input type="radio" name="rating" id="star3" value="3" style="display:none"><label for="star3" class="bi bi-star-fill fs-2" style="cursor:pointer"></label>
                            <input type="radio" name="rating" id="star2" value="2" style="display:none"><label for="star2" class="bi bi-star-fill fs-2" style="cursor:pointer"></label>
                            <input type="radio" name="rating" id="star1" value="1" style="display:none"><label for="star1" class="bi bi-star-fill fs-2" style="cursor:pointer"></label>
                        </div>
                    </div>
                    <style>
                        .star-rating label { color: #e2e8f0; }
                        .star-rating label:hover, .star-rating label:hover ~ label,
                        .star-rating input:checked ~ label { color: var(--accent); }
                    </style>
                    <textarea name="ulasan" class="form-control border-2 mb-3 p-3" rows="4" placeholder="Tulis ulasan jujur kamu..." style="border-radius: 15px; background: #f8fafc;" required></textarea>
                    <button type="submit" name="kirim_ulasan" class="btn btn-primary w-100 py-3 fw-bold btn-interactive">Kirim Ulasan</button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="main-card mt-0 h-100 shadow-none">
                <h4 class="fw-bold mb-4">Diskusi Pembaca (<?= mysqli_num_rows($query_ulasan) ?>)</h4>
                <div style="max-height: 500px; overflow-y: auto; padding-right: 10px;">
                    <?php if(mysqli_num_rows($query_ulasan) > 0): ?>
                        <?php while ($row_u = mysqli_fetch_assoc($query_ulasan)): ?>
                            <div class="review-card-custom">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-box">
                                            <?= strtoupper(substr($row_u['Username'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0">@<?= $row_u['Username']; ?></h6>
                                            <div class="mt-1">
                                                <?php 
                                                for($i=1; $i<=5; $i++){
                                                    $class = ($i <= $row_u['Rating']) ? 'star-active' : 'star-muted';
                                                    echo '<i class="bi bi-star-fill '.$class.' me-1" style="font-size: 0.85rem;"></i>';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3 p-3 bg-light rounded-3">
                                    <p class="text-dark mb-0 italic" style="font-size: 0.95rem;">"<?= htmlspecialchars($row_u['Ulasan']); ?>"</p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-chat-left-dots display-4 text-muted"></i>
                            <p class="text-muted mt-3">Jadilah yang pertama mengulas!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($show_success_modal): ?>
<script>
    Swal.fire({
        title: 'Berhasil!',
        text: 'Peminjaman buku "<?= addslashes($data['Judul']); ?>" telah tercatat.',
        icon: 'success',
        confirmButtonText: 'Buka Struk',
        confirmButtonColor: '#2563eb'
    }).then((res) => { if (res.isConfirmed) window.location.replace('detail_pinjaman.php?id=<?= $id_transaksi_baru ?>'); });
</script>
<?php endif; ?>

</body>
</html>