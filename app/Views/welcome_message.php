<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#153d32">
  <meta name="description" content="AGROHUB — Pusat Informasi dan Pemasaran Hasil Pertanian. Kelola anggota, harga, panen, penjualan, laporan, dan distribusi secara lebih mudah.">
  <meta name="application-name" content="AGROHUB">
  <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <title>AGROHUB — Pusat Informasi & Pemasaran Pertanian</title>
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
  <svg aria-hidden="true" style="position:absolute;width:0;height:0;overflow:hidden" xmlns="http://www.w3.org/2000/svg">
    <symbol id="i-leaf" viewBox="0 0 24 24"><path d="M20.5 3.5C12 3.8 6.7 5.2 4.1 9.2c-2.2 3.3-.6 7.5 2.8 8.2 2.5.5 4.3-1.1 5.3-3.4M4 21c3-6.2 7.6-9.7 13.5-12.4M13 4c1.9 1.7 3.3 4.1 3.4 7" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/></symbol>
    <symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.7"/><rect x="14" y="3" width="7" height="7" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.7"/><rect x="3" y="14" width="7" height="7" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.7"/><rect x="14" y="14" width="7" height="7" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.7"/></symbol>
    <symbol id="i-users" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m17 0v-2a4 4 0 0 0-3-3.9M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8-8.8a4 4 0 0 1 0 7.7" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7"/></symbol>
    <symbol id="i-tag" viewBox="0 0 24 24"><path d="M20.6 13.4 13 21a2 2 0 0 1-2.8 0L3 13.8V4h9.8l7.8 7.8a1.2 1.2 0 0 1 0 1.6Z" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.7"/><circle cx="7.5" cy="8.5" r="1.2" fill="currentColor"/></symbol>
    <symbol id="i-basket" viewBox="0 0 24 24"><path d="m3 10 2 10h14l2-10H3Zm3 0 3-6m9 6-3-6M8 13v4m4-4v4m4-4v4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/></symbol>
    <symbol id="i-cart" viewBox="0 0 24 24"><path d="M3 4h2l2.2 11.1a2 2 0 0 0 2 1.6h8.7a2 2 0 0 0 1.9-1.5L21 8H6m4 12h.01M18 20h.01" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/></symbol>
    <symbol id="i-chart" viewBox="0 0 24 24"><path d="M3 3v18h18M8 15l4-4 3 3 6-7" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/></symbol>
    <symbol id="i-box" viewBox="0 0 24 24"><path d="m12 3 9 5-9 5-9-5 9-5Zm-9 5v9l9 5 9-5V8m-9 5v9" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="1.7"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.8" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 5 5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.8"/></symbol>
    <symbol id="i-bell" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12h4" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14m-7-7h14" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"/></symbol>
    <symbol id="i-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/><path d="M16 3v4M8 3v4M3 10h18" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7"/></symbol>
    <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/></symbol>
    <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"/></symbol>
    <symbol id="i-close" viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"/></symbol>
  </svg>

  <dialog class="welcome-dialog" id="welcomeDialog" aria-labelledby="welcomeDialogTitle">
    <span class="eyebrow">SELAMAT DATANG</span>
    <h2 id="welcomeDialogTitle">Selamat datang di AGROHUB</h2>
    <p>Temukan informasi harga, catat hasil panen, dan ikuti distribusi sarana pertanian dalam satu ruang digital.</p>
    <button class="primary-button" id="welcomeDialogClose" type="button">Mulai menjelajah <svg><use href="#i-arrow"/></svg></button>
  </dialog>

  <section class="landing-screen" id="landingScreen">
    <header class="landing-nav">
      <a class="landing-brand" href="#landingScreen"><span class="brand-mark"><img src="<?= base_url('favicon.ico') ?>" alt="Logo AGROHUB"></span><span>AGRO<span>HUB</span></span></a>
      <nav class="landing-links" aria-label="Navigasi landing"><a href="#landingFeatures">Fitur</a><a href="#landingAbout">Tentang kami</a><a href="#landingPhotos">Cerita petani</a></nav>
      <div class="landing-actions"><button class="landing-login" type="button" data-open-auth="login">Masuk</button><button class="landing-start" type="button" data-start>Mulai <svg><use href="#i-arrow"/></svg></button></div>
    </header>
    <main>
      <section class="landing-hero" id="landingAbout">
        <div class="landing-image" aria-hidden="true"></div>
        <div class="landing-hero-copy">
          <span class="landing-kicker"><span></span> TUMBUH BERSAMA PETANI INDONESIA</span>
          <p class="landing-overline">PUSAT INFORMASI & PEMASARAN HASIL PERTANIAN</p>
          <h1>Panen lebih baik.<br><em>Hidup lebih sejahtera.</em></h1>
          <p class="landing-description">Ruang digital untuk petani dan koperasi: dapatkan informasi harga, catat hasil panen, dan jangkau pasar dengan lebih mudah.</p>
          <button class="landing-start landing-start-large" type="button" data-start>Mulai sekarang <svg><use href="#i-arrow"/></svg></button>
          <div class="landing-trust"><div class="avatar-stack"><span>PT</span><span>KT</span><span>AH</span></div><span><strong>Ruang tumbuh untuk semua</strong><small>Petani · Koperasi · Pasar</small></span></div>
        </div>
        <div class="landing-photo-note"><span class="photo-pulse"></span> Dari lahan, untuk masa depan</div>
        <div class="landing-scroll">JELAJAHI AGROHUB <span></span></div>
      </section>
      <section class="landing-features" id="landingFeatures">
        <div class="landing-section-title"><span class="eyebrow">SEMUA DALAM SATU TEMPAT</span><h2>Ekosistem yang tumbuh bersama Anda.</h2><p>Dari benih ditanam hingga hasil panen menemukan pembelinya.</p></div>
        <div class="feature-photo-grid" id="landingPhotos">
          <article class="feature-photo feature-photo-one"><div><span>01 · HASIL PANEN</span><h3>Panen segar, nilai lebih jelas.</h3><p>Ambil keputusan dengan informasi komoditas yang lebih transparan.</p></div></article>
          <article class="feature-photo feature-photo-two"><div><span>02 · KOMODITAS LOKAL</span><h3>Dari kebun menuju pasar.</h3><p>Catat hasil dan hubungkan panen dengan peluang penjualan.</p></div></article>
          <article class="feature-photo feature-photo-three"><div><span>03 · PERTANIAN BERKELANJUTAN</span><h3>Merawat tanah, menjaga masa depan.</h3><p>Dukung praktik pertanian yang lebih sehat dan berkelanjutan.</p></div></article>
        </div>
      </section>
      <footer class="landing-footer"><a class="landing-brand" href="#landingScreen"><span class="brand-mark"><img src="<?= base_url('favicon.ico') ?>" alt="Logo AGROHUB"></span><span>AGRO<span>HUB</span></span></a><span>© 2025 AGROHUB · Tumbuh bersama, panen lebih sejahtera.</span></footer>
    </main>
  </section>

  <div class="auth-screen" id="authScreen" aria-hidden="true">
    <div class="auth-image">
      <div class="auth-image-overlay"></div>
      <a class="landing-brand auth-brand" href="#landingScreen"><span class="brand-mark"><img src="<?= base_url('favicon.ico') ?>" alt="Logo AGROHUB"></span><span>AGRO<span>HUB</span></span></a>
      <div class="auth-image-caption"><span class="eyebrow">DARI PETANI, OLEH PETANI</span><h2>Setiap panen punya cerita. Mari tumbuh bersama.</h2><p>Informasi dan kesempatan yang lebih dekat untuk pertanian Indonesia.</p></div>
      <span class="auth-photo-credit">Bertumbuh bersama komunitas tani</span>
    </div>
    <div class="auth-panel-wrap">
      <button class="auth-close" type="button" id="closeAuth" aria-label="Kembali ke beranda"><svg><use href="#i-close"/></svg></button>
      <div class="auth-panel">
        <div class="auth-heading"><span class="eyebrow" id="authEyebrow">SELAMAT DATANG KEMBALI</span><h1 id="authTitle">Masuk ke AGROHUB</h1><p id="authSubtitle">Pilih akun dan lanjutkan aktivitas pertanian Anda.</p></div>
        <div class="auth-tabs" id="authTabs"><button class="auth-tab active" type="button" data-role="petani">Masuk sebagai Petani</button><button class="auth-tab" type="button" data-role="admin">Admin</button></div>
        <form id="loginForm">
          <div class="form-field"><label for="loginEmail">Email</label><input id="loginEmail" type="email" autocomplete="username" required placeholder="nama@email.com"></div>
          <div class="form-field"><label for="loginPassword">Kata sandi</label><input id="loginPassword" type="password" autocomplete="current-password" required placeholder="Masukkan kata sandi"></div>
          <p class="auth-error" id="loginError" role="alert"></p>
          <button class="auth-submit" type="submit">Masuk <svg><use href="#i-arrow"/></svg></button>
        </form>
        <div class="auth-divider"><span>belum punya akun?</span></div>
        <button class="auth-register-link" id="showRegistration" type="button">Daftar sebagai petani <svg><use href="#i-arrow"/></svg></button>
        <p class="demo-note"><strong>Mode demo:</strong> Admin <code>admin@agrohub.id</code> · kata sandi <code>admin123</code>. Akun dan data tersimpan di browser ini saja.</p>
        <form id="registrationForm" hidden>
          <div class="registration-heading"><button class="auth-back" id="backToLogin" type="button">← Kembali ke masuk</button><h2>Daftar sebagai petani</h2><p>Lengkapi data diri untuk bergabung dengan koperasi.</p></div>
          <div class="registration-grid">
            <div class="form-field"><label for="regName">Nama lengkap</label><input id="regName" name="name" autocomplete="name" required placeholder="Nama sesuai identitas"></div>
            <div class="form-field"><label for="regCity">Kota / Kabupaten</label><input id="regCity" name="city" autocomplete="address-level2" required placeholder="Contoh: Kabupaten Bandung"></div>
            <div class="form-field"><label for="regNik">NIK (16 digit)</label><input id="regNik" name="nik" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" required placeholder="Masukkan 16 digit NIK"></div>
            <div class="form-field"><label for="regKk">Nomor Kartu Keluarga (16 digit)</label><input id="regKk" name="kk" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" required placeholder="Masukkan 16 digit nomor KK"></div>
            <div class="form-field"><label for="regPhone">Nomor telepon</label><input id="regPhone" name="phone" type="tel" autocomplete="tel" required placeholder="Contoh: 08xxxxxxxxxx"></div>
            <div class="form-field"><label for="regEmail">Email</label><input id="regEmail" name="email" type="email" autocomplete="email" required placeholder="nama@email.com"></div>
            <div class="form-field registration-wide"><label for="regPassword">Buat kata sandi (minimal 8 karakter)</label><input id="regPassword" name="password" type="password" minlength="8" autocomplete="new-password" required placeholder="Minimal 8 karakter"></div>
          </div>
          <p class="privacy-note">Untuk demo ini, NIK dan nomor KK hanya divalidasi dan tidak disimpan. Jangan masukkan data identitas asli sebelum layanan memiliki server dan perlindungan data yang aman.</p>
          <p class="auth-error" id="registrationError" role="alert"></p>
          <button class="auth-submit" type="submit">Daftar & masuk <svg><use href="#i-arrow"/></svg></button>
        </form>
      </div>
    </div>
  </div>

  <div class="app" id="dashboardApp" hidden>
    <aside class="sidebar" id="sidebar">
      <a class="brand" href="#overview" aria-label="AGROHUB beranda">
        <span class="brand-mark"><img src="<?= base_url('favicon.ico') ?>" alt="Logo AGROHUB"></span>
        <span><span class="brand-name">AGRO<span>HUB</span></span><span class="brand-caption">TUMBUH BERSAMA PETANI</span></span>
      </a>
      <div class="nav-label">Menu utama</div>
      <nav class="nav-list" aria-label="Navigasi utama">
        <a class="nav-link active" href="#overview"><svg><use href="#i-grid"/></svg><span>Ringkasan</span></a>
        <a class="nav-link" id="memberNavLink" href="#anggota" hidden><svg><use href="#i-users"/></svg><span>Data Anggota</span></a>
        <a class="nav-link" href="#harga"><svg><use href="#i-tag"/></svg><span>Informasi Harga</span></a>
        <a class="nav-link" href="#panen"><svg><use href="#i-basket"/></svg><span>Hasil Panen</span></a>
        <details class="nav-group" id="moreNavigation">
          <summary class="nav-more-toggle"><svg><use href="#i-menu"/></svg><span>Lainnya</span><svg class="nav-more-chevron"><use href="#i-arrow"/></svg></summary>
          <div class="nav-sublist">
            <a class="nav-link" href="#penjualan"><svg><use href="#i-cart"/></svg><span>Penjualan</span></a>
            <a class="nav-link" href="#laporan"><svg><use href="#i-chart"/></svg><span>Laporan Koperasi</span></a>
            <a class="nav-link" href="#distribusi"><svg><use href="#i-box"/></svg><span>Distribusi Saprotan</span></a>
            <a class="nav-link" href="#pupuk-gratis"><svg><use href="#i-leaf"/></svg><span>Pupuk Gratis</span></a>
            <a class="nav-link" id="databaseNavLink" href="#database" hidden><svg><use href="#i-box"/></svg><span>Database</span></a>
            <a class="nav-link" id="profileNavLink" href="#profilSaya" hidden><svg><use href="#i-users"/></svg><span>Profil Saya</span></a>
          </div>
        </details>
      </nav>
      <div class="sidebar-bottom">
        <div class="eco-card">
          <div class="eco-icon"><svg><use href="#i-leaf"/></svg></div>
          <strong>Tanam lebih lestari</strong>
          <p>Temukan pupuk dan pestisida alami untuk pertanian yang lebih sehat.</p>
        </div>
        <button class="profile-mini" id="profileMiniButton" type="button" aria-label="Lihat profil petani">
          <div class="avatar" id="profileAvatar">SA</div>
          <div><strong id="profileName">Siti Aminah</strong><small id="profileRole">Pengurus Koperasi</small></div>
        </button>
      </div>
    </aside>

    <main class="main">
      <header class="topbar">
        <div class="page-context">
          <button class="menu-toggle" id="menuToggle" aria-label="Buka menu"><svg width="21" height="21"><use href="#i-menu"/></svg></button>
          <div><h1>Pusat Informasi & Pemasaran</h1><p>Koperasi Tani Sejahtera · Kab. Bandung</p></div>
        </div>
        <div class="top-actions">
          <label class="search-wrap"><svg><use href="#i-search"/></svg><input id="globalSearch" type="search" placeholder="Cari di halaman ini..." aria-label="Cari data"></label>
          <button class="icon-button" id="notificationButton" aria-label="Notifikasi"><svg><use href="#i-bell"/></svg><span class="notice-dot"></span></button>
          <button class="primary-button" id="openLoginFromApp" type="button">Masuk</button>
          <button class="primary-button" id="addRecordButton"><svg><use href="#i-plus"/></svg>Tambah Data</button>
          <button class="secondary-button logout-button" id="logoutButton" type="button" hidden>Keluar</button>
        </div>
      </header>

      <div class="content">
        <section id="overview">
          <div class="welcome-row" data-dynamic-welcome>
            <div><div class="eyebrow">Rabu, 18 Juni 2025</div><h2>Selamat pagi, Bu Siti!</h2><p>Berikut perkembangan koperasi dan aktivitas pertanian hari ini.</p></div>
            <div class="date-chip"><svg><use href="#i-calendar"/></svg> <span id="welcomePeriod">Periode</span></div>
          </div>

          <div class="hero" id="homeHero">
            <div class="hero-slides" aria-hidden="true">
              <img class="hero-slide hero-slide-government is-active" src="<?= base_url('images/agrohub-lahan-pemerintah.jpg') ?>" alt="">
              <img class="hero-slide hero-slide-pointing" src="<?= base_url('images/agrohub-petani.jpg') ?>" alt="">
              <img class="hero-slide" src="<?= base_url('images/agrohub-achievement-harvest.jpg') ?>" alt="">
              <img class="hero-slide" src="<?= base_url('images/agrohub-achievement-rice.jpg') ?>" alt="">
              <img class="hero-slide" src="<?= base_url('images/agrohub-achievement-market.jpg') ?>" alt="">
            </div>
            <div class="hero-copy">
              <h2>Hasil bumi terbaik, langsung dari tangan petani.</h2>
              <p>Kelola koperasi, pantau harga, dan hubungkan panen anggota ke pasar dalam satu tempat.</p>
              <a class="hero-link" href="#harga">Jelajahi harga komoditas <svg><use href="#i-arrow"/></svg></a>
            </div>
            <div class="hero-slide-indicators" aria-hidden="true">
              <span class="is-active"></span><span></span><span></span><span></span><span></span>
            </div>
          </div>

          <section class="achievement-section" aria-labelledby="achievementTitle">
            <div class="achievement-heading"><div><span class="eyebrow">ARAH BERSAMA</span><h2 id="achievementTitle">Masa depan tani dibangun dari kerja nyata.</h2><p>Ini beberapa hal yang sedang kami upayakan bersama petani.</p></div></div>
            <div class="achievement-grid">
              <article class="achievement-card achievement-card-feature">
                <img src="<?= base_url('images/agrohub-achievement-harvest.jpg') ?>" alt="Petani mengumpulkan hasil panen di kebun" loading="lazy">
                <div class="achievement-copy"><span class="achievement-label">TARGET KEMITRAAN</span><h3>Menjadi distributor pemerintah terbaik</h3><p>Penyaluran bantuan tani yang transparan, tepat waktu, dan tepat sasaran.</p><a class="achievement-credit" href="https://unsplash.com/photos/man-in-gray-hoodie-and-black-pants-holding-brown-cardboard-box-xDwEa2kaeJA" target="_blank" rel="noopener noreferrer">Foto: Tim Mossholder · Unsplash</a></div>
              </article>
              <article class="achievement-card">
                <img src="<?= base_url('images/agrohub-achievement-rice.jpg') ?>" alt="Petani sedang memanen padi" loading="lazy">
                <div class="achievement-copy"><span class="achievement-label">PETANI BERDAYA</span><h3>Panen bernilai, petani mandiri</h3><p>Membuka ruang tawar yang lebih kuat.</p><a class="achievement-credit" href="https://unsplash.com/photos/woman-harvesting-rice-5NGTf4oD8RA" target="_blank" rel="noopener noreferrer">Foto: Nandhu Kumar · Unsplash</a></div>
              </article>
              <article class="achievement-card">
                <img src="<?= base_url('images/agrohub-achievement-market.jpg') ?>" alt="Beragam hasil tani segar di pasar" loading="lazy">
                <div class="achievement-copy"><span class="achievement-label">AKSES PASAR</span><h3>Hasil tani sampai lebih jauh</h3><p>Menghubungkan kebun, koperasi, dan pasar.</p><a class="achievement-credit" href="https://unsplash.com/photos/fresh-vegetables-on-market-stall-Zaiuy5dKeCk" target="_blank" rel="noopener noreferrer">Foto: Shelley Pauls · Unsplash</a></div>
              </article>
            </div>
          </section>

          <div class="stats-grid">
            <article class="stat-card"><div class="stat-top"><span class="stat-label">Total Anggota</span><span class="stat-icon tone-green"><svg><use href="#i-users"/></svg></span></div><div class="stat-number">248</div><div class="stat-foot"><span class="up">↑ 12 anggota</span> dari bulan lalu</div></article>
            <article class="stat-card"><div class="stat-top"><span class="stat-label">Panen Terkumpul</span><span class="stat-icon tone-yellow"><svg><use href="#i-basket"/></svg></span></div><div class="stat-number">18,6 <small style="font-size:11px;font-weight:650">ton</small></div><div class="stat-foot"><span class="up">↑ 8,4%</span> dari bulan lalu</div></article>
            <article class="stat-card"><div class="stat-top"><span class="stat-label">Penjualan Bulan Ini</span><span class="stat-icon tone-blue"><svg><use href="#i-cart"/></svg></span></div><div class="stat-number">Rp 86,4 jt</div><div class="stat-foot"><span class="up">↑ 14,2%</span> dari bulan lalu</div></article>
            <article class="stat-card"><div class="stat-top"><span class="stat-label">Menunggu Distribusi</span><span class="stat-icon tone-purple"><svg><use href="#i-box"/></svg></span></div><div class="stat-number">16 <small style="font-size:11px;font-weight:650">pesanan</small></div><div class="stat-foot"><span class="down">Perlu diproses</span> minggu ini</div></article>
          </div>

          <div class="dashboard-grid">
            <article class="panel">
              <div class="panel-head"><div><h3>Ringkasan Penjualan</h3><p>Performa penjualan koperasi sepanjang bulan ini</p></div><select class="select-small" aria-label="Periode penjualan"><option>6 bulan terakhir</option><option>12 bulan terakhir</option></select></div>
              <div class="chart-legend"><span class="legend-item"><i class="legend-dot"></i> Penjualan</span><span class="legend-item"><i class="legend-dot gold"></i> Target</span></div>
              <div class="chart">
                <svg viewBox="0 0 600 180" preserveAspectRatio="none" role="img" aria-label="Grafik penjualan meningkat dari Januari hingga Juni">
                  <defs><linearGradient id="areaFill" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#6eae79" stop-opacity=".2"/><stop offset="1" stop-color="#6eae79" stop-opacity="0"/></linearGradient></defs>
                  <path d="M35 145H590M35 108H590M35 71H590M35 34H590" stroke="#edf1ed" stroke-dasharray="3 5"/>
                  <path d="M35 137C80 126 86 119 130 122S195 99 230 105s62-20 100-14 56-23 92-17 63-26 100-20 44-16 68-23v119H35Z" fill="url(#areaFill)"/>
                  <path d="M35 137C80 126 86 119 130 122S195 99 230 105s62-20 100-14 56-23 92-17 63-26 100-20 44-16 68-23" stroke="#5b9e68" stroke-linecap="round" stroke-width="3"/>
                  <path d="M35 149C90 143 98 134 130 138S194 123 230 129s63-15 100-10 57-16 92-12 61-16 100-13 47-11 68-15" stroke="#e2b64e" stroke-dasharray="5 5" stroke-linecap="round" stroke-width="2"/>
                  <circle cx="590" cy="31" r="4" fill="#5b9e68" stroke="white" stroke-width="2"/>
                </svg>
              </div>
              <div class="chart-labels"><span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>Mei</span><span>Jun</span></div>
            </article>
            <article class="panel">
              <div class="panel-head"><div><h3>Aktivitas Terkini</h3><p>Pergerakan terbaru di koperasi</p></div><button class="text-link" type="button" data-toast="Semua aktivitas terbaru sudah ditampilkan.">Lihat semua</button></div>
              <div class="activity-list">
                <div class="activity-item"><span class="activity-symbol tone-green"><svg><use href="#i-users"/></svg></span><div class="activity-copy"><strong>Anggota baru bergabung</strong><p>Keanggotaan koperasi diperbarui</p></div><span class="activity-time">09.42</span></div>
                <div class="activity-item"><span class="activity-symbol tone-yellow"><svg><use href="#i-basket"/></svg></span><div class="activity-copy"><strong>Catatan panen ditambahkan</strong><p>Jagung manis · 450 kg</p></div><span class="activity-time">08.16</span></div>
                <div class="activity-item"><span class="activity-symbol tone-blue"><svg><use href="#i-cart"/></svg></span><div class="activity-copy"><strong>Pesanan berhasil dikirim</strong><p>Pasar Induk Caringin · 1,2 ton</p></div><span class="activity-time">Kemarin</span></div>
                <div class="activity-item"><span class="activity-symbol tone-purple"><svg><use href="#i-box"/></svg></span><div class="activity-copy"><strong>Distribusi pupuk organik</strong><p>12 pesanan siap diambil</p></div><span class="activity-time">Kemarin</span></div>
              </div>
            </article>
          </div>
        </section>

        <section id="database" hidden>
          <div class="section-heading">
            <div><h2>Database Koperasi</h2><p>Pusat pendataan anggota, komoditas, transaksi, dan distribusi.</p></div>
            <div class="database-actions">
              <select id="databaseRecordType" class="select-small admin-only" aria-label="Pilih jenis data" hidden>
                <option value="anggota">Anggota</option><option value="panen">Hasil panen</option><option value="penjualan">Penjualan</option><option value="distribusi">Distribusi</option>
              </select>
              <button class="primary-button admin-only" id="databaseAddButton" type="button" hidden><svg><use href="#i-plus"/></svg>Catat data</button>
            </div>
          </div>
          <div class="database-shell">
            <div class="database-topline">
              <div><span class="database-kicker"><i></i> PUSAT DATA AGROHUB</span><h3>Data koperasi, terlihat dalam satu pandangan.</h3><p>Ringkasan diperbarui otomatis dari catatan yang tersimpan.</p></div>
              <span class="database-live"><i></i> DATABASE AKTIF</span>
            </div>
            <p class="database-access-note">Akses admin · Data demo tersimpan hanya di browser ini.</p>
            <div class="database-metrics">
              <article><span>Total anggota terdata</span><strong id="dbMemberCount">0</strong><small>profil petani</small></article>
              <article><span>Catatan hasil panen</span><strong id="dbHarvestCount">0</strong><small>pencatatan panen</small></article>
              <article><span>Transaksi penjualan</span><strong id="dbSalesCount">0</strong><small>transaksi koperasi</small></article>
              <article><span>Distribusi tercatat</span><strong id="dbDistributionCount">0</strong><small>pupuk & pestisida alami</small></article>
              <article><span>Pengajuan pupuk gratis</span><strong id="dbAidCount">0</strong><small>permohonan tercatat</small></article>
            </div>
            <div class="database-chart-grid">
              <article class="database-chart-card">
                <div class="database-chart-heading"><div><h4>Volume Panen per Catatan</h4><p>7 catatan terbaru · volume dalam kilogram</p></div><span class="chart-period">DATA AKTUAL</span></div>
                <div class="database-line-chart">
                  <div class="db-y-labels"><span id="dbAxisTop">—</span><span id="dbAxisHigh">—</span><span id="dbAxisLow">—</span><span>0 kg</span></div>
                  <svg id="dbHarvestChart" viewBox="0 0 420 150" preserveAspectRatio="none" role="img" aria-label="Grafik volume hasil panen terbaru">
                    <defs><linearGradient id="dbArea" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#7eb8ed" stop-opacity=".2"/><stop offset="1" stop-color="#7eb8ed" stop-opacity="0"/></linearGradient></defs>
                    <path d="M0 20H420M0 55H420M0 90H420M0 125H420" stroke="#dfe7e1" stroke-width="1"/>
                    <path id="dbHarvestArea" fill="url(#dbArea)"/>
                    <path id="dbHarvestLine" fill="none" stroke="#86b9e8" stroke-linecap="round" stroke-width="3"/>
                  </svg>
                  <span class="db-chart-empty" id="dbHarvestEmpty" hidden>Catat hasil panen untuk melihat grafik.</span>
                </div>
                <div class="database-chart-labels" id="dbHarvestLabels"></div>
                <div class="database-legend"><span><i class="legend-blue"></i>Volume panen (kg)</span></div>
              </article>
              <article class="database-chart-card">
                <div class="database-chart-heading"><div><h4>Data per Kategori</h4><p>Jumlah data yang tersimpan saat ini</p></div><span class="chart-period">LIVE</span></div>
                <div class="database-bars" id="databaseCategoryChart" aria-label="Grafik jumlah data aktual per kategori"></div>
                <div class="db-chart-empty db-category-empty" id="databaseCategoryEmpty" hidden>Belum ada data untuk ditampilkan.</div>
                <div class="database-legend database-bar-legend"><span><i class="legend-green"></i>Jumlah data tersimpan</span></div>
                <p class="database-chart-footnote">Grafik dihitung dari data anggota, harga, panen, penjualan, distribusi, stok, dan pengajuan.</p>
              </article>
            </div>
          </div>
          <div class="section-heading database-table-heading"><div><h2>Daftar Data</h2><p id="databaseResultCount">Seluruh data koperasi dalam satu tabel.</p></div><button class="text-link" id="downloadDatabase" type="button">Unduh CSV ↓</button></div>
          <div class="panel data-panel database-table-panel">
            <div class="database-filters">
              <label class="database-search"><svg><use href="#i-search"/></svg><input id="databaseSearch" type="search" placeholder="Cari nama, komoditas, wilayah..." aria-label="Cari database koperasi"></label>
              <select id="databaseFilter" class="select-small" aria-label="Filter jenis data"><option value="semua">Semua jenis data</option><option value="anggota">Anggota</option><option value="harga">Harga</option><option value="panen">Hasil panen</option><option value="penjualan">Penjualan</option><option value="distribusi">Distribusi</option><option value="stok">Stok saprotan</option><option value="bantuan">Pengajuan pupuk</option></select>
            </div>
            <div class="table-wrap"><table class="database-table"><thead><tr><th>Tanggal</th><th>Jenis data</th><th>Nama / komoditas</th><th>Rincian</th><th>Jumlah / nilai</th><th>Status</th></tr></thead><tbody id="databaseRows"></tbody></table></div>
            <p class="empty-note" id="databaseEmpty" hidden>Data tidak ditemukan. Coba ubah kata pencarian atau filter.</p>
          </div>
        </section>

       
<section id="anggota" hidden>
  <div class="section-heading">
    <div>
      <h2>Data Anggota</h2>
      <p>Kelola profil dan status keanggotaan petani.</p>
    </div>
    <button class="text-link" type="button" data-toast="Daftar anggota ditampilkan.">
      Lihat semua anggota →
    </button>
  </div>

  <div class="panel data-panel">
    <div class="table-wrap">
      <table data-searchable>
        <thead>
          <tr>
            <th>Nama anggota</th>
            <th>ID anggota</th>
            <th>Alamat</th>
            <th>Email</th>
            <th>No. telepon</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody id="membersTableBody">
          <tr>
            <td colspan="6">Memuat data anggota...</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>


        <section id="harga">
          <div class="section-heading"><div><h2>Informasi Harga Komoditas</h2><p>Harga acuan pasar hari ini · Diperbarui pukul 08.00 WIB</p></div><div class="heading-actions"><button class="text-link admin-only" id="editPricesButton" type="button" hidden>Ubah harga</button><button class="text-link" type="button" data-toast="Harga komoditas diperbarui setiap hari kerja.">Semua harga →</button></div></div>
          <div class="price-grid" data-searchable>
            <article class="price-card" data-crop="Cabai Merah"><div class="price-title"><span class="crop-icon"><img src="<?= base_url('images/agrohub-chili.jpg') ?>" alt="" loading="lazy"></span><span><strong>Cabai Merah</strong><small>per kilogram</small></span></div><div class="price-value">Rp 38.500</div><div class="price-change up">↑ 5,2% <span style="color:#9aa59d;font-weight:400">dari kemarin</span></div></article>
            <article class="price-card" data-crop="Tomat"><div class="price-title"><span class="crop-icon crop-icon-tomato"><img src="<?= base_url('images/agrohub-tomat.jpg') ?>" alt="" loading="lazy"></span><span><strong>Tomat</strong><small>per kilogram</small></span></div><div class="price-value">Rp 12.000</div><div class="price-change down">↓ 2,1% <span style="color:#9aa59d;font-weight:400">dari kemarin</span></div></article>
            <article class="price-card" data-crop="Jagung Manis"><div class="price-title"><span class="crop-icon crop-icon-corn"><img src="<?= base_url('images/agrohub-jagung.jpg') ?>" alt="" loading="lazy"></span><span><strong>Jagung Manis</strong><small>per kilogram</small></span></div><div class="price-value">Rp 8.500</div><div class="price-change up">↑ 1,8% <span style="color:#9aa59d;font-weight:400">dari kemarin</span></div></article>
            <article class="price-card" data-crop="Sayur Pakcoy"><div class="price-title"><span class="crop-icon crop-icon-leaf"><img src="<?= base_url('images/agrohub-achievement-market.jpg') ?>" alt="" loading="lazy"></span><span><strong>Sayur Pakcoy</strong><small>per kilogram</small></span></div><div class="price-value">Rp 9.000</div><div class="price-change up">↑ 3,4% <span style="color:#9aa59d;font-weight:400">dari kemarin</span></div></article>
          </div>
        </section>

        <section id="panen">
          <div class="section-heading"><div><h2>Pencatatan Hasil Panen</h2><p>Pantau hasil panen masuk dari anggota koperasi.</p></div><button class="text-link admin-only" type="button" data-open-modal="panen" hidden>+ Catat panen</button></div>
          <div class="panel data-panel"><div class="table-wrap"><table data-searchable>
            <thead><tr><th>Tanggal</th><th>Nama anggota</th><th>Komoditas</th><th>Jumlah</th><th>Kualitas</th><th>Status</th><th class="admin-only" hidden>Aksi</th></tr></thead>
            <tbody>
              <tr data-seed-harvest="harvest-1"><td>18 Jun 2025</td><td><strong>Anggota</strong></td><td>Jagung manis</td><td>450 kg</td><td>Grade A</td><td><span class="status good">Tercatat</span></td><td class="admin-only" hidden><button type="button" class="row-edit-button" data-edit-harvest>Ubah</button></td></tr>
              <tr data-seed-harvest="harvest-2"><td>18 Jun 2025</td><td><strong>Anggota</strong></td><td>Cabai merah</td><td>180 kg</td><td>Grade A</td><td><span class="status good">Tercatat</span></td><td class="admin-only" hidden><button type="button" class="row-edit-button" data-edit-harvest>Ubah</button></td></tr>
              <tr data-seed-harvest="harvest-3"><td>17 Jun 2025</td><td><strong>Anggota</strong></td><td>Tomat</td><td>320 kg</td><td>Grade B</td><td><span class="status info">Menunggu sortir</span></td><td class="admin-only" hidden><button type="button" class="row-edit-button" data-edit-harvest>Ubah</button></td></tr>
            </tbody>
          </table></div></div>
        </section>

        <section id="penjualan">
          <div class="section-heading"><div><h2>Penjualan Koperasi</h2><p>Ringkasan transaksi dan status pemenuhan pesanan.</p></div><button class="text-link admin-only" type="button" data-open-modal="penjualan" hidden>+ Catat penjualan</button></div>
          <div class="panel data-panel"><div class="table-wrap"><table data-searchable>
            <thead><tr><th>No. transaksi</th><th>Tanggal</th><th>Pembeli</th><th>Produk</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
              <tr><td><strong>TRX-250618</strong></td><td>18 Jun 2025</td><td>Pasar Induk Caringin</td><td>Cabai merah · 1,2 ton</td><td>Rp 46.200.000</td><td><span class="status good">Selesai</span></td></tr>
              <tr><td><strong>TRX-250617</strong></td><td>17 Jun 2025</td><td>Segar Mart Bandung</td><td>Tomat · 800 kg</td><td>Rp 9.600.000</td><td><span class="status info">Dikirim</span></td></tr>
              <tr><td><strong>TRX-250615</strong></td><td>15 Jun 2025</td><td>CV Pangan Lestari</td><td>Jagung manis · 2 ton</td><td>Rp 17.000.000</td><td><span class="status pending">Menunggu bayar</span></td></tr>
            </tbody>
          </table></div></div>
        </section>

        <section id="laporan">
          <div class="section-heading"><div><h2>Laporan Koperasi</h2><p>Ikhtisar keuangan dan operasional periode Juni 2025.</p></div><button class="text-link" id="downloadReport">Unduh laporan ↓</button></div>
          <div class="two-col">
            <article class="panel">
              <div class="panel-head"><div><h3>Ikhtisar keuangan</h3><p>Rekapitulasi bulan berjalan</p></div><span class="status good">Juni 2025</span></div>
              <div class="summary-list">
                <div class="summary-line"><span>Total penjualan</span><strong>Rp 86.450.000</strong></div>
                <div class="summary-line"><span>Pembayaran ke anggota</span><strong>Rp 68.720.000</strong></div>
                <div class="summary-line"><span>Biaya operasional</span><strong>Rp 8.250.000</strong></div>
                <div class="summary-line"><span>Sisa hasil usaha sementara</span><strong style="color:#4b9660">Rp 9.480.000</strong></div>
              </div>
            </article>
            <article class="panel">
              <div class="report-highlight"><small>Volume panen terserap</small><strong>18.640 kg</strong><span>↑ 8,4% dibanding Mei 2025</span></div>
              <div class="summary-list" style="margin-top:14px">
                <div class="summary-line"><span>Transaksi berhasil</span><strong>42 transaksi</strong></div>
                <div class="summary-line"><span>Anggota aktif menyetor</span><strong>176 anggota</strong></div>
              </div>
            </article>
          </div>
        </section>

        <section id="distribusi">
          <div class="section-heading"><div><h2>Distribusi Pupuk & Pestisida Alami</h2><p>Saprotan yang lebih ramah lingkungan, terdata dan siap didistribusikan.</p></div><button class="text-link admin-only" type="button" data-open-modal="distribusi" hidden>+ Catat distribusi</button></div>
          <div class="supply-grid" data-searchable>
            <article class="supply-tile"><div class="supply-card"><div class="supply-art"><img src="<?= base_url('images/agrohub-achievement-harvest.jpg') ?>" alt="" loading="lazy"></div><div class="supply-copy"><strong>Pupuk Kompos Organik</strong><p>Kompos fermentasi alami, membantu memperbaiki struktur tanah.</p><div class="stock-row"><span>Stok tersedia</span><strong>86 karung</strong></div><div class="stock-track"><span style="width:72%"></span></div></div></div></article>
            <article class="supply-tile"><div class="supply-card"><div class="supply-art supply-art-gold"><img src="<?= base_url('images/agrohub-jagung.jpg') ?>" alt="" loading="lazy"></div><div class="supply-copy"><strong>Pupuk Hayati Cair</strong><p>Mikroorganisme baik untuk mendukung pertumbuhan tanaman.</p><div class="stock-row"><span>Stok tersedia</span><strong>42 botol</strong></div><div class="stock-track"><span style="width:48%"></span></div></div></div></article>
            <article class="supply-tile"><div class="supply-card"><div class="supply-art supply-art-soft"><img src="<?= base_url('images/agrohub-wortel.jpg') ?>" alt="" loading="lazy"></div><div class="supply-copy"><strong>Pestisida Nabati</strong><p>Ekstrak tumbuhan, pilihan pengendalian hama yang tidak beracun.</p><div class="stock-row"><span>Stok tersedia</span><strong>28 botol</strong></div><div class="stock-track"><span style="width:33%"></span></div></div></div></article>
          </div>
          <div class="panel data-panel" style="margin-top:14px"><div class="table-wrap"><table data-searchable>
            <thead><tr><th>Tanggal</th><th>Nama anggota</th><th>Produk saprotan</th><th>Jumlah</th><th>Status distribusi</th></tr></thead>
            <tbody>
              <tr><td>18 Jun 2025</td><td><strong>Anggota</strong></td><td>Pupuk kompos organik</td><td>4 karung</td><td><span class="status pending">Siap diambil</span></td></tr>
              <tr><td>17 Jun 2025</td><td><strong>Anggota</strong></td><td>Pestisida nabati</td><td>2 botol</td><td><span class="status good">Tersalurkan</span></td></tr>
            </tbody>
          </table></div></div>
        </section>

        <section id="pupuk-gratis">
          <div class="section-heading"><div><h2>Program Pupuk Gratis</h2><p>Ajukan bantuan pupuk alami untuk mendukung usaha tani anggota.</p></div></div>
          <div class="aid-hero">
            <div class="aid-hero-copy"><span class="aid-eyebrow">PROGRAM BANTUAN AGROHUB</span><h3>Tumbuh sehat, tanpa biaya pupuk.</h3><p>Petani dapat mengajukan kompos organik atau pupuk hayati. Setiap permohonan ditinjau dan diputuskan oleh admin.</p><span class="aid-review-tag"><svg><use href="#i-users"/></svg> Persetujuan akhir oleh admin</span></div>
            <div class="aid-hero-art" aria-hidden="true"></div>
          </div>
          <div class="aid-info-grid">
            <article class="aid-qualification panel"><span class="eyebrow">INFORMASI KUALIFIKASI</span><h3>Siapkan informasi berikut</h3><p>Kualifikasi ini menjadi bahan pertimbangan admin, bukan keputusan otomatis.</p>
              <ul><li><span>✓</span> Petani aktif dan memiliki lahan garapan.</li><li><span>✓</span> Terdaftar sebagai anggota atau kelompok tani.</li><li><span>✓</span> Lokasi lahan dan komoditas dapat diverifikasi.</li><li><span>✓</span> Riwayat penerimaan bantuan musim ini dinyatakan dengan jujur.</li><li><span>✓</span> Permohonan disertai foto KTP untuk pemeriksaan admin.</li></ul>
              <div class="aid-privacy">Mode demo: jangan unggah KTP atau data pribadi asli. Rincian permohonan tersimpan di browser ini; foto KTP hanya di memori sementara dan tidak dikirim ke server.</div>
            </article>
            <div class="aid-form-column">
              <div class="aid-guest panel" id="fertilizerGuestNotice" hidden><div class="aid-lock"><svg><use href="#i-box"/></svg></div><h3>Masuk sebagai petani untuk mengajukan</h3><p>Pengajuan bantuan tersedia untuk akun petani yang sudah masuk.</p><button class="primary-button" type="button" data-open-auth="login">Masuk / daftar sebagai petani</button></div>
              <form class="aid-form panel" id="freeFertilizerForm" hidden>
                <div class="aid-form-heading"><div><span class="eyebrow">FORMULIR PENGAJUAN</span><h3>Data permohonan</h3></div><span class="status info">Perlu konfirmasi admin</span></div>
                <div class="aid-fields">
                  <div class="form-field"><label for="aidName">Nama lengkap</label><input id="aidName" name="name" required autocomplete="name"></div>
                  <div class="form-field"><label for="aidCity">Kota / kabupaten lokasi lahan</label><input id="aidCity" name="city" required placeholder="Contoh: Kabupaten Bandung"></div>
                  <div class="form-field"><label for="aidPhone">Nomor telepon aktif</label><input id="aidPhone" name="phone" type="tel" required placeholder="08xxxxxxxxxx"></div>
                  <div class="form-field"><label for="aidCrop">Komoditas yang ditanam</label><input id="aidCrop" name="crop" required placeholder="Contoh: Cabai dan tomat"></div>
                  <div class="form-field"><label for="aidLandSize">Luas lahan garapan (hektare)</label><input id="aidLandSize" name="landSize" type="number" min="0.01" step="0.01" required placeholder="Contoh: 0.5"></div>
                  <div class="form-field"><label for="aidLandStatus">Status lahan</label><select id="aidLandStatus" name="landStatus" required><option value="">Pilih status</option><option>Milik sendiri</option><option>Sewa</option><option>Bagi hasil / garap</option></select></div>
                  <div class="form-field"><label for="aidMember">Anggota koperasi / kelompok tani?</label><select id="aidMember" name="member" required><option value="">Pilih jawaban</option><option>Ya</option><option>Belum</option></select></div>
                  <div class="form-field"><label for="aidActive">Sedang aktif bertani?</label><select id="aidActive" name="active" required><option value="">Pilih jawaban</option><option>Ya</option><option>Tidak</option></select></div>
                  <div class="form-field"><label for="aidPrevious">Menerima bantuan pupuk musim ini?</label><select id="aidPrevious" name="previousAid" required><option value="">Pilih jawaban</option><option>Tidak</option><option>Ya</option></select></div>
                  <div class="form-field"><label for="aidFertilizer">Jenis pupuk alami yang diajukan</label><select id="aidFertilizer" name="fertilizer" required><option value="">Pilih pupuk</option><option>Pupuk kompos organik</option><option>Pupuk hayati cair</option></select></div>
                  <div class="form-field"><label for="aidQuantity">Jumlah yang dibutuhkan (karung / paket)</label><input id="aidQuantity" name="quantity" type="number" min="1" step="1" required placeholder="Jumlah pengajuan"></div>
                  <div class="form-field aid-field-wide"><label for="aidReason">Alasan / kebutuhan bantuan</label><textarea id="aidReason" name="reason" rows="3" maxlength="400" required placeholder="Ceritakan kebutuhan pupuk untuk lahan Anda"></textarea></div>
                  <div class="form-field aid-field-wide"><label for="aidKtp">Foto KTP (wajib, JPG/PNG, maks. 5 MB)</label><input id="aidKtp" name="ktp" type="file" accept="image/jpeg,image/png" required><small class="field-help">Foto tidak disimpan setelah sesi browser ditutup; admin harus memeriksa pengajuan pada perangkat/sesi yang sama.</small><div class="aid-upload-preview" id="aidUploadPreview" hidden><img id="aidUploadImage" alt="Pratinjau foto KTP yang dipilih"><span>Foto siap dilampirkan untuk tinjauan admin</span></div></div>
                </div>
                <label class="aid-consent"><input id="aidConsent" type="checkbox" required><span>Saya menyatakan data permohonan benar dan menyetujui pemeriksaan foto KTP oleh admin koperasi.</span></label>
                <p class="auth-error" id="aidError" role="alert"></p>
                <button class="primary-button aid-submit" type="submit">Kirim untuk konfirmasi admin <svg><use href="#i-arrow"/></svg></button>
              </form>
              <div class="panel aid-my-applications" id="myAidApplications" hidden><div class="aid-form-heading"><div><span class="eyebrow">STATUS PERMOHONAN</span><h3>Pengajuan saya</h3></div></div><div id="myAidApplicationList"></div></div>
            </div>
          </div>
          <div class="panel aid-admin-panel" id="adminApplicationsPanel" hidden>
            <div class="aid-form-heading"><div><span class="eyebrow">KHUSUS ADMIN</span><h3>Antrean konfirmasi bantuan</h3><p>Tinjau kualifikasi dan foto sebelum menyetujui atau menolak.</p></div><span class="status pending" id="aidPendingCount">0 menunggu</span></div>
            <div class="table-wrap"><table class="aid-admin-table"><thead><tr><th>Tanggal</th><th>Pemohon</th><th>Wilayah & komoditas</th><th>Kualifikasi</th><th>Permintaan</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="aidAdminRows"></tbody></table></div>
            <p class="empty-note" id="aidAdminEmpty" hidden>Belum ada permohonan bantuan pupuk.</p>
          </div>
        </section>
                <section id="profilSaya" hidden>
          <div class="section-heading">
            <div>
              <h2>Profil Saya</h2>
              <p>Informasi akun dan pengaturan keanggotaan AGROHUB.</p>
            </div>
          </div>

          <div class="panel">
            <div class="summary-list">
              <div class="summary-line">
                <span>Nama lengkap</span>
                <strong id="myProfileName">-</strong>
              </div>
              <div class="summary-line">
                <span>Email</span>
                <strong id="myProfileEmail">-</strong>
              </div>
              <div class="summary-line">
                <span>Status akun</span>
                <strong id="myProfileStatus">Aktif</strong>
              </div>
            </div>

            <div style="margin-top:24px">
              <h3>Nonaktifkan Akun</h3>
              <p>Jika akun dinonaktifkan, kamu tidak dapat masuk kembali. Riwayat panen dan transaksi tetap disimpan oleh AGROHUB.</p>
              <button class="secondary-button" type="button" id="deactivateAccountButton">
                Nonaktifkan Akun
              </button>
            </div>
          </div>
        </section>
        <footer class="footer">© 2025 AGROHUB · Tumbuh bersama, panen lebih sejahtera.</footer>
      </div>
    </main>
  </div>

  <div class="toast" id="toast" role="status" aria-live="polite"></div>
  <div class="modal-backdrop" id="modalBackdrop" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <form class="modal" id="recordForm">
      <div class="modal-head"><div><h3 id="modalTitle">Tambah data</h3><p>Data akan ditambahkan ke tabel pada halaman ini.</p></div><button class="close-button" id="closeModal" type="button" aria-label="Tutup"><svg width="15" height="15"><use href="#i-close"/></svg></button></div>
      <div class="form-field"><label for="recordType">Jenis data</label><select id="recordType" required><option value="panen">Hasil panen</option><option value="penjualan">Penjualan</option><option value="distribusi">Distribusi saprotan</option><option value="anggota">Anggota</option></select></div>
      <div class="form-field" id="farmerField">
  <label for="recordFarmer">Pilih Petani</label>
  <select id="recordFarmer">
    <option value="">Memuat data petani...</option>
  </select>
</div>

<div class="form-field">
  <label for="recordName" id="nameLabel">Nama anggota</label>
  <input id="recordName" name="name" required placeholder="Contoh: Rudi Hartono">
</div>


<div id="memberFields" hidden>
  <div class="form-field">
    <label for="memberEmail">Email anggota</label>
    <input id="memberEmail" type="email" placeholder="nama@email.com">
  </div>

  <div class="form-field">
    <label for="memberPassword">Kata sandi sementara</label>
    <input id="memberPassword" type="password" minlength="8" placeholder="Minimal 8 karakter">
  </div>

  <div class="form-field">
    <label for="memberAddress">Alamat anggota</label>
    <textarea id="memberAddress" rows="3" placeholder="Alamat tempat tinggal"></textarea>
  </div>

  <div class="form-field">
    <label for="memberPhone">Nomor telepon</label>
    <input id="memberPhone" type="tel" placeholder="Contoh: 08xxxxxxxxxx">
  </div>
</div>


<div class="form-field" id="harvestDateField">
  <label for="harvestDate">Tanggal Panen</label>
  <input type="date" id="harvestDate">
</div>
      <div class="form-field"><label for="recordDetail" id="detailLabel">Komoditas</label><input id="recordDetail" name="detail" required placeholder="Contoh: Jagung manis"></div>
      <div class="form-field"><label for="recordAmount" id="amountLabel">Jumlah</label><input id="recordAmount" name="amount" required placeholder="Contoh: 250 kg"></div>
      <div class="modal-actions"><button class="secondary-button" id="cancelModal" type="button">Batal</button><button class="primary-button" type="submit"><svg><use href="#i-plus"/></svg>Simpan data</button></div>
    </form>
  </div>
  <div class="modal-backdrop" id="priceModalBackdrop" role="dialog" aria-modal="true" aria-labelledby="priceModalTitle">
    <form class="modal" id="priceForm">
      <div class="modal-head"><div><h3 id="priceModalTitle">Ubah harga komoditas</h3><p>Harga baru langsung diperbarui pada informasi pasar.</p></div><button class="close-button" id="closePriceModal" type="button" aria-label="Tutup"><svg width="15" height="15"><use href="#i-close"/></svg></button></div>
      <div class="form-field"><label for="priceCrop">Komoditas</label><select id="priceCrop" required><option>Cabai Merah</option><option>Tomat</option><option>Jagung Manis</option><option>Sayur Pakcoy</option></select></div>
      <div class="form-field"><label for="priceAmount">Harga baru (rupiah per kilogram)</label><input id="priceAmount" type="number" min="1" step="100" required placeholder="Contoh: 38500"></div>
      <div class="modal-actions"><button class="secondary-button" id="cancelPriceModal" type="button">Batal</button><button class="primary-button" type="submit">Simpan harga</button></div>
    </form>
  </div>
  <div class="modal-backdrop" id="aidReviewBackdrop" role="dialog" aria-modal="true" aria-labelledby="aidReviewTitle">
    <div class="modal aid-review-modal">
      <div class="modal-head"><div><h3 id="aidReviewTitle">Tinjau permohonan bantuan</h3><p id="aidReviewSubtitle"></p></div><button class="close-button" id="closeAidReview" type="button" aria-label="Tutup"><svg width="15" height="15"><use href="#i-close"/></svg></button></div>
      <div class="aid-review-details" id="aidReviewDetails"></div>
      <div class="aid-ktp-preview" id="aidKtpPreview"><p>Foto KTP hanya tersedia pada sesi browser saat pengajuan dikirim.</p><img id="aidReviewImage" alt="Foto KTP pemohon"></div>
      <label class="form-field"><span>Catatan admin (opsional)</span><textarea id="aidAdminNote" rows="2" maxlength="300" placeholder="Catatan untuk pemohon"></textarea></label>
      <p class="auth-error" id="aidReviewError" role="alert"></p>
      <div class="modal-actions"><button class="secondary-button" id="rejectAidButton" type="button">Tolak</button><button class="primary-button" id="approveAidButton" type="button"><svg><use href="#i-plus"/></svg>Setujui bantuan</button></div>
    </div>
  </div>

  <div class="modal-backdrop" id="profileBackdrop" role="dialog" aria-modal="true" aria-labelledby="profileModalTitle">
    <div class="modal profile-modal">
      <div class="modal-head"><div><h3 id="profileModalTitle">Profil Petani</h3><p>Kelola data diri akun Anda.</p></div><button class="close-button" id="closeProfile" type="button" aria-label="Tutup"><svg width="15" height="15"><use href="#i-close"/></svg></button></div>
      <form id="profileForm">
        <div class="form-field"><label for="profileFullName">Nama lengkap</label><input id="profileFullName" name="nama" required minlength="2" maxlength="100"></div>
        <div class="form-field"><label for="profileEmail">Email</label><input id="profileEmail" name="email" type="email" required></div>
        <div class="form-field"><label for="profileAddress">Alamat / Kota / Kabupaten</label><input id="profileAddress" name="alamat" required></div>
        <div class="form-field"><label for="profilePhone">Nomor telepon</label><input id="profilePhone" name="no_telepon" type="tel" required minlength="8" maxlength="20"></div>
        <div class="form-field"><label for="profileDescription">Deskripsi</label><textarea id="profileDescription" name="deskripsi" rows="3" maxlength="500" placeholder="Ceritakan singkat tentang usaha tani Anda"></textarea></div>
        <p class="auth-error" id="profileError" role="alert"></p>
        <div class="modal-actions profile-actions"><button class="danger-button" id="deleteAccountButton" type="button">Hapus Akun</button><button class="primary-button" type="submit">Simpan Profil</button></div>
      </form>
    </div>
  </div>

  <script src="<?= base_url('js/app.js') ?>"></script>
</body>
</html>
