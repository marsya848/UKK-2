<?php
session_start();
// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "digitallibrary";
$koneksi = mysqli_connect($host, $user, $pass, $db);

// --- LOGIKA AI ASLI (TIDAK DIUBAH) ---
$dataUser = [
    'nama' => 'Pengguna',
    'buku_terakhir' => null,
    'rekomendasi_list' => [],
    'aktivitas_hari_ini' => 'Sepertinya belum ada aktivitas peminjaman yang tercatat untuk hari ini.'
];

if (isset($_SESSION['UserID'])) {
    $userID = $_SESSION['UserID'];
    $qUser = mysqli_query($koneksi, "SELECT NamaLengkap FROM users WHERE UserID = '$userID'");
    if($d = mysqli_fetch_assoc($qUser)) $dataUser['nama'] = $d['NamaLengkap'];
    $qLast = mysqli_query($koneksi, "SELECT Judul FROM peminjaman JOIN buku ON peminjaman.BukuID = buku.BukuID WHERE UserID = '$userID' ORDER BY TanggalPeminjaman DESC LIMIT 1");
    if($d = mysqli_fetch_assoc($qLast)) $dataUser['buku_terakhir'] = $d['Judul'];
    $qAll = mysqli_query($koneksi, "SELECT Judul FROM buku WHERE Judul != '".$dataUser['buku_terakhir']."' ORDER BY RAND() LIMIT 10");
    while($r = mysqli_fetch_assoc($qAll)) { $dataUser['rekomendasi_list'][] = $r['Judul']; }
    $today = date('Y-m-d');
    $qAct = mysqli_query($koneksi, "SELECT buku.Judul FROM peminjaman JOIN buku ON peminjaman.BukuID = buku.BukuID WHERE UserID = '$userID' AND TanggalPeminjaman = '$today'");
    if(mysqli_num_rows($qAct) > 0) {
        $listBuku = [];
        while($act = mysqli_fetch_assoc($qAct)) { $listBuku[] = $act['Judul']; }
        $dataUser['aktivitas_hari_ini'] = "Hari ini kamu sudah meminjam buku: " . implode(", ", $listBuku) . ". Selamat membaca!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium AI Library Assistant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary: #2563eb;
            --accent: #facc15;
            --dark: #000000;
            --white: #ffffff;
            --soft-bg: #f8fafc;
        }

        body { 
            background-color: var(--soft-bg); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--dark);
            overflow-x: hidden;
            margin: 0;
        }

        /* --- HERO BANNER: DIPERBAIKI POSISI & PADDING --- */
        .hero-banner {
            background: var(--primary);
            color: white;
            padding: 140px 0 100px 0; /* Menambah padding atas agar tidak tertutup navbar */
            border-bottom: 8px solid var(--dark);
            box-shadow: 0 15px 0 var(--accent);
            text-align: center;
        }

        .hero-banner h1 {
            font-weight: 800;
            font-size: clamp(2.5rem, 8vw, 4.5rem);
            text-transform: uppercase;
            margin-bottom: 10px;
            animation: fadeInDown 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        /* --- MAIN CONTENT SPACER: MENURUNKAN CARD --- */
        .main-content {
            margin-top: 80px; /* Jarak aman agar card tidak terlalu "naik" */
            padding-bottom: 100px;
        }

        /* --- NEO-BRUTALISM CARDS --- */
        .neo-card {
            background: var(--white);
            border: 4px solid var(--dark);
            border-radius: 28px;
            padding: 30px;
            height: 100%;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 10px 10px 0 var(--dark);
            opacity: 0;
            transform: translateY(40px);
            animation: fadeInUp 0.6s forwards;
        }

        .neo-card:hover {
            transform: translate(-6px, -12px); /* Gerakan hover lebih dinamis */
            box-shadow: 16px 20px 0 var(--primary);
        }

        .icon-box {
            width: 70px; height: 70px;
            background: var(--accent);
            border: 4px solid var(--dark);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; margin-bottom: 25px;
            box-shadow: 4px 4px 0 var(--dark);
        }

        .btn-trigger {
            background: var(--dark);
            color: white;
            border: 3px solid var(--dark);
            padding: 12px 24px;
            border-radius: 16px;
            font-weight: 800;
            width: 100%;
            text-transform: uppercase;
            transition: 0.3s;
            margin-top: 15px;
        }

        .btn-trigger:hover {
            background: var(--primary);
            transform: scale(1.02);
        }

        /* --- AI WINDOW & LAUNCHER --- */
        .ai-launcher {
            position: fixed; bottom: 30px; right: 30px;
            width: 80px; height: 80px;
            background: var(--accent);
            border: 5px solid var(--dark);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.5rem; cursor: pointer;
            z-index: 1000;
            box-shadow: 8px 8px 0 var(--primary);
            animation: float 3s ease-in-out infinite;
        }

        .ai-window {
            position: fixed;
            bottom: 120px; right: 30px;
            width: 400px; height: 580px;
            background: var(--white);
            border: 5px solid var(--dark);
            border-radius: 35px;
            display: none;
            flex-direction: column;
            z-index: 1001;
            box-shadow: 20px 20px 0 rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .ai-header { background: var(--dark); color: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
        .chat-container { flex: 1; padding: 20px; overflow-y: auto; background: #f1f5f9; display: flex; flex-direction: column; gap: 15px; }
        
        .bubble { max-width: 85%; padding: 12px 16px; border: 3px solid var(--dark); font-weight: 600; font-size: 0.9rem; }
        .bubble-ai { background: white; border-radius: 20px 20px 20px 0; align-self: flex-start; box-shadow: 4px 4px 0 var(--accent); }
        .bubble-user { background: var(--accent); border-radius: 20px 20px 0 20px; align-self: flex-end; box-shadow: 4px 4px 0 var(--primary); }

        /* --- KEYFRAMES --- */
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
        @keyframes fadeInDown { from { opacity: 0; transform: translateY(-50px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<?php include('navbar_peminjam.php'); ?>

<section class="hero-banner">
    <div class="container">
        <h1>DIGITAL LIBRARY AI</h1>
        <p class="fs-4 fw-600">Selamat datang kembali, <?= explode(' ', $dataUser['nama'])[0] ?>! ✨</p>
    </div>
</section>

<div class="container main-content">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="neo-card" style="animation-delay: 0.1s;">
                <div class="icon-box"><i class="bi bi-person-circle"></i></div>
                <h3 class="fw-800">MY IDENTITY</h3>
                <p class="text-secondary">Kelola profil dan pantau status keanggotaan perpustakaan Anda.</p>
                <button class="btn-trigger" onclick="openAndAsk('Siapa saya?')">LIHAT PROFIL</button>
            </div>
        </div>
        <div class="col-md-4">
            <div class="neo-card" style="animation-delay: 0.2s;">
                <div class="icon-box" style="background: #4ade80;"><i class="bi bi-clock-history"></i></div>
                <h3 class="fw-800">LOG TRACKER</h3>
                <p class="text-secondary">Riwayat peminjaman buku yang Anda lakukan hari ini secara mendetail.</p>
                <button class="btn-trigger" onclick="openAndAsk('Apa aktivitasku hari ini?')">LIHAT LOG</button>
            </div>
        </div>
        <div class="col-md-4">
            <div class="neo-card" style="animation-delay: 0.3s;">
                <div class="icon-box" style="background: #60a5fa;"><i class="bi bi-lightbulb-fill"></i></div>
                <h3 class="fw-800">SMART PICK</h3>
                <p class="text-secondary">Biarkan AI kami mencarikan buku terbaik berdasarkan minat Anda.</p>
                <button class="btn-trigger" onclick="openAndAsk('Berikan rekomendasi buku')">REKOMENDASI</button>
            </div>
        </div>
    </div>

    <div class="row mt-5 g-4">
        <div class="col-md-6">
            <div class="neo-card" style="box-shadow: 10px 10px 0 var(--primary); animation-delay: 0.4s;">
                <h4 class="fw-800">📖 PANDUAN PINJAM</h4>
                <p class="mt-3 fw-600">Cari buku di katalog, klik pinjam, dan ambil di rak yang tersedia. Pastikan Anda mengembalikan tepat waktu!</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="neo-card" style="box-shadow: 10px 10px 0 #ef4444; animation-delay: 0.5s;">
                <h4 class="fw-800 text-danger">⚠️ PERATURAN DENDA</h4>
                <p class="mt-3 fw-600">Denda keterlambatan adalah <b>Rp 1.000 / hari</b>. Harap kembalikan buku sebelum jatuh tempo.</p>
            </div>
        </div>
    </div>
</div>

<div class="ai-launcher shadow-lg" onclick="toggleAI()">
    <i class="bi bi-robot"></i>
</div>

<div class="ai-window" id="aiWindow">
    <div class="ai-header">
        <span class="fw-800">LIBRARY AI CORE</span>
        <i class="bi bi-x-circle-fill fs-5" style="cursor:pointer" onclick="toggleAI()"></i>
    </div>
    <div class="chat-container" id="chatContainer">
        <div class="bubble bubble-ai">Halo <b><?= $dataUser['nama'] ?></b>! Ada yang bisa saya bantu?</div>
    </div>
    <div class="p-3 border-top border-4 border-dark">
        <div class="input-group">
            <input type="text" id="userInput" class="form-control border-3 border-dark fw-700" placeholder="Tanya sesuatu..." onkeypress="handleKey(event)">
            <button class="btn btn-dark" onclick="sendMsg()"><i class="bi bi-send"></i></button>
        </div>
    </div>
</div>

<div id="aiOverlay" onclick="toggleAI()" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.3); backdrop-filter:blur(4px); display:none; z-index:999;"></div>

<script>
    // Script tetap sama dengan logika sebelumnya
    const userData = {
        nama: "<?= $dataUser['nama'] ?>",
        rekomendasi: <?= json_encode($dataUser['rekomendasi_list']) ?>,
        aktivitas: "<?= $dataUser['aktivitas_hari_ini'] ?>",
        recIndex: 0,
        waiting: false
    };

    function toggleAI() {
        const ai = document.getElementById('aiWindow');
        const ov = document.getElementById('aiOverlay');
        const show = ai.style.display === 'flex';
        ai.style.display = show ? 'none' : 'flex';
        ov.style.display = show ? 'none' : 'block';
    }

    function openAndAsk(q) {
        if (document.getElementById('aiWindow').style.display !== 'flex') toggleAI();
        processRequest(q);
    }

    function handleKey(e) { if (e.key === 'Enter') sendMsg(); }

    function sendMsg() {
        const input = document.getElementById('userInput');
        if (!input.value.trim()) return;
        processRequest(input.value);
        input.value = "";
    }

    function processRequest(text) {
        appendBubble('user', text);
        setTimeout(() => {
            appendBubble('ai', getAIResponse(text.toLowerCase()));
        }, 600);
    }

    function appendBubble(sender, text) {
        const c = document.getElementById('chatContainer');
        const d = document.createElement('div');
        d.className = `bubble bubble-${sender}`;
        d.innerHTML = text;
        c.appendChild(d);
        c.scrollTop = c.scrollHeight;
    }

    function getAIResponse(query) {
        if (query.includes('siapa saya')) return `Anda adalah <b>${userData.nama}</b>.`;
        if (query.includes('aktivitas')) return userData.aktivitas;
        if (query.includes('rekomendasi')) return `Coba baca: <b>${userData.rekomendasi[0] || 'Buku Populer'}</b>.`;
        return "Saya siap membantu! Coba tanya tentang rekomendasi atau profil Anda.";
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>