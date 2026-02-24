<?php
session_start();
include "koneksi.php";

$pesan = "";

if(isset($_POST['login'])){
  $username = mysqli_real_escape_string($koneksi, $_POST['username']);
  $password = $_POST['password'];

  $query = mysqli_query($koneksi, "SELECT * FROM users WHERE Username='$username'");
  $data  = mysqli_fetch_assoc($query);

  if($data){
    if(password_verify($password, $data['Password']) || $password === $data['Password']){
      $_SESSION['UserID']   = $data['UserID'];
      $_SESSION['Username'] = $data['Username'];
      $_SESSION['role']     = $data['role'];

      if($data['role'] == 'admin'){
        header("Location: dashboard_admin.php");
      } elseif($data['role'] == 'petugas'){
        header("Location: dashboard_petugas.php");
      } else {
        header("Location: dashboard_peminjam.php");
      }
      exit;
    } else {
      $pesan = "❌ Password salah!";
    }
  } else {
    $pesan = "❌ Username tidak ditemukan!";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Digital Library AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary: #2563eb;
            --accent: #facc15;
            --dark: #000000;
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
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        .login-card {
            background: white;
            padding: 40px;
            border: 4px solid var(--dark);
            border-radius: 30px;
            width: 380px;
            box-shadow: 15px 15px 0px var(--dark);
            transition: all 0.3s ease;
            position: relative;
        }

        .login-card:hover {
            transform: translate(-5px, -5px);
            box-shadow: 20px 20px 0px var(--primary);
        }

        .header-box {
            text-align: center;
            margin-bottom: 30px;
        }

        .icon-circle {
            width: 70px;
            height: 70px;
            background: var(--accent);
            border: 3px solid var(--dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 2rem;
            box-shadow: 4px 4px 0 var(--dark);
        }

        h2 {
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: -1px;
            margin: 0;
        }

        .input-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 700;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            border: 3px solid var(--dark);
            border-radius: 12px;
            box-sizing: border-box;
            font-family: inherit;
            font-weight: 600;
            transition: 0.2s;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            background: #f8fafc;
            transform: scale(1.02);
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
            background: #fee2e2;
            color: #ef4444;
            padding: 10px;
            border: 2px solid #ef4444;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 700;
            font-size: 0.85rem;
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .footer-link {
            text-align: center;
            margin-top: 25px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .footer-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 800;
            border-bottom: 2px solid transparent;
        }

        .footer-link a:hover {
            border-bottom: 2px solid var(--primary);
        }

        /* Dekorasi melayang */
        .deco {
            position: absolute;
            z-index: -1;
            filter: grayscale(1);
            opacity: 0.2;
        }
    </style>
</head>

<body>

<div class="login-card">
    <div class="header-box">
        <div class="icon-circle">
            <i class="bi bi-book-half"></i>
        </div>
        <h2>Library Login</h2>
        <p style="color: #64748b; font-weight: 600; font-size: 0.8rem; margin-top: 5px;">Akses Pusat Literasi AI</p>
    </div>

    <?php if($pesan != ""): ?>
        <div class="pesan"><?= $pesan; ?></div>
    <?php endif; ?>

    <form method="POST" onsubmit="return validasiLogin()">
        <div class="input-group">
            <label>USERNAME</label>
            <input type="text" name="username" id="username" placeholder="Masukkan username..." required>
        </div>

        <div class="input-group">
            <label>PASSWORD</label>
            <input type="password" name="password" id="password" placeholder="••••••••" required>
        </div>

        <button type="submit" name="login">
            MASUK SEKARANG <i class="bi bi-arrow-right-short fs-4"></i>
        </button>
    </form>

    <div class="footer-link">
        Belum punya akun? <a href="register.php">Buat Akun Baru</a>
    </div>
</div>

<script>
function validasiLogin(){
    const u = document.getElementById("username").value;
    const p = document.getElementById("password").value;

    if(u.trim() === "" || p.trim() === ""){
        alert("Jangan dikosongkan ya!");
        return false;
    }
    return true;
}
</script>

</body>
</html>