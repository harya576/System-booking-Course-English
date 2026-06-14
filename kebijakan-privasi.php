<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>English Pro Center - Kebijakan Privasi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f8fb; color: #2c3e50; min-height: 100vh; display: flex; flex-direction: column; }
        nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 8%; background: #1a73e8; color: white; }
        nav .logo { font-size: 22px; font-weight: bold; }
        nav ul { display: flex; list-style: none; gap: 30px; }
        nav ul li a { color: white; text-decoration: none; font-size: 14px; opacity: 0.8; }
        .profile-area { display: flex; align-items: center; gap: 10px; text-decoration: none; color: white; }
        .avatar { background: #e8f0fe; color: #1a73e8; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }
        
        .hero-doc { background: linear-gradient(135deg, rgba(26, 115, 232, 0.85) 0%, rgba(21, 87, 176, 0.95) 100%), url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=1200&q=80'); background-size: cover; background-position: center; color: white; padding: 60px 8% 80px 8%; text-align: center; }
        .container { max-width: 60%; margin: 40px auto; flex-grow: 1; background: white; padding: 40px; border-radius: 16px; border: 1px solid #e2e8f0; line-height: 1.7; }
        h3 { color: #1a73e8; margin-top: 25px; margin-bottom: 10px; }
        footer { background: #0c4cb0; color: white; padding: 25px 8%; display: flex; justify-content: space-between; align-items: center; font-size: 13px; }
        footer ul { display: flex; list-style: none; gap: 25px; }
        footer ul li a { color: white; text-decoration: none; opacity: 0.8; }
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
        <span style="font-size: 14px; opacity: 0.9;">Harya Rachmat Suzana</span>
    </a>
</nav>

<div class="hero-doc">
    <h2>Kebijakan Privasi</h2>
    <p>Bagaimana kami menjaga keandalan perlindungan data privasi Anda</p>
</div>

<div class="container">
    <h3>1. Pengumpulan Informasi</h3>
    <p>Kami mengumpulkan data informasi pendaftaran pendaftar berupa Nama Lengkap, Nomor Kontak WhatsApp aktif, serta Alamat Email resmi sewaktu Anda mengajukan formulir pemesanan sesi belajar.</p>
    <h3>2. Penggunaan Informasi</h3>
    <p>Data yang dikumpulkan murni dipergunakan untuk memetakan distribusi jadwal ketersediaan ruang belajar, melakukan konfirmasi via WhatsApp, serta mengirim laporan pengingat sesi aktif kelas kursus.</p>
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