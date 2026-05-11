<?php
session_start();

// Simpan nama untuk ditampilkan di halaman logout
$nama = $_SESSION['nama'] ?? 'Pengguna';

// Hapus semua data session
$_SESSION = [];

// Hapus cookie session dari browser
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Hancurkan session
session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="refresh" content="4;url=login.php">
    <title>Logout — SMK RPL</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #0a0e1a;
            color: #e2e8f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.12;
            pointer-events: none;
        }
        .b1 { width:400px; height:400px; background:#ef4444; top:-100px; right:-80px; }
        .b2 { width:300px; height:300px; background:#4f46e5; bottom:-80px; left:-60px; }

        body::before {
            content:'';
            position:fixed; inset:0;
            background-image:
                linear-gradient(rgba(239,68,68,0.03) 1px,transparent 1px),
                linear-gradient(90deg,rgba(239,68,68,0.03) 1px,transparent 1px);
            background-size:40px 40px;
            pointer-events:none;
        }

        .card {
            position:relative; z-index:10;
            background:#111827;
            border:1px solid #1e2d45;
            border-radius:24px;
            padding:48px 40px;
            text-align:center;
            max-width:400px; width:90%;
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
            animation: popIn 0.5s cubic-bezier(.34,1.56,.64,1) both;
        }
        @keyframes popIn {
            from { opacity:0; transform:scale(0.8); }
            to   { opacity:1; transform:scale(1); }
        }

        .icon-wrap {
            width:80px; height:80px;
            background:rgba(239,68,68,0.12);
            border:2px solid rgba(239,68,68,0.25);
            border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            font-size:36px;
            margin:0 auto 24px;
            animation: pulse 2s ease infinite;
        }
        @keyframes pulse {
            0%,100% { box-shadow:0 0 0 0 rgba(239,68,68,0.3); }
            50%      { box-shadow:0 0 0 12px rgba(239,68,68,0); }
        }

        h1 {
            font-family:'Syne',sans-serif;
            font-size:1.6rem; font-weight:800;
            margin-bottom:8px;
        }
        .bye { color:#ef4444; }

        p { color:#64748b; font-size:0.9rem; line-height:1.6; margin-bottom:24px; }
        p strong { color:#e2e8f0; }

        .countdown-bar {
            background:#1e2d45;
            border-radius:10px;
            height:6px;
            overflow:hidden;
            margin-bottom:20px;
        }
        .countdown-fill {
            height:100%;
            background:linear-gradient(90deg,#ef4444,#f97316);
            border-radius:10px;
            animation:drain 4s linear forwards;
        }
        @keyframes drain { from{width:100%} to{width:0%} }

        .redirect-text { font-size:0.78rem; color:#374151; margin-bottom:24px; }

        .btn-login {
            display:inline-flex; align-items:center; gap:8px;
            padding:13px 28px;
            background:linear-gradient(135deg,#4f46e5,#7c3aed);
            color:white;
            border:none; border-radius:10px;
            font-family:'Syne',sans-serif;
            font-size:0.9rem; font-weight:700;
            cursor:pointer; text-decoration:none;
            transition:opacity 0.2s, transform 0.2s;
            box-shadow:0 4px 20px rgba(79,70,229,0.3);
        }
        .btn-login:hover { opacity:0.9; transform:translateY(-1px); }

        .check-icon {
            font-size:12px;
            background:rgba(52,211,153,0.15);
            border:1px solid rgba(52,211,153,0.3);
            color:#34d399;
            padding:3px 10px;
            border-radius:20px;
            display:inline-block;
            margin-bottom:16px;
            font-family:'DM Sans',sans-serif;
        }
    </style>
</head>
<body>
<div class="blob b1"></div>
<div class="blob b2"></div>

<div class="card">
    <div class="icon-wrap">👋</div>
    <div class="check-icon">✓ Session Destroyed</div>
    <h1>Sampai Jumpa, <span class="bye"><?= htmlspecialchars($nama) ?>!</span></h1>
    <p>
        Kamu telah berhasil <strong>logout</strong> dari sistem.<br>
        Semua data session telah dihapus dengan aman.
    </p>

    <div class="countdown-bar">
        <div class="countdown-fill"></div>
    </div>
    <div class="redirect-text">🔄 Mengalihkan ke halaman login dalam 4 detik...</div>

    <a href="login.php" class="btn-login">🔑 Login Kembali</a>
</div>

<script>
    // Countdown teks
    let sisa = 4;
    const el = document.querySelector('.redirect-text');
    const timer = setInterval(() => {
        sisa--;
        if (sisa <= 0) { clearInterval(timer); window.location = 'login.php'; }
        else el.textContent = '🔄 Mengalihkan ke halaman login dalam ' + sisa + ' detik...';
    }, 1000);
</script>
</body>
</html>