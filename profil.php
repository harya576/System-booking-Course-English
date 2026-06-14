<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>English Pro Center - Profil Saya</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f8fb; color: #2c3e50; min-height: 100vh; display: flex; flex-direction: column; }
        
        nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 8%; background: #1a73e8; color: white; }
        nav .logo { font-size: 22px; font-weight: bold; }
        nav ul { display: flex; list-style: none; gap: 30px; }
        nav ul li a { color: white; text-decoration: none; font-size: 14px; opacity: 0.8; }
        nav ul li a.active { font-weight: bold; border-bottom: 2px solid white; padding-bottom: 5px; opacity: 1; }
        .profile-area { display: flex; align-items: center; gap: 10px; text-decoration: none; color: white; }
        .avatar { background: #e8f0fe; color: #1a73e8; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid white; }

        .hero-profil { 
            background: linear-gradient(135deg, rgba(26, 115, 232, 0.85) 0%, rgba(21, 87, 176, 0.95) 100%), 
                        url('https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1200&q=80'); 
            background-size: cover;
            background-position: center;
            color: white; padding: 60px 8% 80px 8%; text-align: center; margin-bottom: 30px;
        }
        .hero-profil h1 { font-size: 32px; font-weight: 600; text-shadow: 0 2px 4px rgba(0,0,0,0.2); }

        .container { max-width: 40%; margin: 20px auto; flex-grow: 1; width: 100%; }
        .profile-card { background: white; border-radius: 16px; border: 1px solid #e2e8f0; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; }
        .profile-card .big-avatar { width: 100px; height: 100px; border-radius: 50%; background: #1a73e8; color: white; font-size: 36px; font-weight: bold; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto; box-shadow: 0 4px 12px rgba(26,115,232,0.3); }
        .profile-card h2 { font-size: 22px; color: #1e293b; margin-bottom: 5px; }
        .profile-card .role { font-size: 13px; color: #1a73e8; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 25px; }
        
        .info-group { text-align: left; border-top: 1px solid #f1f5f9; padding: 15px 0; display: flex; justify-content: space-between; font-size: 14px; }
        .info-group span.label { color: #64748b; font-weight: 500; }
        .info-group span.value { color: #1e293b; font-weight: 600; }

        footer { background: #0c4cb0; color: white; padding: 25px 8%; display: flex; justify-content: space-between; align-items: center; font-size: 13px; margin-top: 60px; }
        footer ul { display: flex; list-style: none; gap: 25px; }
        footer ul li a { color: white; text-decoration: none; opacity: 0.8; }
        footer ul li a:hover { opacity: 1; }
    </style>
</head>
<body>

<nav>
    <div class="logo">English<span>Pro Center</span></div>
    <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="booking.php">Booking</a></li>
        <li><a href="pengajar.php">Pengajar</a></li>
        <li><a href="jadwal.php">Jadwal Saya</a></li>
    </ul>
    <a href="profil.php" class="profile-area">
        <div class="avatar">HRS</div>
        <span style="font-size: 14px; opacity: 1; font-weight: bold; border-bottom: 2px solid white; padding-bottom: 2px;">Harya Rachmat Suzana</span>
    </a>
</nav>

<div class="hero-profil">
    <h1>Profil Akun Saya</h1>
</div>

<div class="container">
    <div class="profile-card">
        <div class="big-avatar">HRS</div>
        <h2>Harya Rachmat Suzana</h2>
        <div class="role">Siswa Aktif</div>
        
        <div class="info-group">
            <span class="label">ID Siswa (NIM)</span>
            <span class="value">241011401798</span>
        </div>
        <div class="info-group">
            <span class="label">Status Log</span>
            <span class="value">Online</span>
        </div>
        <div class="info-group">
            <span class="label">Instansi</span>
            <span class="value">Universitas Pamulang</span>
        </div>
    </div>
</div>

<footer>
    <div>© 2026 EnglishPro Center, by Harya Rachmat Suzana.</div>
    <ul>
        <li><a href="kebijakan-privasi.php">Kebijakan Privasi</a></li>
        <li><a href="syarat-ketentuan.php">Syarat & Ketentuan</a></li>
    </ul>
</footer>

</body>
</html>