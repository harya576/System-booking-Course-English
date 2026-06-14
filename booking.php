<?php
include 'koneksi.php';

if (isset($_POST['submit_booking'])) {
    $nama        = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $whatsapp    = mysqli_real_escape_string($conn, $_POST['whatsapp']);
    $email       = mysqli_real_escape_string($conn, $_POST['email']);
    $program_id  = intval($_POST['program_kursus']);
    $level       = mysqli_real_escape_string($conn, $_POST['level']);
    $class_type  = mysqli_real_escape_string($conn, $_POST['tipe_kelas']);
    $schedule_id = intval($_POST['jadwal_sesi']);
    $catatan     = mysqli_real_escape_string($conn, $_POST['catatan']);
    $booking_date = date('Y-m-d'); 

    $insert_query = "INSERT INTO bookings (full_name, whatsapp, email, program_id, level, class_type, schedule_id, notes, booking_date, status) 
                     VALUES ('$nama', '$whatsapp', '$email', '$program_id', '$level', '$class_type', '$schedule_id', '$catatan', '$booking_date', 'Menunggu')";

    if (mysqli_query($conn, $insert_query)) {
        echo "<script>alert('Booking Berhasil Diajukan!'); window.location.href='jadwal.php';</script>";
    } else {
        echo "<script>alert('Gagal: " . mysqli_error($conn) . "');</script>";
    }
}

$selected_program_id = isset($_GET['program_id']) ? intval($_GET['program_id']) : '';
$programs_dropdown   = mysqli_query($conn, "SELECT * FROM programs");

$schedules_query = mysqli_query($conn, "SELECT s.*, p.name AS program_name FROM schedules s JOIN programs p ON s.program_id = p.id");
$schedules_data = [];
while ($s_row = mysqli_fetch_assoc($schedules_query)) { $schedules_data[] = $s_row; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>English Pro Center - Booking Kursus</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f4f8fb; color: #2c3e50; min-height: 100vh; }
        
        nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 8%; background: #1a73e8; color: white; }
        nav .logo { font-size: 22px; font-weight: bold; }
        nav ul { display: flex; list-style: none; gap: 30px; }
        nav ul li a { color: white; text-decoration: none; font-size: 14px; opacity: 0.8; }
        nav ul li a.active { font-weight: bold; border-bottom: 2px solid white; padding-bottom: 5px; opacity: 1; }
        .profile-area { display: flex; align-items: center; gap: 10px; text-decoration: none; color: white; }
        .avatar { background: #e8f0fe; color: #1a73e8; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }

        /* --- JUMBOTRON BOOKING DENGAN BACKGROUND GAMBAR + GRADIENT --- */
        .hero-header { 
            background: linear-gradient(135deg, rgba(26, 115, 232, 0.85) 0%, rgba(21, 87, 176, 0.95) 100%), 
                        url('https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=1200&q=80'); 
            background-size: cover;
            background-position: center;
            color: white; 
            padding: 70px 8% 150px 8%; 
            text-align: center; 
        }
        .hero-header h1 { font-size: 32px; font-weight: 600; margin-bottom: 10px; text-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        .hero-header p { font-size: 15px; opacity: 0.9; }

        .form-container { max-width: 55%; margin: -80px auto 40px auto; position: relative; z-index: 10; width: 100%; }
        .card-form { background: white; border-radius: 16px; border: 1px solid #e2e8f0; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .form-section-title { margin-bottom: 30px; border-bottom: 2px solid #f1f5f9; padding-bottom: 15px; }
        .form-section-title h2 { font-size: 20px; color: #1e293b; font-weight: 600; }
        .form-section-title p { font-size: 13px; color: #64748b; margin-top: 4px; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px 25px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group-full { grid-column: span 2; display: flex; flex-direction: column; gap: 8px; }
        .form-group label, .schedule-container label.title-label { font-size: 11px; font-weight: bold; color: #1a73e8; text-transform: uppercase; }
        .form-group input, .form-group select, .form-group textarea { padding: 12px 16px; border: 1px solid #dce4ec; border-radius: 8px; background-color: #f8fafc; font-size: 14px; outline: none; }
        .form-group textarea { resize: vertical; height: 110px; }

        .schedule-container { grid-column: span 2; display: flex; flex-direction: column; gap: 10px; }
        .schedule-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; }
        .schedule-box { position: relative; }
        .schedule-box input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
        .schedule-box label { display: block; background: #f8fafc; border: 1px solid #dce4ec; padding: 16px; text-align: center; border-radius: 10px; cursor: pointer; }
        .schedule-box label strong { display: block; font-size: 14px; color: #1a73e8; margin-bottom: 4px; }
        .schedule-box label span { font-size: 12px; color: #64748b; }
        .schedule-box input[type="radio"]:checked + label { background: #1a73e8; border-color: #1a73e8; }
        .schedule-box input[type="radio"]:checked + label strong { color: white; }
        .schedule-box input[type="radio"]:checked + label span { color: rgba(255,255,255,0.85); }

        .form-actions { display: flex; justify-content: flex-end; gap: 15px; margin-top: 15px; padding-top: 20px; border-top: 1px solid #f1f5f9; }
        .btn-cancel { background: white; color: #64748b; border: 1px solid #dce4ec; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-size: 14px; }
        .btn-submit { background: #1a73e8; color: white; border: none; padding: 12px 32px; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 14px; }
        
        footer { background: #0c4cb0; color: white; padding: 25px 8%; display: flex; justify-content: space-between; align-items: center; font-size: 13px; margin-top: 40px; }
        footer ul { display: flex; list-style: none; gap: 25px; }
        footer ul li a { color: white; text-decoration: none; opacity: 0.8; }
    </style>
</head>
<body>

<nav>
    <div class="logo">English<span>Pro Center</span></div>
    <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="booking.php" class="active">Booking</a></li>
        <li><a href="pengajar.php">Pengajar</a></li>
        <li><a href="jadwal.php">Jadwal Saya</a></li>
    </ul>
    <a href="profil.php" class="profile-area">
        <div class="avatar">HRS</div>
        <span style="font-size: 14px; opacity: 0.9;">Harya Rachmat Suzana</span>
    </a>
</nav>

<div class="hero-header">
    <h1>Langkah Awal Suksesmu</h1>
    <p>Silakan lengkapi formulir pendaftaran untuk mengamankan slot sesi belajar bahasa Inggrismu.</p>
</div>

<div class="form-container">
    <div class="card-form">
        <div class="form-section-title">
            <h2>Formulir Booking Kursus</h2>
            <p>Pastikan data kontak dan program yang Anda pilih sudah benar</p>
        </div>
        
        <form action="booking.php" method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
                </div>
                <div class="form-group">
                    <label>Nomor WhatsApp</label>
                    <input type="text" name="whatsapp" placeholder="Contoh: 08xxxxxxxxxx" required>
                </div>
                <div class="form-group">
                    <label>Alamat Email</label>
                    <input type="email" name="email" placeholder="contoh@email.com" required>
                </div>
                <div class="form-group">
                    <label>Pilihan Program Kursus</label>
                    <select name="program_kursus" required>
                        <option value="">— Pilih Program —</option>
                        <?php while($p = mysqli_fetch_assoc($programs_dropdown)): ?>
                            <option value="<?= $p['id']; ?>" <?= $selected_program_id == $p['id'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($p['name']); ?> (<?= htmlspecialchars($p['level']); ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Target Level Belajar</label>
                    <select name="level" required>
                        <option value="">— Pilih Tingkatan —</option>
                        <option value="Basic">Basic</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Metode Pertemuan Kelas</label>
                    <select name="tipe_kelas" required>
                        <option value="Online (Zoom)">Online (Zoom)</option>
                        <option value="Offline (Tatap Muka)">Offline (Tatap Muka)</option>
                    </select>
                </div>
                <div class="schedule-container">
                    <label class="title-label">Pilih Jadwal Sesi Hari</label>
                    <div class="schedule-grid">
                        <?php foreach($schedules_data as $index => $sch): ?>
                            <div class="schedule-box">
                                <input type="radio" name="jadwal_sesi" value="<?= $sch['id']; ?>" id="sesi_<?= $sch['id']; ?>" <?= $index === 0 ? 'required' : ''; ?>>
                                <label for="sesi_<?= $sch['id']; ?>">
                                    <strong><?= htmlspecialchars($sch['day_name']); ?></strong>
                                    <span><?= htmlspecialchars($sch['time_slot']); ?></span>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="form-group-full">
                    <label>Catatan Tambahan</label>
                    <textarea name="catatan" placeholder="Tulis catatan request khusus di sini..."></textarea>
                </div>
            </div>
            <div class="form-actions">
                <a href="index.php" class="btn-cancel">Batal</a>
                <button type="submit" name="submit_booking" class="btn-submit">Konfirmasi Pemesanan</button>
            </div>
        </form>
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