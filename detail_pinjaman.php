<?php
session_start();
include "koneksi.php";

// Ambil ID Peminjaman dari URL
if (!isset($_GET['id'])) {
    header("Location: daftar_buku.php");
    exit;
}

$idPeminjaman = (int)$_GET['id'];

// Query JOIN untuk mendapatkan data Lengkap
$sql = "SELECT p.*, b.Judul, b.Cover, u.NamaLengkap, u.Username 
        FROM peminjaman p 
        JOIN buku b ON p.BukuID = b.BukuID 
        JOIN users u ON p.UserID = u.UserID 
        WHERE p.PeminjamanID = '$idPeminjaman'";

$result = mysqli_query($koneksi, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data transaksi tidak ditemukan.");
}

// Logika warna status
$status = $data['StatusPeminjaman'];
$status_class = ($status == 'dipinjam') ? "bg-warning text-dark" : (($status == 'terlambat') ? "bg-danger text-white" : "bg-success text-white");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pinjam - <?= htmlspecialchars($data['Judul']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .receipt-card { max-width: 550px; margin: 40px auto; background: #fff; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); border: none; overflow: hidden; }
        .receipt-header { background: #2b6cb0; color: white; padding: 25px; text-align: center; border-bottom: 5px solid #1a4e8a; }
        .receipt-body { padding: 30px; }
        .status-pill { padding: 6px 15px; border-radius: 50px; font-weight: bold; font-size: 0.75rem; text-transform: uppercase; }
        .info-label { color: #888; font-size: 0.75rem; font-weight: 600; margin-bottom: 2px; }
        .info-value { font-weight: 600; color: #333; margin-bottom: 12px; }
        .book-section { background: #f8fafc; padding: 15px; border-radius: 12px; display: flex; align-items: center; border: 1px solid #edf2f7; }
        .line-divider { border-top: 2px dashed #dee2e6; margin: 20px 0; }
        
        /* Area Tanda Tangan - DISEMBUNYIKAN DI LAYAR */
        .signature-wrapper { 
            display: none; 
            margin-top: 50px; 
            justify-content: space-between; 
        }
        .signature-box { text-align: center; width: 40%; }
        .signature-line { margin-top: 70px; border-top: 1.5px solid #333; font-weight: bold; padding-top: 5px; font-size: 0.9rem; }

        @media print {
            body { background-color: white; padding: 0; margin: 0; }
            .no-print { display: none !important; }
            .receipt-card { box-shadow: none; border: 1px solid #eee; margin: 0 auto; width: 100%; max-width: 100%; }
            .receipt-header { background: #2b6cb0 !important; color: #fff !important; -webkit-print-color-adjust: exact; }
            
            /* Tampilkan Tanda Tangan saat diprint */
            .signature-wrapper { display: flex !important; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="receipt-card">
        <div class="receipt-header">
            <h4 class="mb-0 fw-bold">STRUK PEMINJAMAN RESMI</h4>
            <small>Digital Library System - Bukti Sah</small>
        </div>
        
        <div class="receipt-body">
            <div class="row mb-3">
                <div class="col-7">
                    <div class="info-label">ID TRANSAKSI</div>
                    <div class="info-value">#TRX-<?= str_pad($data['PeminjamanID'], 5, '0', STR_PAD_LEFT) ?></div>
                    
                    <div class="info-label">NAMA PEMINJAM</div>
                    <div class="info-value"><?= htmlspecialchars($data['NamaLengkap']) ?></div>
                </div>
                <div class="col-5 text-end">
                    <div class="info-label">STATUS</div>
                    <span class="status-pill <?= $status_class ?>"><?= strtoupper($status) ?></span>
                </div>
            </div>

            <div class="book-section mb-3">
                <img src="uploads/<?= $data['Cover'] ?>" width="50" height="70" class="rounded shadow-sm me-3" style="object-fit: cover;" onerror="this.src='https://via.placeholder.com/50x70'">
                <div>
                    <div class="info-label mb-0" style="font-size: 0.7rem;">JUDUL BUKU</div>
                    <div class="fw-bold" style="color: #2b6cb0;"><?= htmlspecialchars($data['Judul']) ?></div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-6 border-end">
                    <div class="info-label">TANGGAL PINJAM</div>
                    <div class="info-value"><?= date('d/m/Y', strtotime($data['TanggalPeminjaman'])) ?></div>
                </div>
                <div class="col-6 text-end">
                    <div class="info-label text-danger">BATAS KEMBALI</div>
                    <div class="info-value text-danger fw-bold"><?= date('d/m/Y', strtotime($data['TanggalPengembalian'])) ?></div>
                </div>
            </div>

            <div class="line-divider"></div>

            <div class="signature-wrapper">
                <div class="signature-box">
                    <p class="mb-0">Administrator</p>
                    <div class="signature-line">( ............................ )</div>
                </div>
                <div class="signature-box">
                    <p class="mb-0">Peminjam</p>
                    <div class="signature-line"><?= htmlspecialchars($data['NamaLengkap']) ?></div>
                </div>
            </div>

            <div class="alert alert-info small mt-4 mb-0 no-print" style="font-size: 0.75rem;">
                <strong>Catatan:</strong> Silakan cetak bukti ini dan bawa ke perpustakaan untuk divalidasi oleh Administrator.
            </div>

            <div class="d-grid gap-2 mt-4 no-print">
                <button class="btn btn-primary fw-bold py-2 shadow" onclick="window.print()">
                    🖨️ Cetak Bukti Pinjam
                </button>
                <a href="daftar_buku.php" class="btn btn-outline-secondary btn-sm">Kembali</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>