<?php
include 'koneksi.php';

// Pindahkan inisialisasi status ke paling atas agar bisa dibaca oleh seluruh baris HTML di bawahnya
$current_status = isset($_GET['status']) ? $_GET['status'] : 'Mendatang';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>English Pro Center - Jadwal Saya</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f8fb; color: #2c3e50; min-height: 100vh; display: flex; flex-direction: column; }
        
        nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 8%; background: #1a73e8; color: white; }
        nav .logo { font-size: 22px; font-weight: bold; }
        nav ul { display: flex; list-style: none; gap: 30px; }
        nav ul li a { color: white; text-decoration: none; font-size: 14px; opacity: 0.8; }
        nav ul li a.active { font-weight: bold; border-bottom: 2px solid white; padding-bottom: 5px; opacity: 1; }
        .profile-area { display: flex; align-items: center; gap: 10px; }
        .avatar { background: #e8f0fe; color: #1a73e8; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }

        /* --- JUMBOTRON JADWAL DENGAN BACKGROUND GAMBAR --- */
        .hero-jadwal { 
            background: linear-gradient(135deg, rgba(26, 115, 232, 0.85) 0%, rgba(21, 87, 176, 0.95) 100%), 
                        url('https://images.unsplash.com/photo-1506784365847-bbad939e9335?auto=format&fit=crop&w=1200&q=80'); 
            background-size: cover;
            background-position: center;
            color: white; 
            padding: 60px 8% 80px 8%; 
            text-align: center;
            margin-bottom: 30px;
        }
        .hero-jadwal h1 { font-size: 32px; font-weight: 600; margin-bottom: 10px; text-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        .hero-jadwal p { font-size: 15px; opacity: 0.9; }

        .container { max-width: 84%; margin: 20px auto; flex-grow: 1; width: 100%; }
        .status-tabs { display: flex; gap: 25px; border-bottom: 1px solid #e2e8f0; margin-bottom: 25px; padding-bottom: 10px; }
        .status-tabs a { font-size: 14px; text-decoration: none; color: #64748b; font-weight: 500; padding-bottom: 11px; position: relative; }
        .status-tabs a.active { color: #1a73e8; font-weight: bold; }
        .status-tabs a.active::after { content: ''; position: absolute; bottom: -1px; left: 0; width: 100%; height: 3px; background: #1a73e8; border-radius: 3px 3px 0 0; }

        .history-card { background: white; border-radius: 12px; border: 1px solid #e2e8f0; padding: 20px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px; box-shadow: 0 2px 4px rgba(0,0,0,0.01); }
        .history-left-side { display: flex; align-items: center; gap: 20px; }
        .date-circle { background: #1a73e8; color: white; width: 54px; height: 54px; border-radius: 12px; display: flex; flex-direction: column; align-items: center; justify-content: center; font-weight: bold; }
        .date-circle .day-num { font-size: 18px; line-height: 1.1; }
        .date-circle .month-name { font-size: 11px; text-transform: uppercase; opacity: 0.9; }
        
        .course-info h4 { font-size: 15px; color: #1e293b; font-weight: 600; margin-bottom: 4px; }
        .course-info p { font-size: 13px; color: #64748b; }
        
        .status-badge { padding: 6px 14px; border-radius: 20px; font-size: 12px; font-weight: 500; }
        .status-dikonfirmasi { background: #e8f0fe; color: #1a73e8; }
        .status-menunggu { background: #fff7ed; color: #f97316; }
        .status-selesai { background: #ecfdf5; color: #10b981; }
        .status-dibatalkan { background: #fef2f2; color: #ef4444; }

        footer { background: #0c4cb0; color: white; padding: 25px 8%; display: flex; justify-content: space-between; align-items: center; font-size: 13px; margin-top: auto; }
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
    <a href="profil.php" class="profile-area" style="text-decoration: none; color: white;">
        <div class="avatar">HRS</div>
        <span style="font-size: 14px; opacity: 0.9;">Harya Rachmat Suzana</span>
    </a>
</nav>

<div class="hero-jadwal">
    <h1>Jadwal Kursus Saya</h1>
    <p>Manajemen riwayat sesi belajar aktif milik Anda</p>
</div>

<div class="container">
    <div class="status-tabs">
        <a href="jadwal.php?status=Mendatang" class="<?= $current_status == 'Mendatang' ? 'active' : ''; ?>">Mendatang</a>
        <a href="jadwal.php?status=Selesai" class="<?= $current_status == 'Selesai' ? 'active' : ''; ?>">Selesai</a>
        <a href="jadwal.php?status=Dibatalkan" class="<?= $current_status == 'Dibatalkan' ? 'active' : ''; ?>">Dibatalkan</a>
    </div>

    <div class="history-list">
        <?php
        $status_condition = ($current_status == 'Mendatang') ? "b.status IN ('Menunggu', 'Dikonfirmasi')" : "b.status = '$current_status'";

        $history_query = "SELECT b.*, p.name AS program_name, p.tutor, s.day_name, s.time_slot 
                          FROM bookings b
                          JOIN programs p ON b.program_id = p.id
                          JOIN schedules s ON b.schedule_id = s.id
                          WHERE $status_condition
                          ORDER BY b.id DESC";
        
        $history_result = mysqli_query($conn, $history_query);

        if (mysqli_num_rows($history_result) > 0) {
            while ($b_row = mysqli_fetch_assoc($history_result)) {
                $day_num = date('d', strtotime($b_row['booking_date']));
                $month_str = date('M', strtotime($b_row['booking_date']));
                
                $status_class = 'status-menunggu';
                if ($b_row['status'] == 'Dikonfirmasi') $status_class = 'status-dikonfirmasi';
                if ($b_row['status'] == 'Selesai') $status_class = 'status-selesai';
                if ($b_row['status'] == 'Dibatalkan') $status_class = 'status-dibatalkan';
                ?>
                <div class="history-card">
                    <div class="history-left-side">
                        <div class="date-circle">
                            <span class="day-num"><?= $day_num; ?></span>
                            <span class="month-name"><?= $month_str; ?></span>
                        </div>
                        <div class="course-info">
                            <h4><?= htmlspecialchars($b_row['program_name']); ?> — <?= htmlspecialchars($b_row['level']); ?></h4>
                            <p><?= htmlspecialchars($b_row['time_slot']); ?> &nbsp;|&nbsp; <?= htmlspecialchars($b_row['tutor']); ?> &nbsp;|&nbsp; <?= htmlspecialchars($b_row['class_type']); ?></p>
                        </div>
                    </div>
                    <div>
                        <span class="status-badge <?= $status_class; ?>"><?= htmlspecialchars($b_row['status']); ?></span>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div style='text-align: center; padding: 40px; background: white; border-radius: 12px; color: #64748b; border: 1px solid #e2e8f0;'>Belum ada riwayat kelas di kategori ini.</div>";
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