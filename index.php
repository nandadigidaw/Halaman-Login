<?php
// Mulai session supaya PHP bisa "mengingat" data antar halaman
session_start();

// Kalau user sudah login (session-nya ada), langsung lempar ke dashboard supaya orang yang sudah login ga bisa balik ke halaman login lagi
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit(); // Hentikan eksekusi kode di bawahnya
}

// Data user yang benar
$user_benar     = "admin";
$password_benar = "admin123";
$error_message = ""; // Variabel untuk menyimpan pesan error, default-nya kosong

// Proses form ketika tombol "Masuk" ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil input dari form, trim() untuk hapus spasi di awal/akhir
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");

    // Cek apakah username DAN password cocok
    if ($username === $user_benar && $password === $password_benar) {

        // Ketika login berhasil, buat session untuk menyimpan data user yang sudah login dan simpan username ke dalam session
        $_SESSION['username'] = $username;

        // Kemudian redirect ke halaman dashboard
        header("Location: dashboard.php");
        exit();

    } else {

        // Ketika login gagal, tidak perlu membuat session karena user belum berhasil login, isi pesan error untuk ditampilkan di bawah form
        $error_message = "Username atau password salah. Silakan coba lagi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    /* Deklarasi variabel warna untuk memudahkan styling dan menjaga konsistensi warna di seluruh halaman */
    :root {
      --blue-1: #e8f4fd;
      --blue-2: #c9e6f7;
      --blue-3: #90c8ee;
      --blue-4: #5aaada;
      --blue-5: #2d88be;
      --blue-6: #1a6a9a;
      --white: #ffffff;
      --text-dark: #1e3a4f;
      --text-mid: #4a7a99;  
      --text-light: #8ab4cc;
      --error: #e05555;
      --error-bg: #fdf0f0;
      --error-border: #f5c6c6;
    }

    /* Deklarasi gaya umum untuk body, termasuk font, warna latar belakang, dan tata letak untuk memusatkan konten */
    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Nunito', sans-serif;
      background: linear-gradient(135deg, #daeef9 0%, #b8dff0 40%, #ceeaf7 70%, #e4f4fb 100%);
      overflow: hidden;
      position: relative;
    }

    /* Memberikan efek blob pertama dekoratif di background */
    body::before {
      content: '';
      position: fixed;
      width: 600px; height: 600px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(144,200,238,0.35) 0%, transparent 70%);
      top: -150px; left: -150px;
      animation: floatBlob1 8s ease-in-out infinite;
    }

    /* Memberikan efek blob kedua dekoratif di background */
    body::after {
      content: '';
      position: fixed;
      width: 500px; height: 500px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(90,170,218,0.2) 0%, transparent 70%);
      bottom: -100px; right: -100px;
      animation: floatBlob2 10s ease-in-out infinite;
    }

    /* Animasi untuk membuat blob pertama dan kedua menjadi mengambang*/
    @keyframes floatBlob1 {
      0%, 100% { transform: translate(0,0) scale(1); }
      50% { transform: translate(30px, 20px) scale(1.05); }
    }
    @keyframes floatBlob2 {
      0%, 100% { transform: translate(0,0) scale(1); }
      50% { transform: translate(-20px, -30px) scale(1.08); }
    }

    /* Dekorasi tambahan berupa lingkaran kecil yang mengambang di sekitar halaman */
    .deco { position: fixed; border-radius: 50%; opacity: 0.18; pointer-events: none; }
    .deco-1 { width: 80px; height: 80px; background: var(--blue-4); top: 12%; left: 8%; animation: floatY 6s ease-in-out infinite; }
    .deco-2 { width: 40px; height: 40px; background: var(--blue-5); top: 70%; left: 5%; animation: floatY 8s ease-in-out infinite reverse; }
    .deco-3 { width: 60px; height: 60px; background: var(--blue-3); top: 20%; right: 6%; animation: floatY 7s ease-in-out infinite 1s; }
    .deco-4 { width: 30px; height: 30px; background: var(--blue-6); bottom: 15%; right: 10%; animation: floatY 5s ease-in-out infinite; }

    /* Animasi untuk membuat dekorasi tambahan menjadi mengambang secara vertikal */
    @keyframes floatY {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-18px); }
    }

    /* Gaya untuk kartu login, termasuk latar belakang transparan dengan efek blur, border, padding, dan animasi masuk */
    .card {
      background: rgba(255,255,255,0.72);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255,255,255,0.85);
      border-radius: 28px;
      padding: 52px 48px 44px;
      width: 100%;
      max-width: 420px;
      box-shadow: 0 8px 32px rgba(45,136,190,0.12), 0 2px 8px rgba(45,136,190,0.08), inset 0 1px 0 rgba(255,255,255,0.9);
      position: relative;
      z-index: 10;
      animation: cardIn 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    /* Animasi untuk membuat kartu login muncul dengan efek memudar dan naik sedikit */
    @keyframes cardIn {
      from { opacity: 0; transform: translateY(32px) scale(0.97); }
      to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* Gaya untuk avatar lingkaran dengan inisial di dalamnya, termasuk ukuran, warna, border-radius, dan animasi bayangan */
    .icon-wrap {
      width: 68px; height: 68px;
      background: linear-gradient(135deg, var(--blue-4), var(--blue-5));
      border-radius: 20px;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 24px;
      box-shadow: 0 8px 20px rgba(45,136,190,0.3);
    }
    .icon-wrap svg { width: 32px; height: 32px; fill: white; }

    /* Gaya untuk judul dan sub judul di dalam kartu login, termasuk font, ukuran, warna, dan margin */
    h1 {
      font-family: 'Playfair Display', serif;
      font-size: 1.8rem;
      color: var(--text-dark);
      text-align: center;
      margin-bottom: 6px;
    }
    .subtitle {
      text-align: center;
      color: var(--text-light);
      font-size: 0.88rem;
      margin-bottom: 28px;
    }

    /* Gaya untuk kotak pesan error */
    .error-box {
      background: var(--error-bg);
      border: 1.5px solid var(--error-border);
      border-radius: 10px;
      padding: 11px 14px;
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 9px;
      animation: shakeIn 0.4s cubic-bezier(0.36, 0.07, 0.19, 0.97);
    }
    /* Gaya untuk ikon dan teks di dalam kotak pesan error */
    .error-box svg { width: 18px; height: 18px; flex-shrink: 0; stroke: var(--error); fill: none; stroke-width: 2; stroke-linecap: round; }
    .error-box span { font-size: 0.85rem; color: var(--error); font-weight: 600; }

    /* Animasi untuk membuat kotak pesan error muncul dengan efek goyang horizontal */
    @keyframes shakeIn {
      0%  { transform: translateX(0); opacity: 0; }
      20% { transform: translateX(-6px); opacity: 1; }
      40% { transform: translateX(5px); }
      60% { transform: translateX(-4px); }
      80% { transform: translateX(3px); }
      100%{ transform: translateX(0); }
    }

    /* Gaya untuk setiap field input di dalam form, termasuk margin bawah untuk memberikan jarak antar field */
    .field { margin-bottom: 20px; }

    /* Gaya untuk label di atas setiap input, termasuk ukuran font, warna, dan transformasi teks */
    label {
      display: block;
      font-size: 0.82rem;
      font-weight: 700;
      color: var(--text-mid);
      margin-bottom: 8px;
      letter-spacing: 0.05em;
      text-transform: uppercase;
    }

    /* Gaya untuk pembungkus input, termasuk posisi relatif untuk menempatkan ikon di dalamnya */
    .input-wrap { position: relative; }
    .input-wrap .ico {
      position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
      width: 18px; height: 18px;
      stroke: var(--blue-3); fill: none; stroke-width: 2;
      stroke-linecap: round; stroke-linejoin: round;
      transition: stroke 0.2s; pointer-events: none;
    }

    /* Gaya untuk input teks dan password, termasuk ukuran, padding, border, background, font, dan transisi untuk efek fokus */
    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 13px 14px 13px 44px;
      border: 1.5px solid var(--blue-2);
      border-radius: 12px;
      background: rgba(255,255,255,0.8);
      font-family: 'Nunito', sans-serif;
      font-size: 0.95rem;
      color: var(--text-dark);
      outline: none;
      transition: border-color 0.25s, box-shadow 0.25s, background 0.25s;
    }
    /* Efek saat input diklik border ada muncul glow biru */
    input:focus {
      border-color: var(--blue-4);
      background: white;
      box-shadow: 0 0 0 3px rgba(90,170,218,0.18);
    }

    /* Kalau ada error, border input berubah jadi erah muda */
    .input-error input { border-color: var(--error-border); }

    /* Deklarasi gaya utama untuk tombol "Masuk" */
    button[type="submit"] {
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
      letter-spacing: 0.04em;
      box-shadow: 0 6px 20px rgba(45,136,190,0.35);
      transition: transform 0.15s, box-shadow 0.15s, filter 0.15s;
    }

    /* Saat tombol di hover, tombol naik sedikit dan shadow makin besar supaya terasa "terangkat" */
    button[type="submit"]:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(45,136,190,0.42);
      filter: brightness(1.05);
    }

    /* Saat tombol di klik, tombol kembali ke posisi semula untuk memberikan feel ditekan */
    button[type="submit"]:active { transform: translateY(0); }

  </style>
</head>
<body>
    
  <!--Lingkaran-lingkaran dekoratif tambahan yang mengambang di sekitar halaman -->
  <div class="deco deco-1"></div>
  <div class="deco deco-2"></div>
  <div class="deco deco-3"></div>
  <div class="deco deco-4"></div>

  <!-- Kartu utama yang berisi seluruh konten form login -->
  <div class="card">

    <!-- Avatar lingkaran dengan ikon user di dalamnya -->
    <div class="icon-wrap">
      <svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
    </div>

    <h1>Selamat Datang</h1>
    <p class="subtitle">Masuk ke akun kamu untuk melanjutkan</p>

    <!-- Kotak error hanya ditampilkan kalau variabel $error_message tidak kosong, htmlspecialchars() dipakai untuk keamanan: mengubah karakter berbahaya seperti < dan > supaya tidak bisa dipakai untuk serangan XSS (Cross-Site Scripting) -->
    <?php if ($error_message): ?>
    <div class="error-box">
      <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
      <span><?= htmlspecialchars($error_message) ?></span>
    </div>
    <?php endif; ?>

    <!-- Form dikirim ke index.php (file ini sendiri) pakai method POST, data form akan diproses oleh kode PHP di bagian atas file ini. -->
    <form method="POST" action="index.php">

      <!-- Kalau ada error, class 'input-error' ditambahkan supaya border input jadi merah -->
      <div class="field <?= $error_message ? 'input-error' : '' ?>">
        <label for="username">Username</label>
        <div class="input-wrap">

          <!-- value diisi ulang dari $_POST supaya teks yang sudah diketik tidak hilang ketika login gagal dan halaman di-reload -->
          <input type="text" id="username" name="username"
                 placeholder="Masukkan username"
                 value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                 autocomplete="username" required />
        
          <!-- Ikon user di dalam input username -->
          <svg class="ico" viewBox="0 0 24 24">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
            <circle cx="12" cy="7" r="4"/>
          </svg>
        </div>
      </div>

      <!-- Sama seperti field username tapi type="password" supaya teks yang diketik otomatis disembunyikan jadi titik-titik. -->
      <div class="field <?= $error_message ? 'input-error' : '' ?>">
        <label for="password">Password</label>
        <div class="input-wrap">
          <input type="password" id="password" name="password"
                 placeholder="Masukkan password"
                 autocomplete="current-password" required />

          <!-- Ikon gembok di sisi kiri input -->
          <svg class="ico" viewBox="0 0 24 24">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
          </svg>
        </div>
      </div>

      <!-- Tombol submit. Saat diklik, form akan dikirim ke server dan kode PHP di atas akan memproses username dan password. -->
      <button type="submit">Masuk</button>
    </form>

  </div>

</body>
</html>