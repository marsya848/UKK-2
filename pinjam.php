<?php
session_start();
include "koneksi.php";

// Pastikan user sudah login
if (!isset($_SESSION['UserID'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='login.php';</script>";
    exit;
}

$userID = $_SESSION['UserID'];

if (isset($_POST['pinjam'])) {
    $bukuID = (int)$_POST['BukuID'];
    $tgl_pinjam = date('Y-m-d');
    
    // Set otomatis batas pengembalian 20 hari dari sekarang
    $tgl_kembali_otomatis = date('Y-m-d', strtotime($tgl_pinjam . ' + 20 days'));

    // --- 1. VALIDASI: Cek stok buku tersedia atau tidak ---
    $query_stok = mysqli_query($koneksi, "SELECT Stok FROM buku WHERE BukuID = '$bukuID'");
    $data_buku = mysqli_fetch_assoc($query_stok);

    if (!$data_buku || $data_buku['Stok'] <= 0) {
        echo "<script>alert('Maaf, stok buku ini sudah habis!'); window.location='index.php';</script>";
        exit;
    }

    // --- 2. VALIDASI: Cek apakah user sedang meminjam buku yang sama & belum kembali ---
    $cek = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE UserID='$userID' AND BukuID='$bukuID' AND StatusPeminjaman='dipinjam'");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Buku ini masih dalam daftar pinjaman kamu!'); window.location='index.php';</script>";
        exit;
    }

    // --- 3. PROSES: Insert ke tabel peminjaman ---
    $query_pinjam = "INSERT INTO peminjaman (UserID, BukuID, TanggalPeminjaman, TanggalPengembalian, StatusPeminjaman) 
                     VALUES ('$userID', '$bukuID', '$tgl_pinjam', '$tgl_kembali_otomatis', 'dipinjam')";
    
    if (mysqli_query($koneksi, $query_pinjam)) {
        $lastID = mysqli_insert_id($koneksi); 

        // --- 4. UPDATE: Kurangi stok buku di tabel buku ---
        mysqli_query($koneksi, "UPDATE buku SET Stok = Stok - 1 WHERE BukuID = '$bukuID'");

        echo "<script>alert('Berhasil meminjam! Stok buku telah dikurangi.'); window.location='detail_pinjaman.php?id=$lastID';</script>";
    } else {
        echo "Gagal memproses pinjaman: " . mysqli_error($koneksi);
    }
}
?>