-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Feb 2026 pada 06.25
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `digitallibrary`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `BukuID` int(11) NOT NULL,
  `Judul` varchar(255) NOT NULL,
  `Penulis` varchar(255) DEFAULT NULL,
  `Penerbit` varchar(255) DEFAULT NULL,
  `Stok` int(11) DEFAULT 0,
  `TahunTerbit` int(11) DEFAULT NULL,
  `Deskripsi` text DEFAULT NULL,
  `Cover` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`BukuID`, `Judul`, `Penulis`, `Penerbit`, `Stok`, `TahunTerbit`, `Deskripsi`, `Cover`) VALUES
(3, 'Siksa Neraka', 'MB. Rahimsyah', 'CV. Pustaka Jayaa', 1, 202900, 'buku ini khsusu orang-orang yang berdosa suka bohong dan minim attitud', '1770979762_buku_siksa_neraka.jfif'),
(4, 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 0, 2005, 'Kisah inspiratif perjuangan anak-anak Belitung dalam meraih pendidikan.', '1771508136.jpg'),
(5, 'Laut Bercerita', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia (KPG)', 2, 2017, 'Menceritakan kisah pilu dan heroik sekelompok aktivis mahasiswa di tahun 1998. Melalui tokoh Biru Laut, pembaca diajak merasakan ketegangan masa prapemilu, penyiksaan di ruang interogasi, hingga kehilangan yang tak berujung bagi keluarga yang ditinggalkan.', '1771816154.jfif'),
(6, 'Filosofi Teras', 'Henry Manampiring', 'Penerbit Buku Kompas', 2, 2018, 'Buku ini memperkenalkan ajaran Stoisisme, filsafat Yunani-Romawi kuno yang diajarkan dengan gaya bahasa modern. Pembaca akan belajar cara menjaga ketenangan mental dengan membedakan hal-hal yang bisa kita kendalikan dan mana yang tidak.', '1771816303.jfif'),
(7, 'Bumi', 'Tere Liye', 'Gramedia Pustaka Utama', 2, 2014, 'Petualangan Raib, seorang remaja perempuan yang bisa menghilang, di dunia paralel. Bersama Seli dan Ali, mereka terseret ke dalam dunia yang penuh dengan teknologi canggih dan kekuatan luar biasa untuk menjaga keseimbangan antar dunia.', '1771816439.jfif'),
(8, 'Atomic Habits', 'James Clear', 'Gramedia Pustaka Utama', 2, 2019, 'Panduan praktis tentang bagaimana cara mematahkan kebiasaan buruk dan membangun kebiasaan baik melalui sistem \"perubahan 1% setiap hari\". Perubahan besar datang dari keputusan-keputusan kecil yang dilakukan secara konsisten.', '1771816588.jfif'),
(9, 'The Fourth Industrial Revolution', 'Klaus Schwab', 'Gramedia Pustaka Utama', 0, 2019, 'Buku ini menjelaskan tentang revolusi industri keempat yang sedang kita alami, di mana teknologi seperti AI, robotika, dan Internet of Things (IoT) mengubah cara kita hidup, bekerja, dan berhubungan satu sama lain.', '1771817862.jpg'),
(10, 'Deep Work', 'Cal Newport', 'Alvabet', 2, 2018, 'Di dunia yang penuh dengan gangguan teknologi digital, buku ini mengajarkan metode untuk fokus secara mendalam (deep work) agar kita bisa menguasai informasi rumit dan menghasilkan hasil kerja yang lebih baik dalam waktu lebih singkat.', '1771818031.webp');

-- --------------------------------------------------------

--
-- Struktur dari tabel `favorit_buku`
--

CREATE TABLE `favorit_buku` (
  `FavoritID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `BukuID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `favorit_buku`
--

INSERT INTO `favorit_buku` (`FavoritID`, `UserID`, `BukuID`) VALUES
(1, 1, 3),
(3, 7, 4),
(9, 1, 4),
(11, 8, 4),
(12, 8, 3),
(13, 1, 9),
(14, 1, 7),
(16, 1, 8),
(17, 1, 5),
(19, 7, 9);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategoribuku`
--

CREATE TABLE `kategoribuku` (
  `KategoriID` int(11) NOT NULL,
  `NamaKategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategoribuku`
--

INSERT INTO `kategoribuku` (`KategoriID`, `NamaKategori`) VALUES
(1, 'Novel'),
(2, 'Komik'),
(3, 'Pendidikan'),
(4, 'Teknologi'),
(5, 'Sejarah'),
(6, 'Agama'),
(7, 'horor');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategoribuku_relasi`
--

CREATE TABLE `kategoribuku_relasi` (
  `KategoriBukuID` int(11) NOT NULL,
  `BukuID` int(11) NOT NULL,
  `KategoriID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategoribuku_relasi`
--

INSERT INTO `kategoribuku_relasi` (`KategoriBukuID`, `BukuID`, `KategoriID`) VALUES
(3, 3, 6),
(4, 4, 1),
(5, 5, 5),
(6, 6, 3),
(7, 7, 1),
(8, 8, 3),
(9, 9, 4),
(10, 10, 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `PeminjamanID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `BukuID` int(11) NOT NULL,
  `TanggalPeminjaman` date NOT NULL,
  `TanggalPengembalian` date DEFAULT NULL,
  `StatusPeminjaman` enum('dipinjam','dikembalikan','terlambat') NOT NULL DEFAULT 'dipinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`PeminjamanID`, `UserID`, `BukuID`, `TanggalPeminjaman`, `TanggalPengembalian`, `StatusPeminjaman`) VALUES
(1, 4, 3, '2026-02-22', '2026-03-01', 'dikembalikan'),
(2, 4, 4, '2026-02-22', '2026-03-01', 'dikembalikan'),
(3, 4, 4, '2026-02-22', '2026-03-01', 'dikembalikan'),
(4, 4, 3, '2026-02-22', '2026-03-01', 'dikembalikan'),
(5, 4, 4, '2026-02-22', '2026-03-01', 'dikembalikan'),
(6, 4, 3, '2026-02-22', '2026-03-01', 'dikembalikan'),
(7, 4, 4, '2026-02-22', '2026-03-01', 'dikembalikan'),
(8, 4, 3, '2026-02-22', '2026-03-01', 'dikembalikan'),
(9, 4, 4, '2026-02-22', '2026-03-01', 'dikembalikan'),
(10, 1, 4, '2026-02-22', '2026-03-01', 'dikembalikan'),
(14, 1, 3, '2026-02-22', '2026-03-01', 'dikembalikan'),
(20, 1, 4, '2026-02-22', '2026-03-01', 'dikembalikan'),
(21, 7, 4, '2026-02-22', '2026-03-01', 'dipinjam'),
(22, 1, 3, '2026-02-19', '2026-03-01', 'dipinjam'),
(23, 6, 4, '2026-02-23', '2026-03-03', 'dipinjam'),
(24, 1, 9, '2026-02-23', '2026-03-02', 'dipinjam'),
(25, 7, 9, '2026-02-24', '2026-03-03', 'dipinjam');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ulasanbuku`
--

CREATE TABLE `ulasanbuku` (
  `UlasanID` int(11) NOT NULL,
  `UserID` int(11) NOT NULL,
  `BukuID` int(11) NOT NULL,
  `Ulasan` text NOT NULL,
  `Rating` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ulasanbuku`
--

INSERT INTO `ulasanbuku` (`UlasanID`, `UserID`, `BukuID`, `Ulasan`, `Rating`) VALUES
(1, 1, 3, 'bukunya bisa buat saya tobat', 5),
(2, 4, 3, 'bukunya bikin saya nangiss ngerii', 4),
(3, 4, 4, 'ini bagus rekomended', 5),
(4, 1, 4, 'rekomended bangettt', 5),
(5, 7, 4, 'waah aku suka ukunyaa', 4),
(6, 7, 9, 'waah sangat bagus', 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `UserID` int(11) NOT NULL,
  `Username` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Email` varchar(255) DEFAULT NULL,
  `NamaLengkap` varchar(255) DEFAULT NULL,
  `Alamat` text DEFAULT NULL,
  `role` enum('admin','petugas','peminjam') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`UserID`, `Username`, `Password`, `Email`, `NamaLengkap`, `Alamat`, `role`) VALUES
(1, 'marsya', '$2y$10$TAGuYnzkCaOrSq9jNykZZu/gFIlLwn91e32AzFINTJgTrVd5KIYum', 'marsya@gmail.com', 'marsya maulani s.', 'jl urip sumoharjo ', 'peminjam'),
(4, 'admin', 'admin123', 'admin@perpus.com', 'Administrator', 'Kantor Pusat', 'admin'),
(5, 'petugas', '$2y$10$v.NxDW2CYHvgQuPX91bUZ.KtSHZ2dSo5xyGQAsUssSF9bZp6kom9.', 'petugas@gmail.com', 'petugas perpustakaan', 'kantor pusat perpustakaan', 'petugas'),
(6, 'tania', '$2y$10$bKaKjy.Gr55ngvhY1cKgmu/okzIY/y1Mj9oH0VfEqSgB2T.LC/hRe', 'tania@gamil.com', 'tania zahra', 'jl urip sumoharjo lr 2 no 14', 'peminjam'),
(7, 'fania', '$2y$10$DTxmXKx4waGGAjt4Um2VkO6RCH8D1ZyvW3echttitVbyPe5v6T2N6', 'fania@gamil.com', 'fania zahra', 'jl ada ajaa', 'peminjam'),
(8, 'rory', '$2y$10$akkDIP/PYfVl4TUuSmh5Duhoq.XD0JmlhyVyYGgDMuniUuiNY78q.', 'rory@gamil.com', 'roryryy', 'jl mana ajaa', 'peminjam');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`BukuID`);

--
-- Indeks untuk tabel `favorit_buku`
--
ALTER TABLE `favorit_buku`
  ADD PRIMARY KEY (`FavoritID`),
  ADD KEY `BukuID` (`BukuID`);

--
-- Indeks untuk tabel `kategoribuku`
--
ALTER TABLE `kategoribuku`
  ADD PRIMARY KEY (`KategoriID`);

--
-- Indeks untuk tabel `kategoribuku_relasi`
--
ALTER TABLE `kategoribuku_relasi`
  ADD PRIMARY KEY (`KategoriBukuID`),
  ADD KEY `BukuID` (`BukuID`),
  ADD KEY `KategoriID` (`KategoriID`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`PeminjamanID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `BukuID` (`BukuID`);

--
-- Indeks untuk tabel `ulasanbuku`
--
ALTER TABLE `ulasanbuku`
  ADD PRIMARY KEY (`UlasanID`),
  ADD KEY `UserID` (`UserID`),
  ADD KEY `BukuID` (`BukuID`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `BukuID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `favorit_buku`
--
ALTER TABLE `favorit_buku`
  MODIFY `FavoritID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `kategoribuku`
--
ALTER TABLE `kategoribuku`
  MODIFY `KategoriID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `kategoribuku_relasi`
--
ALTER TABLE `kategoribuku_relasi`
  MODIFY `KategoriBukuID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `PeminjamanID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `ulasanbuku`
--
ALTER TABLE `ulasanbuku`
  MODIFY `UlasanID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `UserID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `favorit_buku`
--
ALTER TABLE `favorit_buku`
  ADD CONSTRAINT `favorit_buku_ibfk_1` FOREIGN KEY (`BukuID`) REFERENCES `buku` (`BukuID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kategoribuku_relasi`
--
ALTER TABLE `kategoribuku_relasi`
  ADD CONSTRAINT `kategoribuku_relasi_ibfk_1` FOREIGN KEY (`BukuID`) REFERENCES `buku` (`BukuID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `kategoribuku_relasi_ibfk_2` FOREIGN KEY (`KategoriID`) REFERENCES `kategoribuku` (`KategoriID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `peminjaman_ibfk_2` FOREIGN KEY (`BukuID`) REFERENCES `buku` (`BukuID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `ulasanbuku`
--
ALTER TABLE `ulasanbuku`
  ADD CONSTRAINT `ulasanbuku_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`) ON DELETE CASCADE,
  ADD CONSTRAINT `ulasanbuku_ibfk_2` FOREIGN KEY (`BukuID`) REFERENCES `buku` (`BukuID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
