<?php
// Wajib dipanggil di setiap halaman yang pakai session supaya PHP bisa membaca dan melanjutkan data session yang sudah dibuat sebelumnya
session_start();

// Mengeck apakah session 'username' ada (artinya user sudah login), kalau belum ada session dipaksa redirect ke halaman login, tidak boleh langsung akses dashboard hanya dengan mengetik URL-nya
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit(); // Hentikan eksekusi kode di bawahnya
}

// Kalau sudah lolos cek di atas, ambil nama user dari session dan simpan ke variabel lokal supaya mudah dipakai di HTML
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    /* Deklarasi variabel warna supaya warna konsisten di seluruh halaman dan mudah diubah cukup dari satu tempat saja */
    :root {
      --blue-1: #e8f4fd;
      --blue-2: #c9e6f7;
      --blue-3: #90c8ee;
      --blue-4: #5aaada;
      --blue-5: #2d88be;
      --blue-6: #1a6a9a;
      --text-dark: #1e3a4f;
      --text-mid: #4a7a99;
      --text-light: #8ab4cc;
    }

    /* Deklarasi gaya umum untuk body, termasuk font, warna latar belakang, dan tata letak flexbox untuk memusatkan kartu di tengah layar */
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Nunito', sans-serif;
      background: linear-gradient(135deg, #daeef9 0%, #b8dff0 40%, #ceeaf7 70%, #e4f4fb 100%);
      position: relative;
      overflow: hidden;
    }

    /* Memberikan efek blob pertama dekoratif di background pojok kiri atas */
    body::before {
      content: '';
      position: fixed;
      width: 600px; height: 600px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(144,200,238,0.35) 0%, transparent 70%);
      top: -150px; left: -150px;
      animation: floatBlob1 8s ease-in-out infinite;
    }

    /* Memberikan efek blob kedua dekoratif di background pojok kanan bawah */
    body::after {
      content: '';
      position: fixed;
      width: 500px; height: 500px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(90,170,218,0.2) 0%, transparent 70%);
      bottom: -100px; right: -100px;
      animation: floatBlob2 10s ease-in-out infinite;
    }

    /* Animasi untuk membuat blob pertama mengambang dengan gerakan diagonal */
    @keyframes floatBlob1 {
      0%, 100% { transform: translate(0,0) scale(1); }
      50% { transform: translate(30px,20px) scale(1.05); }
    }

    /* Animasi untuk membuat blob kedua mengambang ke arah berlawanan */
    @keyframes floatBlob2 {
      0%, 100% { transform: translate(0,0) scale(1); }
      50% { transform: translate(-20px,-30px) scale(1.08); }
    }

    /* Gaya untuk kartu dashboard, menggunakan latar belakang transparan dengan efek blur, border, padding, dan animasi masuk */
    .card {
      background: rgba(255,255,255,0.72);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255,255,255,0.85);
      border-radius: 28px;
      padding: 52px 48px 44px;
      width: 100%;
      max-width: 440px;
      text-align: center;
      box-shadow: 0 8px 32px rgba(45,136,190,0.12), inset 0 1px 0 rgba(255,255,255,0.9);
      position: relative;
      z-index: 10;
      animation: cardIn 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    /* Animasi untuk membuat kartu muncul dengan efek memudar dan naik sedikit */
    @keyframes cardIn {
      from { opacity: 0; transform: translateY(32px) scale(0.97); }
      to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* Gaya untuk avatar lingkaran yang menampilkan inisial huruf pertama username, dengan gradasi warna biru dan bayangan untuk kesan melayang */
    .avatar {
      width: 80px; height: 80px;
      background: linear-gradient(135deg, var(--blue-4), var(--blue-5));
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 20px;
      box-shadow: 0 8px 24px rgba(45,136,190,0.3);
      font-size: 2rem;
      font-weight: 800;
      color: white;
      letter-spacing: -1px;
    }

    /* Gaya untuk badge "Login Berhasil" di bawah avatar */
    .badge {
      display: inline-block;
      background: var(--blue-1);
      color: var(--blue-5);
      font-size: 0.75rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 4px 12px;
      border-radius: 20px;
      margin-bottom: 14px;
    }

    /* Gaya untuk judul utama halaman dashboard */
    h1 {
      font-family: 'Playfair Display', serif;
      font-size: 1.75rem;
      color: var(--text-dark);
      margin-bottom: 8px;
    }

    /* Gaya untuk teks sapaan di bawah judul, username dicetak tebal berwarna biru */
    .welcome-text {
      color: var(--text-mid);
      font-size: 0.92rem;
      line-height: 1.6;
      margin-bottom: 32px;
    }
    .welcome-text strong { color: var(--blue-5); }

    /* Gaya untuk kotak info yang menampilkan username aktif, berisi ikon user di sisi kiri dan teks info di sisi kanan */
    .info-row {
      background: var(--blue-1);
      border: 1.5px solid var(--blue-2);
      border-radius: 14px;
      padding: 14px 18px;
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 28px;
      text-align: left;
    }

    /* Gaya untuk ikon SVG di dalam kotak info */
    .info-row svg { width: 20px; height: 20px; stroke: var(--blue-4); fill: none; stroke-width: 2; stroke-linecap: round; flex-shrink: 0; }

    /* Gaya untuk label kecil "Username aktif" di atas nilai username */
    .info-row .info-label { font-size: 0.75rem; font-weight: 700; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.06em; }

    /* Gaya untuk nilai username yang ditampilkan lebih besar dan tebal */
    .info-row .info-value { font-size: 0.95rem; font-weight: 700; color: var(--text-dark); }

    /* Gaya utama untuk tombol logout, tampilannya sama dengan tombol "Masuk" di halaman login supaya tampilan konsisten antar halaman */
    .btn-logout {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, var(--blue-4) 0%, var(--blue-5) 100%);
      color: white;
      font-family: 'Nunito', sans-serif;
      font-size: 1rem;
      font-weight: 700;
      border: none;
      border-radius: 14px;
      cursor: pointer;
      text-decoration: none;
      letter-spacing: 0.04em;
      box-shadow: 0 6px 20px rgba(45,136,190,0.35);
      transition: transform 0.15s, box-shadow 0.15s, filter 0.15s;
    }

    /* Saat tombol di-hover, tombol naik sedikit dan shadow makin besar supaya terasa "terangkat" sama seperti tombol di halaman login */
    .btn-logout:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(45,136,190,0.42);
      filter: brightness(1.05);
    }

    /* Gaya untuk ikon panah keluar di dalam tombol logout */
    .btn-logout svg { width: 18px; height: 18px; stroke: white; fill: none; stroke-width: 2.5; stroke-linecap: round; }
  </style>
</head>
<body>

  <div class="card">

    <!-- Gaya untuk avatar lingkaran, strtoupper() untuk huruf kapital, substr() untuk ambil 1 karakter pertama saja dari username sebagai inisial -->
    <div class="avatar"><?= strtoupper(substr($username, 0, 1)) ?></div>

    <!-- Badge konfirmasi yang muncul setelah login berhasil -->
    <span class="badge">✓ Login Berhasil</span>

    <h1>Dashboard</h1>

    <!-- Tampilkan sapaan dengan nama user, htmlspecialchars() dipakai untuk keamanan mencegah serangan XSS dengan mengubah karakter berbahaya seperti < dan > -->
    <p class="welcome-text">
      Halo, <strong><?= htmlspecialchars($username) ?></strong>!<br>
      Kamu berhasil masuk ke sistem.
    </p>

    <!-- Kotak info yang menampilkan username yang sedang aktif saat ini -->
    <div class="info-row">
      <!-- Ikon user di sisi kiri kotak info -->
      <svg viewBox="0 0 24 24">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
        <circle cx="12" cy="7" r="4"/>
      </svg>
      <div>
        <div class="info-label">Username aktif</div>
        <!-- htmlspecialchars() dipakai lagi di sini sebagai lapisan keamanan tambahan saat menampilkan data dari session ke HTML -->
        <div class="info-value"><?= htmlspecialchars($username) ?></div>
      </div>
    </div>

    <!-- Tombol logout menggunakan tag <a> biasa yang mengarah ke logout.php, tidak perlu form POST karena logout hanya butuh mengakhiri session -->
    <a href="logout.php" class="btn-logout">
      <!-- Ikon panah keluar di sisi kiri teks tombol -->
      <svg viewBox="0 0 24 24">
        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
        <polyline points="16 17 21 12 16 7"/>
        <line x1="21" y1="12" x2="9" y2="12"/>
      </svg>
      Keluar / Logout
    </a>

  </div>

</body>
</html>