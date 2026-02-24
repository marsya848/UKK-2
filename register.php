<?php
include "koneksi.php";

$pesan = "";

if(isset($_POST['daftar'])){
  $username = mysqli_real_escape_string($koneksi, $_POST['username']);
  $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $alamat   = mysqli_real_escape_string($koneksi, $_POST['alamat']);
  $role     = "peminjam"; 

  $stmt_cek = $koneksi->prepare("SELECT Username FROM users WHERE Username = ?");
  $stmt_cek->bind_param("s", $username);
  $stmt_cek->execute();
  $result_cek = $stmt_cek->get_result();

  if($result_cek->num_rows > 0){
    $pesan = "❌ Username sudah dipakai!";
  } else {
    $stmt_ins = $koneksi->prepare("INSERT INTO users (Username, Password, Email, NamaLengkap, Alamat, role) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt_ins->bind_param("ssssss", $username, $password, $email, $nama, $alamat, $role);
    
    if($stmt_ins->execute()){
      $pesan = "✅ Registrasi berhasil! Silakan login.";
    } else {
      $pesan = "❌ Gagal daftar: " . $koneksi->error;
    }
    $stmt_ins->close();
  }
  $stmt_cek->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Digital Library AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary: #2563eb; /* Biru */
            --accent: #facc15;  /* Kuning */
            --dark: #000000;    /* Hitam */
            --bg: #f0f4f8;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg);
            background-image: 
                radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(250, 204, 21, 0.1) 0px, transparent 50%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .reg-card {
            background: white;
            padding: 40px;
            border: 4px solid var(--dark);
            border-radius: 30px;
            width: 100%;
            max-width: 400px;
            box-shadow: 15px 15px 0px var(--dark);
            transition: all 0.3s ease;
        }

        .reg-card:hover {
            transform: translate(-5px, -5px);
            box-shadow: 20px 20px 0px var(--primary);
        }

        .header-box {
            text-align: center;
            margin-bottom: 25px;
        }

        .icon-circle {
            width: 60px;
            height: 60px;
            background: var(--accent);
            border: 3px solid var(--dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 1.5rem;
            box-shadow: 4px 4px 0 var(--dark);
        }

        h2 {
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: -1px;
            margin: 0;
        }

        .input-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 5px;
            font-size: 0.8rem;
        }

        input, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 3px solid var(--dark);
            border-radius: 12px;
            box-sizing: border-box;
            font-family: inherit;
            font-weight: 600;
            transition: 0.2s;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: #f8fafc;
            transform: scale(1.02);
        }

        textarea {
            height: 70px;
            resize: none;
        }

        button {
            width: 100%;
            padding: 15px;
            background: var(--dark);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 800;
            cursor: pointer;
            text-transform: uppercase;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }

        button:hover {
            background: var(--primary);
            box-shadow: 0 5px 0 var(--dark);
            transform: translateY(-3px);
        }

        button:active {
            transform: translateY(0);
            box-shadow: none;
        }

        .pesan {
            padding: 10px;
            border: 3px solid var(--dark);
            border-radius: 12px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .success { background: #dcfce7; color: #166534; border-color: var(--dark); }
        .error { background: #fee2e2; color: #ef4444; border-color: var(--dark); }

        .footer-link {
            text-align: center;
            margin-top: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .footer-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 800;
        }
    </style>
</head>
<body>

<div class="reg-card">
    <div class="header-box">
        <div class="icon-circle">
            <i class="bi bi-person-plus-fill"></i>
        </div>
        <h2>Join Member</h2>
    </div>

    <?php if($pesan != ""): ?>
        <div class="pesan <?= (strpos($pesan, '✅') !== false) ? 'success' : 'error' ?>">
            <?= $pesan; ?>
        </div>
    <?php endif; ?>

    <form method="POST" onsubmit="return validasiForm()">
        <div class="input-group">
            <label>USERNAME</label>
            <input type="text" name="username" id="username" placeholder="Min. 4 karakter" required>
        </div>

        <div class="input-group">
            <label>EMAIL</label>
            <input type="email" name="email" placeholder="email@contoh.com" required>
        </div>

        <div class="input-group">
            <label>PASSWORD</label>
            <input type="password" name="password" id="password" placeholder="Min. 6 karakter" required>
        </div>

        <div class="input-group">
            <label>NAMA LENGKAP</label>
            <input type="text" name="nama" placeholder="Nama lengkap" required>
        </div>

        <div class="input-group">
            <label>ALAMAT</label>
            <textarea name="alamat" placeholder="Alamat lengkap..."></textarea>
        </div>

        <button type="submit" name="daftar">
            DAFTAR SEKARANG <i class="bi bi-rocket-takeoff-fill"></i>
        </button>
    </form>

    <div class="footer-link">
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </div>
</div>

<script>
function validasiForm(){
    const u = document.getElementById("username").value;
    const p = document.getElementById("password").value;
    if(u.length < 4) { alert("Username min 4 karakter!"); return false; }
    if(p.length < 6) { alert("Password min 6 karakter!"); return false; }
    return true;
}
</script>

</body>
</html>