<?php
include 'koneksi.php';

$type_filter = isset($_GET['type']) ? mysqli_real_escape_string($conn, $_GET['type']) : 'Semua';

$where_sql = "";
if ($type_filter != 'Semua') {
    $where_sql = "WHERE tutor_type = '$type_filter'";
}

$query = "SELECT DISTINCT tutor, tutor_type, tutor_bio FROM programs $where_sql";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>English Pro Center - Pengajar Kami</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f8fb; color: #2c3e50; min-height: 100vh; display: flex; flex-direction: column; }
        
        nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 8%; background: #1a73e8; color: white; }
        nav .logo { font-size: 22px; font-weight: bold; }
        nav ul { display: flex; list-style: none; gap: 30px; }
        nav ul li a { color: white; text-decoration: none; font-size: 14px; opacity: 0.8; }
        nav ul li a.active { font-weight: bold; border-bottom: 2px solid white; padding-bottom: 5px; opacity: 1; }
        .profile-area { display: flex; align-items: center; gap: 10px; }
        .avatar-nav { background: #e8f0fe; color: #1a73e8; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }

        /* --- JUMBOTRON TUTOR DENGAN BACKGROUND GAMBAR --- */
        .hero-tutor { 
            background: linear-gradient(135deg, rgba(26, 115, 232, 0.85) 0%, rgba(21, 87, 176, 0.95) 100%), 
                        url('https://images.unsplash.com/photo-1513258496099-48168024addd?auto=format&fit=crop&w=1200&q=80'); 
            background-size: cover;
            background-position: center;
            color: white; 
            padding: 60px 8% 80px 8%; 
            text-align: center;
            margin-bottom: 30px;
        }
        .hero-tutor h1 { font-size: 32px; font-weight: 600; margin-bottom: 10px; text-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        .hero-tutor p { font-size: 15px; opacity: 0.9; }

        .container { max-width: 84%; margin: 20px auto; flex-grow: 1; width: 100%; }
        .tutor-tabs { display: flex; gap: 25px; border-bottom: 1px solid #e2e8f0; margin-bottom: 35px; padding-bottom: 10px; }
        .tutor-tabs a { font-size: 14px; text-decoration: none; color: #64748b; font-weight: 500; padding-bottom: 11px; position: relative; }
        .tutor-tabs a.active { color: #1a73e8; font-weight: bold; }
        .tutor-tabs a.active::after { content: ''; position: absolute; bottom: -1px; left: 0; width: 100%; height: 3px; background: #1a73e8; border-radius: 3px 3px 0 0; }

        .grid-tutors { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; }
        .tutor-card { background: white; border-radius: 16px; border: 1px solid #e2e8f0; padding: 30px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.02); display: flex; flex-direction: column; align-items: center; }
        .tutor-photo { width: 85px; height: 85px; border-radius: 50%; object-fit: cover; margin-bottom: 15px; border: 3px solid #1a73e8; box-shadow: 0 4px 8px rgba(26,115,232,0.15); }
        .tutor-photo.native-border { border-color: #0369a1; }

        .tutor-card h3 { font-size: 18px; color: #1e293b; font-weight: 600; margin-bottom: 5px; }
        .badge-type { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; margin-bottom: 15px; }
        .badge-lokal { background: #e8f0fe; color: #1a73e8; }
        .badge-native { background: #e0f2fe; color: #0369a1; }
        .tutor-card p { font-size: 13px; color: #64748b; line-height: 1.5; text-align: center; flex-grow: 1; margin-bottom: 20px; }
        .btn-view-course { display: block; width: 100%; background: #1a73e8; color: white; padding: 10px 0; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: bold; }

        footer { background: #0c4cb0; color: white; padding: 25px 8%; display: flex; justify-content: space-between; align-items: center; font-size: 13px; margin-top: 60px; }
    </style>
</head>
<body>

<nav>
    <div class="logo">English<span>Pro Center</span></div>
    <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="booking.php">Booking</a></li>
        <li><a href="pengajar.php" class="active">Pengajar</a></li>
        <li><a href="jadwal.php">Jadwal Saya</a></li>
    </ul>
    <div class="profile-area">
        <div class="avatar-nav">HRS</div>
        <span style="font-size: 14px; opacity: 0.9;">Harya Rachmat Suzana</span>
    </div>
</nav>

<div class="hero-tutor">
    <h2>Daftar Pengajar Profesional</h2>
    <p>Belajar langsung dari pakar bahasa pilihan Anda, baik penutur asli maupun instruktur lokal terbaik</p>
</div>

<div class="container">
    <div class="tutor-tabs">
        <a href="pengajar.php?type=Semua" class="<?= $type_filter == 'Semua' ? 'active' : ''; ?>">Semua Pengajar</a>
        <a href="pengajar.php?type=Lokal" class="<?= $type_filter == 'Lokal' ? 'active' : ''; ?>">Orang Lokal</a>
        <a href="pengajar.php?type=Native" class="<?= $type_filter == 'Native' ? 'active' : ''; ?>">Native Speaker</a>
    </div>

    <div class="grid-tutors">
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $is_native = ($row['tutor_type'] == 'Native');
                $photo_url = "https://i.pravatar.cc/150?u=" . urlencode($row['tutor']);
                ?>
                <div class="tutor-card">
                    <img src="<?= $photo_url; ?>" alt="Foto Tutor" class="tutor-photo <?= $is_native ? 'native-border' : ''; ?>">
                    <h3><?= htmlspecialchars($row['tutor']); ?></h3>
                    <span class="badge-type <?= $is_native ? 'badge-native' : 'badge-lokal'; ?>">
                        <?= $is_native ? '🌎 Native Speaker' : '🇮🇩 Tutor Lokal'; ?>
                    </span>
                    <p><?= htmlspecialchars($row['tutor_bio']); ?></p>
                    <a href="index.php" class="btn-view-course">Lihat Kelas</a>
                </div>
                <?php
            }
        } else {
            echo "<div style='grid-column: span 3; text-align: center; padding: 40px;'>Data pengajar kosong.</div>";
        }
        ?>
    </div>
</div>

<footer>
    <div>© 2026 EnglishPro Center, by Harya Rachmat Suzana.</div>
</footer>

</body>
</html>