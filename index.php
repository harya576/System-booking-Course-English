<?php
include 'koneksi.php';

// Ambil data untuk pilihan filter
$program_options = mysqli_query($conn, "SELECT DISTINCT name FROM programs");
$level_options   = mysqli_query($conn, "SELECT DISTINCT level FROM programs");

// Logika Fitur Pencarian & Filter
$where_clauses = [];
if (!empty($_GET['f_program'])) {
    $p = mysqli_real_escape_string($conn, $_GET['f_program']);
    $where_clauses[] = "name = '$p'";
}
if (!empty($_GET['f_level'])) {
    $l = mysqli_real_escape_string($conn, $_GET['f_level']);
    $where_clauses[] = "level = '$l'";
}

$where_sql = "";
if (count($where_clauses) > 0) {
    $where_sql = "WHERE " . implode(" AND ", $where_clauses);
}

$query = "SELECT * FROM programs $where_sql";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>English Pro Center - Beranda</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f8fb; color: #2c3e50; min-height: 100vh; display: flex; flex-direction: column; }

        /* --- NAVBAR --- */
        nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 8%; background: #1a73e8; color: white; }
        nav .logo { font-size: 22px; font-weight: bold; }
        nav ul { display: flex; list-style: none; gap: 30px; }
        nav ul li a { color: white; text-decoration: none; font-size: 14px; opacity: 0.8; }
        nav ul li a.active { font-weight: bold; border-bottom: 2px solid white; padding-bottom: 5px; opacity: 1; }
        .profile-area { display: flex; align-items: center; gap: 10px; text-decoration: none; color: white; }
        .avatar { background: #e8f0fe; color: #1a73e8; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }

        /* --- HERO DENGAN BACKGROUND GAMBAR + OVERLAY --- */
        .hero { 
            background: linear-gradient(135deg, rgba(26, 115, 232, 0.85) 0%, rgba(21, 87, 176, 0.95) 100%), 
                        url('https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1200&q=80'); 
            background-size: cover;
            background-position: center;
            color: white; 
            padding: 80px 8% 140px 8%; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            gap: 25px; 
        }
        .hero-left { max-width: 50%; }
        .hero-left h1 { font-size: 38px; font-weight: 600; line-height: 1.3; margin-bottom: 15px; text-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        .hero-left p { font-size: 15px; opacity: 0.9; margin-bottom: 25px; line-height: 1.6; }
        .btn-primary { background: white; color: #1a73e8; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); transition: 0.2s; }
        .btn-primary:hover { background: #f8fafc; transform: translateY(-1px); }
        
        .hero-image-container { max-width: 28%; display: flex; justify-content: center; }
        .hero-image-container img { width: 100%; height: auto; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.3); border: 2px solid rgba(255,255,255,0.2); }

        .hero-right { display: flex; gap: 15px; }
        .stat-box { background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(8px); padding: 20px; border-radius: 12px; text-align: center; min-width: 100px; border: 1px solid rgba(255,255,255,0.2); box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .stat-box h3 { font-size: 24px; font-weight: bold; text-shadow: 0 1px 2px rgba(0,0,0,0.1); }
        .stat-box p { font-size: 11px; opacity: 0.9; margin-top: 5px; }

        /* --- FILTER PANEL --- */
        .filter-container { max-width: 84%; margin: -50px auto 40px auto; position: relative; z-index: 10; width: 100%; }
        .filter-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.06); border: 1px solid #e1e8ed; }
        .filter-form { display: grid; grid-template-columns: repeat(4, 1fr) auto; gap: 15px; align-items: flex-end; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group label { font-size: 11px; font-weight: bold; color: #1a73e8; text-transform: uppercase; }
        .form-group select, .form-group input { padding: 12px; border: 1px solid #dce4ec; border-radius: 8px; background-color: #f8fafc; font-size: 14px; outline: none; width: 100%; }
        .btn-search { background: #1a73e8; color: white; border: none; padding: 12px 30px; border-radius: 8px; font-weight: bold; cursor: pointer; height: 46px; transition: 0.2s; }
        .btn-search:hover { background: #1557b0; }

        /* --- CONTENT --- */
        .container { max-width: 84%; margin: 0 auto; flex-grow: 1; width: 100%; }
        .section-title { margin-bottom: 25px; }
        .section-title h2 { font-size: 22px; color: #1a73e8; font-weight: 600; }
        .section-title p { font-size: 13px; color: #64748b; margin-top: 4px; }

        /* --- GRID CARD --- */
        .grid-kursus { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; margin-bottom: 40px; }
        .card { background: white; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.02); display: flex; flex-direction: column; transition: transform 0.2s; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.05); }
        .card-header { height: 130px; padding: 15px 20px; position: relative; background-size: cover; background-position: center; }
        .badge { position: absolute; top: 15px; right: 20px; background: #ff4757; color: white; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; box-shadow: 0 2px 6px rgba(255,71,87,0.3); }
        .card-body { padding: 25px; flex-grow: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .card-body h3 { font-size: 18px; color: #1e293b; font-weight: 600; margin-bottom: 6px; }
        .tutor { font-size: 13px; color: #64748b; margin-bottom: 15px; }
        .info-row { display: flex; gap: 15px; font-size: 13px; color: #64748b; margin-bottom: 20px; }
        .info-row span.rating { color: #f59e0b; font-weight: bold; }
        .card-footer { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 15px; }
        .price-area .amount { font-size: 18px; font-weight: bold; color: #10b981; }
        .price-area .unit { font-size: 11px; color: #94a3b8; }
        .btn-card-booking { background: #1a73e8; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: bold; transition: 0.2s; }
        .btn-card-booking:hover { background: #1557b0; }

        /* --- FOOTER --- */
        footer { background: #0c4cb0; color: white; padding: 25px 8%; display: flex; justify-content: space-between; align-items: center; font-size: 13px; margin-top: 40px; }
        footer ul { display: flex; list-style: none; gap: 25px; }
        footer ul li a { color: white; text-decoration: none; opacity: 0.8; }
        footer ul li a:hover { opacity: 1; }

        @media (max-width: 1024px) { .grid-kursus { grid-template-columns: repeat(2, 1fr); } .filter-form { grid-template-columns: repeat(2, 1fr); } .hero { flex-direction: column; gap: 30px; text-align: center; } .hero-left { max-width: 100%; } .hero-image-container { max-width: 60%; } }
        @media (max-width: 640px) { .grid-kursus { grid-template-columns: 1fr; } .filter-form { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<nav>
    <div class="logo">English<span>Pro Center</span></div>
    <ul>
        <li><a href="index.php" class="active">Beranda</a></li>
        <li><a href="booking.php">Booking</a></li>
        <li><a href="pengajar.php">Pengajar</a></li>
        <li><a href="jadwal.php">Jadwal Saya</a></li>
    </ul>
    <a href="profil.php" class="profile-area">
        <div class="avatar">HRS</div>
        <span style="font-size: 14px; opacity: 0.9;">Harya Rachmat Suzana</span>
    </a>
</nav>

<div class="hero">
    <div class="hero-left">
        <h1>Tingkatkan Kemampuan<br>Bahasa Inggris Anda</h1>
        <p>Booking kursus bahasa Inggris dengan mudah. Pilih program, jadwal, dan pengajar sesuai kebutuhan Anda.</p>
        <div class="hero-buttons">
            <a href="booking.php" class="btn-primary">Booking Sekarang</a>
        </div>
    </div>
    
    <div class="hero-image-container">
        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=500&q=80" alt="Learning English">
    </div>

    <div class="hero-right">
        <div class="stat-box"><h3>1.2K+</h3><p>Siswa Aktif</p></div>
        <div class="stat-box"><h3>48</h3><p>Pengajar</p></div>
        <div class="stat-box"><h3>15+</h3><p>Program</p></div>
    </div>
</div>

<div class="filter-container">
    <div class="filter-card">
        <form method="GET" action="index.php" class="filter-form">
            <div class="form-group">
                <label>Program Kursus</label>
                <select name="f_program">
                    <option value="">Semua Program</option>
                    <?php while($p_opt = mysqli_fetch_assoc($program_options)): ?>
                        <option value="<?= $p_opt['name']; ?>" <?= isset($_GET['f_program']) && $_GET['f_program'] == $p_opt['name'] ? 'selected' : ''; ?>><?= $p_opt['name']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Level</label>
                <select name="f_level">
                    <option value="">Semua Level</option>
                    <?php while($l_opt = mysqli_fetch_assoc($level_options)): ?>
                        <option value="<?= $l_opt['level']; ?>" <?= isset($_GET['f_level']) && $_GET['f_level'] == $l_opt['level'] ? 'selected' : ''; ?>><?= $l_opt['level']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Tipe Kelas</label>
                <select name="f_tipe">
                    <option value="">Online & Offline</option>
                    <option value="Online">Online</option>
                    <option value="Offline">Offline</option>
                </select>
            </div>
            <div class="form-group">
                <label>Jadwal</label>
                <input type="date" value="2026-06-11">
            </div>
            <button type="submit" class="btn-search">Cari</button>
        </form>
    </div>
</div>

<div class="container">
    <div class="section-title">
        <h2>Program Kursus Tersedia</h2>
        <p>Pilih program yang sesuai dengan tujuan dan level Anda</p>
    </div>

    <div class="grid-kursus">
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $card_banner = !empty($row['image_url']) ? $row['image_url'] : 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=400&q=80';
                ?>
                <div class="card">
                    <div class="card-header" style="background-image: linear-gradient(rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.5)), url('<?= $card_banner; ?>');">
                        <?php if (!empty($row['badge'])): ?>
                            <div class="badge"><?= htmlspecialchars($row['badge']); ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <div>
                            <h3><?= htmlspecialchars($row['name']); ?> (<?= htmlspecialchars($row['level']); ?>)</h3>
                            <p class="tutor">Pengajar: <strong><?= htmlspecialchars($row['tutor']); ?></strong></p>
                            <div class="info-row">
                                <span>⏱ <?= htmlspecialchars($row['duration']); ?> Menit</span>
                                <span>👥 Maks. <?= htmlspecialchars($row['max_students']); ?> Kelas</span>
                                <span class="rating">⭐ <?= htmlspecialchars($row['rating']); ?></span>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="price-area">
                                <span class="amount">Rp <?= number_format($row['price'], 0, ',', '.'); ?></span>
                                <span class="unit">/ sesi</span>
                            </div>
                            <a href="booking.php?program_id=<?= $row['id']; ?>" class="btn-card-booking">Booking</a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div style='grid-column: span 3; text-align: center; padding: 40px;'>Tidak ada kelas yang cocok.</div>";
        }
        ?>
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