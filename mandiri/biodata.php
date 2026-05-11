<?php
session_start();

// Proteksi halaman — wajib login dulu
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Siswa RPL</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:      #f0f4ff;
            --surface: #ffffff;
            --border:  #e2e8f0;
            --accent:  #4f46e5;
            --accent2: #7c3aed;
            --teal:    #0891b2;
            --text:    #1e293b;
            --muted:   #64748b;
            --light:   #f8fafc;
            --success: #059669;
            --badge-bg:#ede9fe;
            --badge-fg:#4f46e5;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ─── NAVBAR ─── */
        .navbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 10px rgba(0,0,0,0.06);
        }
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--accent);
        }
        .nav-brand .dot { color: var(--accent2); }
        .nav-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .nav-user {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--light);
            border: 1px solid var(--border);
            border-radius: 40px;
            padding: 6px 14px 6px 8px;
        }
        .nav-avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: white;
            font-weight: 700;
        }
        .nav-name { font-size: 0.85rem; font-weight: 500; }
        .nav-time { font-size: 0.72rem; color: var(--muted); }
        .btn-logout {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 18px;
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            border-radius: 8px;
            font-family: 'Syne', sans-serif;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: opacity 0.2s, transform 0.2s;
            letter-spacing: 0.3px;
        }
        .btn-logout:hover { opacity: 0.9; transform: translateY(-1px); }

        /* ─── MAIN ─── */
        main { max-width: 1100px; margin: 0 auto; padding: 36px 24px; }

        /* Page header */
        .page-header {
            margin-bottom: 32px;
            animation: fadeIn 0.5s ease both;
        }
        .page-header h1 {
            font-family: 'Syne', sans-serif;
            font-size: 1.9rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .page-header p {
            color: var(--muted);
            margin-top: 4px;
            font-size: 0.9rem;
        }
        .breadcrumb {
            font-size: 0.78rem;
            color: var(--muted);
            margin-bottom: 8px;
        }
        .breadcrumb span { color: var(--accent); }

        /* Stats row */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
            animation: fadeIn 0.5s ease 0.1s both;
        }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .si-blue  { background: #eff6ff; }
        .si-green { background: #f0fdf4; }
        .si-purple{ background: #faf5ff; }
        .si-amber { background: #fffbeb; }
        .stat-val { font-family: 'Syne', sans-serif; font-size: 1.4rem; font-weight: 800; }
        .stat-lbl { font-size: 0.75rem; color: var(--muted); }

        /* Table card */
        .table-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 1px 20px rgba(0,0,0,0.05);
            animation: fadeIn 0.5s ease 0.2s both;
        }
        .table-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }
        .table-toolbar h2 {
            font-family: 'Syne', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
        }
        .badge {
            background: var(--badge-bg);
            color: var(--badge-fg);
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead th {
            background: var(--light);
            padding: 12px 16px;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.7px;
            border-bottom: 1px solid var(--border);
        }
        tbody tr {
            transition: background 0.15s;
            animation: rowIn 0.4s ease both;
        }
        tbody tr:hover { background: #f8f7ff; }
        tbody tr:not(:last-child) td { border-bottom: 1px solid var(--border); }
        td {
            padding: 14px 16px;
            font-size: 0.88rem;
            vertical-align: middle;
        }

        /* NIS cell */
        .nis { font-family: monospace; font-size: 0.8rem; color: var(--muted); }

        /* Avatar + name */
        .student-cell { display: flex; align-items: center; gap: 10px; }
        .student-avatar {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
        }
        .student-name { font-weight: 500; }
        .student-nick { font-size: 0.75rem; color: var(--muted); }

        /* Gender badge */
        .gender-laki   { background:#dbeafe; color:#1d4ed8; padding:3px 10px; border-radius:20px; font-size:0.75rem; font-weight:600; }
        .gender-perempuan { background:#fce7f3; color:#be185d; padding:3px 10px; border-radius:20px; font-size:0.75rem; font-weight:600; }

        /* Rank badge */
        .rank-1 { color: #d97706; font-weight:700; }
        .rank-2 { color: #6b7280; font-weight:700; }
        .rank-3 { color: #b45309; font-weight:700; }

        /* Hobi tag */
        .hobi-tag {
            display: inline-block;
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 0.73rem;
            margin: 2px;
        }

        /* Cita-cita */
        .cita { font-style: italic; color: var(--teal); font-size: 0.82rem; }

        /* Footer table */
        .table-footer {
            padding: 14px 24px;
            border-top: 1px solid var(--border);
            font-size: 0.78rem;
            color: var(--muted);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .session-info {
            background: var(--light);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px 20px;
            margin-top: 20px;
            font-size: 0.82rem;
            color: var(--muted);
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
            animation: fadeIn 0.5s ease 0.3s both;
        }
        .session-info span { display: flex; align-items: center; gap: 6px; }
        .session-info strong { color: var(--text); }

        @keyframes fadeIn { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }
        @keyframes rowIn  { from { opacity:0; } to { opacity:1; } }

        @media (max-width: 768px) {
            .navbar { padding: 0 16px; }
            main    { padding: 20px 14px; }
            .hide-sm { display: none; }
            .stats-row { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>

<?php
// Data siswa RPL
$siswa = [
    ['no'=>1,'nis'=>'2324001','nama'=>'Andi Firmansyah','nick'=>'Andi','gender'=>'Laki-laki','ttl'=>'Malang, 12 Jan 2007','alamat'=>'Jl. Ijen No.5, Malang','hobi'=>['Coding','Gaming'],'cita'=>'Software Engineer','nilai'=>91.5,'rank'=>1],
    ['no'=>2,'nis'=>'2324002','nama'=>'Budi Santoso','nick'=>'Budi','gender'=>'Laki-laki','ttl'=>'Surabaya, 3 Mar 2007','alamat'=>'Jl. Soekarno Hatta No.12','hobi'=>['Desain Grafis','Musik'],'cita'=>'UI/UX Designer','nilai'=>87.0,'rank'=>3],
    ['no'=>3,'nis'=>'2324003','nama'=>'Citra Dewi Rahayu','nick'=>'Citra','gender'=>'Perempuan','ttl'=>'Malang, 20 Apr 2007','alamat'=>'Jl. Gajayana No.8, Malang','hobi'=>['Coding','Membaca'],'cita'=>'Data Scientist','nilai'=>93.5,'rank'=>1],
    ['no'=>4,'nis'=>'2324004','nama'=>'Dafa Rizky Pratama','nick'=>'Dafa','gender'=>'Laki-laki','ttl'=>'Batu, 5 Jun 2007','alamat'=>'Jl. Oro-oro Ombo No.3, Batu','hobi'=>['Futsal','Musik'],'cita'=>'Network Engineer','nilai'=>82.0,'rank'=>2],
    ['no'=>5,'nis'=>'2324005','nama'=>'Eka Putri Andini','nick'=>'Eka','gender'=>'Perempuan','ttl'=>'Malang, 17 Agu 2007','alamat'=>'Jl. Veteran No.22, Malang','hobi'=>['Menggambar','Dance'],'cita'=>'Game Developer','nilai'=>89.0,'rank'=>2],
    ['no'=>6,'nis'=>'2324006','nama'=>'Fajar Nur Hidayat','nick'=>'Fajar','gender'=>'Laki-laki','ttl'=>'Pasuruan, 9 Nov 2006','alamat'=>'Jl. Ahmad Yani No.15, Psrn','hobi'=>['Coding','Fotografi'],'cita'=>'Cybersecurity Expert','nilai'=>88.5,'rank'=>2],
    ['no'=>7,'nis'=>'2324007','nama'=>'Galuh Permata Sari','nick'=>'Galuh','gender'=>'Perempuan','ttl'=>'Malang, 25 Feb 2007','alamat'=>'Jl. Kawi No.11, Malang','hobi'=>['Membaca','Memasak'],'cita'=>'Full Stack Developer','nilai'=>90.0,'rank'=>1],
    ['no'=>8,'nis'=>'2324008','nama'=>'Hendra Kurniawan','nick'=>'Hendra','gender'=>'Laki-laki','ttl'=>'Blitar, 14 Jul 2007','alamat'=>'Jl. Merdeka No.7, Blitar','hobi'=>['Gaming','Olahraga'],'cita'=>'Mobile Developer','nilai'=>84.5,'rank'=>2],
];

$total     = count($siswa);
$laki      = count(array_filter($siswa, fn($s) => $s['gender'] === 'Laki-laki'));
$perempuan = $total - $laki;
$avg_nilai = round(array_sum(array_column($siswa, 'nilai')) / $total, 1);

$avatarColors = ['#4f46e5','#7c3aed','#0891b2','#059669','#d97706','#dc2626','#be185d','#0d9488'];
?>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-brand">
        <span>🎓</span> SMK RPL <span class="dot">Portal</span>
    </div>
    <div class="nav-right">
        <div class="nav-user">
            <div class="nav-avatar"><?= strtoupper(substr($_SESSION['username'], 0, 1)) ?></div>
            <div>
                <div class="nav-name"><?= htmlspecialchars($_SESSION['nama']) ?></div>
                <div class="nav-time">Login: <?= $_SESSION['login_time'] ?></div>
            </div>
        </div>
        <a href="logout.php" class="btn-logout">⏻ Logout</a>
    </div>
</nav>

<!-- MAIN CONTENT -->
<main>

    <!-- Page Header -->
    <div class="page-header">
        <div class="breadcrumb">Dashboard › <span>Biodata Siswa</span></div>
        <h1>📋 Biodata Siswa RPL</h1>
        <p>Kelas XI — Rekayasa Perangkat Lunak — Tahun Ajaran 2024/2025</p>
    </div>

    <!-- Stats -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon si-blue">👥</div>
            <div>
                <div class="stat-val"><?= $total ?></div>
                <div class="stat-lbl">Total Siswa</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-purple">👦</div>
            <div>
                <div class="stat-val"><?= $laki ?></div>
                <div class="stat-lbl">Laki-laki</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-amber">👧</div>
            <div>
                <div class="stat-val"><?= $perempuan ?></div>
                <div class="stat-lbl">Perempuan</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-green">⭐</div>
            <div>
                <div class="stat-val"><?= $avg_nilai ?></div>
                <div class="stat-lbl">Rata-rata Nilai</div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-card">
        <div class="table-toolbar">
            <h2>Data Siswa</h2>
            <span class="badge"><?= $total ?> Siswa</span>
        </div>
        <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama Lengkap</th>
                    <th class="hide-sm">Jenis Kelamin</th>
                    <th class="hide-sm">Tempat, Tgl Lahir</th>
                    <th class="hide-sm">Alamat</th>
                    <th>Hobi</th>
                    <th>Cita-cita</th>
                    <th>Nilai</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($siswa as $i => $s): ?>
                <tr style="animation-delay: <?= $i * 0.05 ?>s">
                    <td style="font-weight:600; color:var(--muted); font-size:0.8rem;"><?= $s['no'] ?></td>
                    <td><span class="nis"><?= $s['nis'] ?></span></td>
                    <td>
                        <div class="student-cell">
                            <div class="student-avatar" style="background:<?= $avatarColors[$i % count($avatarColors)] ?>">
                                <?= strtoupper(substr($s['nama'], 0, 1)) ?>
                            </div>
                            <div>
                                <div class="student-name"><?= $s['nama'] ?></div>
                                <div class="student-nick"><?= $s['nick'] ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="hide-sm">
                        <?php if ($s['gender'] === 'Laki-laki'): ?>
                            <span class="gender-laki">♂ Laki-laki</span>
                        <?php else: ?>
                            <span class="gender-perempuan">♀ Perempuan</span>
                        <?php endif; ?>
                    </td>
                    <td class="hide-sm" style="font-size:0.82rem;"><?= $s['ttl'] ?></td>
                    <td class="hide-sm" style="font-size:0.8rem; color:var(--muted);"><?= $s['alamat'] ?></td>
                    <td>
                        <?php foreach ($s['hobi'] as $h): ?>
                            <span class="hobi-tag"><?= $h ?></span>
                        <?php endforeach; ?>
                    </td>
                    <td><span class="cita">💡 <?= $s['cita'] ?></span></td>
                    <td>
                        <strong style="font-family:'Syne',sans-serif; font-size:1rem;
                            color:<?= $s['nilai'] >= 90 ? 'var(--success)' : ($s['nilai'] >= 85 ? 'var(--accent)' : 'var(--muted)') ?>">
                            <?= $s['nilai'] ?>
                        </strong>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <div class="table-footer">
            <span>Menampilkan <?= $total ?> dari <?= $total ?> data siswa</span>
            <span>Data per: <?= date('d F Y') ?></span>
        </div>
    </div>

    <!-- Session Info -->
    <div class="session-info">
        <span>🔐 <strong>Session Aktif</strong></span>
        <span>👤 Username: <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></span>
        <span>🏷️ Nama: <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong></span>
        <span>⏰ Login sejak: <strong><?= $_SESSION['login_time'] ?></strong></span>
        <span>🆔 Session ID: <strong><?= substr(session_id(), 0, 12) ?>...</strong></span>
    </div>

</main>

</body>
</html>