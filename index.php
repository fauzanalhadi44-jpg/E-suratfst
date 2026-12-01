
<?php
require __DIR__ . '/includes/bootstrap.php';

$jenisSurat = [
    'Surat Keterangan Aktif Kuliah',
    'Surat Keterangan Tidak Sedang Menerima Beasiswa',
    'Surat Keterangan Berakhlak Mulia',
    'Surat Keterangan Lulus',
    'Surat Izin Penelitian',
    'Surat Pengantar Kerja Praktek',
    'Surat Permohonan Izin Observasi'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Surat FST | Layanan Surat Mahasiswa</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: 'Inter', sans-serif;
    color: #252719;
    background: #ffffff;
}

:root {
    --hijau: #4b5320;
    --hijau-gelap: #41491c;
    --hijau-muda: #eef0df;
    --cream: #f4f3e7;
    --putih: #ffffff;
}

/* NAVBAR */

.navbar {
    width: 100%;
    height: 76px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 7%;
    background: white;
    position: sticky;
    top: 0;
    z-index: 1000;
    box-shadow: 0 2px 12px rgba(0,0,0,.04);
}

.logo {
    color: var(--hijau);
    font-size: 22px;
    font-weight: 800;
    text-decoration: none;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 30px;
}

.nav-links a {
    text-decoration: none;
    color: #555;
    font-size: 14px;
    font-weight: 600;
    transition: .2s;
}

.nav-links a:hover {
    color: var(--hijau);
}

.nav-links .btn-login {
    border: 1px solid var(--hijau);
    padding: 11px 24px;
    border-radius: 25px;
    color: var(--hijau);
}

.nav-links .btn-register {
    background: var(--hijau);
    color: white;
    padding: 12px 25px;
    border-radius: 25px;
}

.menu-toggle {
    display: none;
    border: 0;
    background: none;
    font-size: 27px;
    color: var(--hijau);
    cursor: pointer;
}

/* HERO */

.hero {
    background: var(--cream);
    padding: 85px 8%;
}

.hero-container {
    max-width: 1250px;
    margin: auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 65px;
}

.hero-label {
    display: inline-block;
    padding: 10px 19px;
    background: #d6e7c9;
    color: #45613c;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 20px;
}

.hero h1 {
    font-size: clamp(32px, 3.5vw, 45px);
    line-height: 1.25;
    color: var(--hijau);
    font-weight: 800;
    margin-bottom: 20px;
    max-width: 550px;
}

.hero-description {
    color: #747466;
    line-height: 1.8;
    font-size: 15px;
    max-width: 470px;
    margin-bottom: 30px;
}

.hero-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.btn-primary {
    background: var(--hijau);
    color: white;
    text-decoration: none;
    padding: 16px 28px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 700;
    transition: .2s;
}

.btn-primary:hover {
    background: var(--hijau-gelap);
    transform: translateY(-2px);
}

.btn-secondary {
    background: white;
    color: var(--hijau);
    text-decoration: none;
    padding: 15px 30px;
    border: 1px solid #d8d8c8;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 700;
}

.hero-note {
    color: #777766;
    font-size: 12px;
    margin-top: 22px;
}

/* PREVIEW PENGAJUAN */

.preview-card {
    background: white;
    border-radius: 25px;
    padding: 35px;
    box-shadow: 0 12px 35px rgba(0,0,0,.06);
}

.preview-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.preview-header h3 {
    font-size: 19px;
    color: #333;
}

.preview-header span {
    color: #aaa;
    font-size: 11px;
}

.preview-item {
    border: 1px solid #e9e9e4;
    border-radius: 13px;
    padding: 19px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
}

.preview-item p {
    font-size: 13px;
    font-weight: 600;
}

.status {
    font-size: 11px;
    padding: 7px 12px;
    border-radius: 20px;
    font-weight: 700;
    white-space: nowrap;
}

.menunggu {
    background: #fff5cf;
    color: #a78a18;
}

.proses {
    background: #d9eaff;
    color: #3478bc;
}

.selesai {
    background: #d8f1dc;
    color: #308343;
}

.progress-area {
    margin-top: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #999;
    font-size: 12px;
}

.progress-bar {
    height: 7px;
    width: 65%;
    background: #e8e8e1;
    border-radius: 20px;
    overflow: hidden;
}

.progress-fill {
    width: 43%;
    height: 100%;
    background: var(--hijau);
}

/* JENIS SURAT */

.section {
    padding: 85px 8%;
}

.section-container {
    max-width: 1250px;
    margin: auto;
}

.section-title {
    font-size: 29px;
    color: #303322;
    margin-bottom: 10px;
    font-weight: 800;
}

.section-subtitle {
    font-size: 14px;
    color: #888879;
    margin-bottom: 35px;
}

.surat-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 22px;
}

.surat-card {
    min-height: 150px;
    padding: 24px;
    border-radius: 20px;
    background: var(--hijau-muda);
    transition: .25s;
}

.surat-card:hover {
    transform: translateY(-5px);
    background: #e4e8d0;
}

.surat-card .number {
    color: #91956e;
    font-size: 13px;
    font-weight: 800;
    display: block;
    margin-bottom: 17px;
}

.surat-card h3 {
    font-size: 14px;
    line-height: 1.6;
    color: var(--hijau);
}

.surat-card:last-child {
    background: var(--hijau);
}

.surat-card:last-child .number,
.surat-card:last-child h3 {
    color: white;
}

/* CARA KERJA */

.steps-section {
    background: var(--cream);
    padding: 85px 8%;
}

.steps-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 22px;
    margin-top: 35px;
}

.step-card {
    background: white;
    border-radius: 20px;
    padding: 25px;
    min-height: 190px;
}

.step-number {
    color: #8a9066;
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 20px;
}

.step-card h3 {
    font-size: 17px;
    margin-bottom: 13px;
    color: var(--hijau);
}

.step-card p {
    color: #858579;
    font-size: 13px;
    line-height: 1.8;
}

/* STATUS */

.status-section {
    background: var(--cream);
    padding: 10px 8% 85px;
}

.status-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 22px;
    margin-top: 30px;
}

.status-card {
    background: white;
    padding: 25px;
    border-radius: 20px;
    min-height: 150px;
}

.status-card h3 {
    font-size: 14px;
    margin: 15px 0 10px;
}

.status-card p {
    color: #858579;
    font-size: 12px;
    line-height: 1.7;
}

.badge-status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.badge-menunggu {
    background: #fff1bd;
    color: #9d861b;
}

.badge-proses {
    background: #d8eaff;
    color: #3275bd;
}

.badge-selesai {
    background: #d9f1dc;
    color: #368447;
}

.badge-ditolak {
    background: #ffe0e0;
    color: #bd4b4b;
}

/* CTA */

.cta {
    background: var(--hijau);
    border-radius: 25px;
    padding: 38px 45px;
    margin-top: 50px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
    color: white;
}

.cta h2 {
    font-size: 23px;
    margin-bottom: 12px;
}

.cta p {
    font-size: 13px;
    color: #d8dcc5;
}

.cta-buttons {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.cta .btn-white {
    background: white;
    color: var(--hijau);
    text-decoration: none;
    padding: 14px 25px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: 700;
}

.cta .btn-outline {
    border: 1px solid white;
    color: white;
    text-decoration: none;
    padding: 14px 25px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: 700;
}

/* FOOTER */

.footer {
    padding: 45px 8%;
    background: white;
}

.footer-content {
    max-width: 1250px;
    margin: auto;
    display: flex;
    justify-content: space-between;
    gap: 25px;
    flex-wrap: wrap;
}

.footer h3 {
    font-size: 14px;
    color: var(--hijau);
    margin-bottom: 10px;
}

.footer p {
    color: #888;
    font-size: 12px;
    line-height: 1.8;
}

/* RESPONSIVE */

@media(max-width: 950px) {
    .hero-container {
        gap: 30px;
    }

    .surat-grid,
    .steps-grid,
    .status-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .cta {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media(max-width: 650px) {
    .navbar {
        height: 68px;
        padding: 0 6%;
    }

    .menu-toggle {
        display: block;
    }

    .nav-links {
        display: none;
        position: absolute;
        top: 68px;
        left: 0;
        width: 100%;
        padding: 25px;
        background: white;
        flex-direction: column;
        align-items: stretch;
        gap: 20px;
        box-shadow: 0 10px 15px rgba(0,0,0,.08);
    }

    .nav-links.active {
        display: flex;
    }

    .hero {
        padding: 55px 6%;
    }

    .hero-container {
        grid-template-columns: 1fr;
        gap: 40px;
    }

    .hero h1 {
        font-size: 33px;
    }

    .preview-card {
        padding: 22px;
    }

    .section,
    .steps-section {
        padding: 60px 6%;
    }

    .status-section {
        padding: 10px 6% 60px;
    }

    .surat-grid,
    .steps-grid,
    .status-grid {
        grid-template-columns: 1fr 1fr;
        gap: 13px;
    }

    .surat-card {
        padding: 18px;
        min-height: 135px;
    }

    .step-card,
    .status-card {
        padding: 17px;
    }

    .section-title {
        font-size: 23px;
    }

    .cta {
        padding: 27px 22px;
    }

    .cta h2 {
        font-size: 20px;
    }

    .footer {
        padding: 35px 6%;
    }
}

@media(max-width: 380px) {
    .surat-grid,
    .steps-grid,
    .status-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->

<header class="navbar">

    <a href="<?= url('index.php') ?>" class="logo">
        E-Surat FST
    </a>

    <button class="menu-toggle" onclick="toggleMenu()" aria-label="Buka menu">
        ☰
    </button>

    <nav class="nav-links" id="navLinks">
        <a href="#layanan">Layanan</a>
        <a href="#alur">Alur</a>
        <a href="#status">Status</a>
        <a href="<?= url('login.php') ?>" class="btn-login">Masuk</a>
        <a href="<?= url('register.php') ?>" class="btn-register">Daftar</a>
    </nav>

</header>

<!-- HERO -->

<section class="hero">

    <div class="hero-container">

        <div class="hero-text">

            <span class="hero-label">
                Administrasi FST UIN Imam Bonjol Padang
            </span>

            <h1>
                Ajukan surat kuliah tanpa antre, pantau statusnya kapan saja.
            </h1>

            <p class="hero-description">
                Pilih jenis surat, unggah dokumen persyaratan, dan terima
                notifikasi saat surat diproses hingga diterbitkan.
                Semua layanan dalam satu tempat.
            </p>

            <div class="hero-buttons">

                <a href="<?= url('register.php') ?>" class="btn-primary">
                    Daftar sebagai Mahasiswa
                </a>

                <a href="<?= url('login.php?role=mahasiswa') ?>" class="btn-secondary">
                    Masuk
                </a>

            </div>

            <p class="hero-note">
                Admin dan staf akademik masuk melalui portal khusus.
            </p>

        </div>

        <!-- PREVIEW PENGAJUAN -->

        <div class="preview-card">

            <div class="preview-header">
                <h3>Pengajuan Saya</h3>
                <span>Contoh tampilan</span>
            </div>

            <div class="preview-item">
                <p>Surat Keterangan Aktif Kuliah</p>
                <span class="status selesai">Selesai</span>
            </div>

            <div class="preview-item">
                <p>Surat Izin Penelitian</p>
                <span class="status proses">Diproses</span>
            </div>

            <div class="preview-item">
                <p>Surat Pengantar Kerja Praktik</p>
                <span class="status menunggu">Menunggu</span>
            </div>

            <div class="progress-area">
                <div class="progress-bar">
                    <div class="progress-fill"></div>
                </div>
                <span>Proses pengajuan</span>
            </div>

        </div>

    </div>

</section>

<!-- JENIS SURAT -->

<section class="section" id="layanan">

    <div class="section-container">

        <h2 class="section-title">
            Tujuh jenis surat dalam satu tempat
        </h2>

        <p class="section-subtitle">
            Daftar persyaratan dikemas secara otomatis sesuai jenis surat.
        </p>

        <div class="surat-grid">

            <?php foreach ($jenisSurat as $i => $nama): ?>

                <div class="surat-card">

                    <span class="number">
                        <?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?>
                    </span>

                    <h3><?= e($nama) ?></h3>

                </div>

            <?php endforeach; ?>

            <div class="surat-card">
                <span class="number">08</span>
                <h3>
                    Nomor surat dibuat otomatis dan surat final dapat diunduh sebagai PDF.
                </h3>
            </div>

        </div>

    </div>

</section>

<!-- CARA KERJA -->

<section class="steps-section" id="alur">

    <div class="section-container">

        <h2 class="section-title">
            Empat langkah sampai surat terbit
        </h2>

        <div class="steps-grid">

            <div class="step-card">
                <div class="step-number">LANGKAH 1</div>
                <h3>Daftar dan masuk</h3>
                <p>
                    Buat akun dengan NIM, isi nama, dan lengkapi identitas mahasiswa.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">LANGKAH 2</div>
                <h3>Ajukan surat</h3>
                <p>
                    Pilih jenis surat, isi tujuan dan keperluan, lalu unggah dokumen persyaratan.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">LANGKAH 3</div>
                <h3>Admin memeriksa</h3>
                <p>
                    Admin memeriksa kelengkapan dokumen dan memproses pengajuan.
                </p>
            </div>

            <div class="step-card">
                <div class="step-number">LANGKAH 4</div>
                <h3>Unduh surat</h3>
                <p>
                    Setelah selesai diterbitkan, surat dapat dilihat dan diunduh.
                </p>
            </div>

        </div>

    </div>

</section>

<!-- STATUS -->

<section class="status-section" id="status">

    <div class="section-container">

        <h2 class="section-title">
            Status yang selalu jelas
        </h2>

        <div class="status-grid">

            <div class="status-card">
                <span class="badge-status badge-menunggu">
                    Menunggu
                </span>
                <h3>Pengajuan terkirim</h3>
                <p>
                    Pengajuan sudah masuk dan menunggu pemeriksaan admin.
                </p>
            </div>

            <div class="status-card">
                <span class="badge-status badge-proses">
                    Diproses
                </span>
                <h3>Dalam pemeriksaan</h3>
                <p>
                    Berkas diperiksa, disetujui, dan sedang diproses.
                </p>
            </div>

            <div class="status-card">
                <span class="badge-status badge-selesai">
                    Selesai
                </span>
                <h3>Surat diterbitkan</h3>
                <p>
                    Surat disetujui dan siap dilihat serta diunduh.
                </p>
            </div>

            <div class="status-card">
                <span class="badge-status badge-ditolak">
                    Ditolak
                </span>
                <h3>Perlu diperbaiki</h3>
                <p>
                    Ada alasan penolakan, perbaiki dokumen lalu ajukan ulang.
                </p>
            </div>

        </div>

        <!-- CTA -->

        <div class="cta">

            <div>
                <h2>Siap mengajukan surat pertamamu?</h2>
                <p>
                    Daftar dengan NIM dan mulai ajukan dari mana saja.
                </p>
            </div>

            <div class="cta-buttons">

                <a href="<?= url('register.php') ?>" class="btn-white">
                    Daftar Sekarang
                </a>

                <a href="<?= url('login.php?role=mahasiswa') ?>" class="btn-outline">
                    Masuk
                </a>

            </div>

        </div>

    </div>

</section>

<!-- FOOTER -->

<footer class="footer">

    <div class="footer-content">

        <div>
            <h3>Administrasi Fakultas Sains dan Teknologi</h3>
            <p>
                UIN Imam Bonjol Padang<br>
                Layanan Administrasi Surat Mahasiswa FST
            </p>
        </div>

        <div>
            <h3>Program Studi Sistem Informasi</h3>
            <p>
                Proyek Sistem Informasi dan Perancangan Surat<br>
                Pelayanan administrasi persuratan mahasiswa
            </p>
        </div>

    </div>

</footer>

<script>
function toggleMenu() {
    document.getElementById('navLinks').classList.toggle('active');
}

document.querySelectorAll('.nav-links a').forEach(function(link) {
    link.addEventListener('click', function() {
        document.getElementById('navLinks').classList.remove('active');
    });
});
</script>

</body>
</html>
