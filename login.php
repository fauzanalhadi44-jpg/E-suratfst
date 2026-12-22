<?php
require __DIR__ . '/includes/bootstrap.php';

// Jika pengguna sudah login, arahkan ke dashboard sesuai perannya.
if (user()) {
    redirect(user()['role'] === 'admin'
        ? 'admin/dashboard.php'
        : 'mahasiswa/dashboard.php');
}

$role = $_POST['role'] ?? ($_GET['role'] ?? 'admin');

if (!in_array($role, ['admin', 'mahasiswa'], true)) {
    $role = 'admin';
}

$error = '';
$identitas = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_check();

    $now = time();

    // =====================================
    // PEMBATASAN PERCOBAAN LOGIN 30 DETIK
    // =====================================

    $blockedUntil = (int)($_SESSION['login_blocked_until'] ?? 0);

    if ($blockedUntil > $now) {

        $sisa = $blockedUntil - $now;

        $error = 'Terlalu banyak percobaan masuk. Silakan coba lagi dalam '
            . $sisa . ' detik.';

    } else {

        unset($_SESSION['login_blocked_until']);

        // Menghitung percobaan login dalam 30 detik terakhir.
        $_SESSION['login_attempts'] = array_values(array_filter(
            $_SESSION['login_attempts'] ?? [],
            fn($time) => $time > $now - 30
        ));

        if (count($_SESSION['login_attempts']) >= 5) {

            $_SESSION['login_blocked_until'] = $now + 30;

            $error = 'Terlalu banyak percobaan masuk. Silakan coba lagi dalam 30 detik.';

        } else {

            $identitas = trim($_POST['identitas'] ?? '');
            $password = $_POST['kata_sandi'] ?? '';

            $kolom = $role === 'admin' ? 'username' : 'nim';

            $stmt = q(
                $pdo,
                "SELECT * FROM pengguna
                 WHERE role = ? AND ($kolom = ? OR email = ?)
                 LIMIT 1",
                [$role, $identitas, $identitas]
            );

            $akun = $stmt->fetch();

            // =====================================
            // LOGIN BERHASIL
            // =====================================

            if ($akun && password_verify($password, $akun['kata_sandi'])) {

                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id' => (int)$akun['id_pengguna'],
                    'nama' => $akun['nama'],
                    'role' => $akun['role']
                ];

                // Hapus riwayat percobaan login.
                unset($_SESSION['login_attempts']);
                unset($_SESSION['login_blocked_until']);

                redirect(
                    $akun['role'] === 'admin'
                    ? 'admin/dashboard.php'
                    : 'mahasiswa/dashboard.php'
                );
            }

            // =====================================
            // LOGIN GAGAL
            // =====================================

            $_SESSION['login_attempts'][] = $now;

            if (count($_SESSION['login_attempts']) >= 5) {

                // Blokir selama 30 detik setelah 5 kegagalan.
                $_SESSION['login_blocked_until'] = $now + 30;

                $error = 'Terlalu banyak percobaan masuk. Silakan coba lagi dalam 30 detik.';

            } else {

                $error = ($role === 'admin'
                    ? 'Username/email'
                    : 'NIM/email')
                    . ' atau kata sandi salah.';
            }
        }
    }
}

$isAdmin = $role === 'admin';

$judul = $isAdmin
    ? 'Masuk sebagai admin'
    : 'Masuk sebagai mahasiswa';
?>

<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e($judul) ?> - <?= e(APP_NAME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            min-height: 100%;
            font-family: Inter, Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #fff;
            color: #111;
        }

        /* LAYOUT UTAMA */

        .login-screen {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 53.35% 46.65%;
        }

        /* PANEL KIRI */

        .intro-panel {
            background: #4b5320;
            color: #fff;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 16vh 7.2% 50px;
        }

        .intro-content {
            width: 100%;
            max-width: 600px;
        }

        /* LOGO DAN JUDUL */

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #fff;
            text-decoration: none;
            font-size: 25px;
            font-weight: 700;
            margin: 0 0 20px 5px;
        }

        .brand-icon {
            width: 58px;
            height: 58px;
            border-radius: 15px;
            background: #627238;
            display: grid;
            place-items: center;
        }

        .brand-icon svg {
            width: 38px;
            height: 38px;
            fill: #fff;
        }

        /* LABEL MAHASISWA */

        .role-label {
            display: inline-block;
            min-width: 300px;
            text-align: center;
            background: #b5a900;
            color: #fff;
            border-radius: 25px;
            padding: 10px 22px;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 17px;
        }

        /* DESKRIPSI */

        .intro-heading {
            font-size: 24px;
            line-height: 1.4;
            font-weight: 500;
            margin: 0 0 26px 10px;
            max-width: 490px;
        }

        /* FITUR */

        .feature-list {
            display: grid;
            gap: 17px;
        }

        .feature {
            min-height: 78px;
            background: rgba(117,145,76,.36);
            border-radius: 21px;
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 19px 26px;
            color: #f4f5ed;
            font-size: 16px;
            line-height: 1.5;
        }

        .feature svg {
            width: 23px;
            height: 23px;
            flex: 0 0 23px;
            stroke: #e8eddb;
            fill: none;
            stroke-width: 1.8;
        }

        /* PANEL KANAN */

        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 45px;
            background: #fff;
        }

        .form-content {
            width: 100%;
            max-width: 440px;
            margin-top: 2px;
        }

        /* JUDUL LOGIN */

        .form-content h1 {
            font-size: 37px;
            line-height: 1.25;
            font-weight: 800;
            margin: 0 0 10px;
            letter-spacing: -0.8px;
        }

        .subtitle {
            font-size: 16px;
            color: #929292;
            margin: 0 0 43px;
        }

        /* PESAN */

        .alert {
            font-size: 14px;
            line-height: 1.5;
            padding: 13px 16px;
            border-radius: 10px;
            margin: -20px 0 20px;
        }

        .alert.err {
            background: #fff0ef;
            color: #a32720;
            border: 1px solid #f2d0cd;
        }

        .alert.ok {
            background: #eef8ec;
            color: #276b20;
        }

        /* INPUT */

        .field {
            margin-bottom: 23px;
        }

        .field label {
            display: block;
            color: #777;
            font-size: 14px;
            margin: 0 0 9px 15px;
        }

        .field input {
            width: 100%;
            height: 50px;
            border: 1px solid #dedede;
            border-radius: 26px;
            padding: 0 20px;
            font-family: inherit;
            font-size: 16px;
            outline: none;
            background: #fff;
            transition: border-color .15s, box-shadow .15s;
        }

        .field input:focus {
            border-color: #64743b;
            box-shadow: 0 0 0 3px rgba(75,83,32,.12);
        }

        /* FITUR LIHAT KATA SANDI */

        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            padding-right: 55px;
        }

        .toggle-password {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 30px;
            border: none;
            background: transparent;
            color: #68704e;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }

        .toggle-password:hover {
            color: #414b18;
        }

        .toggle-password svg {
            width: 21px;
            height: 21px;
            display: block;
        }

        .toggle-password svg[hidden] {
            display: none !important;
        }

        /* TOMBOL LOGIN */

        .submit-btn {
            width: 100%;
            height: 50px;
            border: 0;
            border-radius: 26px;
            background: #596b32;
            color: #fff;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 15px;
            transition: background .15s;
        }

        .submit-btn:hover {
            background: #414a1d;
        }

        /* LINK ADMIN DAN MAHASISWA */

        .switch-link {
            font-size: 14px;
            color: #888;
            text-align: left;
            margin: 20px 0 0 15px;
        }

        .switch-link a {
            color: #4b5320;
            text-decoration: none;
            font-weight: 700;
        }

        .switch-link a:hover {
            text-decoration: underline;
        }

        .prototype-note {
            font-size: 13px;
            line-height: 1.5;
            color: #888;
            margin: 9px 0 0 15px;
            max-width: 350px;
        }

        .register-note {
            font-size: 14px;
            color: #888;
            margin: 13px 0 0 15px;
        }

        .register-note a {
            color: #4b5320;
            text-decoration: none;
            font-weight: 700;
        }

        .register-note a:hover {
            text-decoration: underline;
        }

        /* RESPONSIVE TABLET */

        @media(max-width: 900px) {

            .login-screen {
                grid-template-columns: 1fr;
            }

            .intro-panel {
                min-height: 340px;
                padding: 45px 8%;
            }

            .intro-content {
                max-width: 600px;
            }

            .form-panel {
                padding: 55px 30px 70px;
            }

            .form-content {
                max-width: 450px;
            }
        }

        /* RESPONSIVE HP */

        @media(max-width: 480px) {

            .intro-panel {
                padding: 35px 6%;
                min-height: auto;
            }

            .brand {
                font-size: 20px;
            }

            .brand-icon {
                width: 48px;
                height: 48px;
            }

            .role-label {
                min-width: 220px;
                font-size: 14px;
            }

            .intro-heading {
                font-size: 19px;
            }

            .feature {
                font-size: 14px;
                padding: 15px;
                min-height: 65px;
            }

            .form-panel {
                padding: 45px 22px 55px;
            }

            .form-content h1 {
                font-size: 29px;
            }

            .subtitle {
                font-size: 14px;
                margin-bottom: 30px;
            }

            .field input {
                height: 47px;
            }

            .submit-btn {
                height: 47px;
            }
        }

        /* TAMPILAN HP, TERMASUK MODE SITUS DESKTOP */
        @media screen and (max-width: 600px),
               screen and (orientation: portrait) and (max-width: 1400px),
               screen and (any-pointer: coarse) and (max-width: 1400px) {

            /* Ukuran mengikuti lebar layar, termasuk viewport desktop HP. */
            :root {
                --login-unit: clamp(.9px, .25vw, 3.5px);
            }

            .login-screen {
                display: flex;
                flex-direction: column;
                min-height: 100vh;
                min-height: 100dvh;
            }

            .intro-panel {
                min-height: auto;
                padding: calc(24 * var(--login-unit)) 6%;
            }

            .intro-content,
            .form-content {
                width: 100%;
                max-width: none;
                min-width: 0;
            }

            .brand {
                gap: calc(12 * var(--login-unit));
                font-size: calc(23 * var(--login-unit));
                margin: 0 0 calc(14 * var(--login-unit));
            }

            .brand-icon {
                flex: 0 0 calc(46 * var(--login-unit));
                width: calc(46 * var(--login-unit));
                height: calc(46 * var(--login-unit));
                border-radius: calc(12 * var(--login-unit));
            }

            .brand-icon svg {
                width: calc(28 * var(--login-unit));
                height: calc(28 * var(--login-unit));
            }

            .role-label {
                min-width: 0;
                max-width: 100%;
                padding: calc(7 * var(--login-unit)) calc(16 * var(--login-unit));
                border-radius: calc(24 * var(--login-unit));
                font-size: max(13px, calc(14 * var(--login-unit)));
                margin: 0 0 calc(12 * var(--login-unit));
            }

            .intro-heading {
                max-width: none;
                font-size: max(15px, calc(17 * var(--login-unit)));
                margin: 0;
            }

            /* Ringkas panel agar formulir langsung terlihat di HP. */
            .feature-list {
                display: none;
            }

            .form-panel {
                display: block;
                flex: 1;
                padding: calc(32 * var(--login-unit)) 6% calc(40 * var(--login-unit));
            }

            .form-content {
                margin: 0;
            }

            .form-content h1 {
                font-size: calc(29 * var(--login-unit));
                letter-spacing: -.02em;
                margin: 0 0 calc(10 * var(--login-unit));
            }

            .subtitle {
                font-size: max(14px, calc(15 * var(--login-unit)));
                color: #6c6c6c;
                line-height: 1.5;
                margin: 0 0 calc(26 * var(--login-unit));
            }

            .field {
                margin-bottom: calc(19 * var(--login-unit));
            }

            .field label {
                font-size: max(14px, calc(15 * var(--login-unit)));
                color: #555;
                margin: 0 0 calc(8 * var(--login-unit)) calc(10 * var(--login-unit));
            }

            .field input,
            .submit-btn {
                height: max(46px, calc(50 * var(--login-unit)));
                font-size: max(16px, calc(16 * var(--login-unit)));
                border-radius: calc(26 * var(--login-unit));
            }

            .field input {
                padding: 0 calc(17 * var(--login-unit));
            }

            .password-wrapper input {
                padding-right: calc(58 * var(--login-unit));
            }

            .toggle-password {
                right: calc(12 * var(--login-unit));
                width: calc(38 * var(--login-unit));
                height: calc(38 * var(--login-unit));
                padding: calc(5 * var(--login-unit));
            }

            .toggle-password svg {
                width: calc(23 * var(--login-unit));
                height: calc(23 * var(--login-unit));
            }

            .submit-btn {
                margin-top: calc(6 * var(--login-unit));
            }

            .switch-link,
            .register-note,
            .prototype-note {
                max-width: none;
                color: #666;
                font-size: max(13px, calc(14 * var(--login-unit)));
                line-height: 1.6;
                margin: calc(16 * var(--login-unit)) 0 0;
            }

            .alert {
                font-size: max(14px, calc(15 * var(--login-unit)));
                padding: calc(12 * var(--login-unit));
                border-radius: calc(10 * var(--login-unit));
                margin: 0 0 calc(20 * var(--login-unit));
            }
        }

    </style>

</head>

<body>

<div class="login-screen">

    <!-- PANEL KIRI -->

    <aside class="intro-panel">

        <div class="intro-content">

            <a class="brand" href="<?= url('index.php') ?>">

                <span class="brand-icon" aria-hidden="true">

                    <svg viewBox="0 0 24 24">
                        <path d="M21.7 3.3a1 1 0 0 0-1.05-.18L2.8 10.2a1 1 0 0 0 .08 1.9l7.1 2.1 2.1 7.1a1 1 0 0 0 1.9.08l7.1-17.85a1 1 0 0 0-.38-1.23ZM11 12.9l-5.1-1.5 11.7-4.7-6.6 6.2Zm2.6 5.2-1.5-5.1 6.2-6.6-4.7 11.7Z"/>
                    </svg>

                </span>

                <span>Surat Mahasiswa</span>

            </a>

            <div class="role-label">
                <?= $isAdmin ? 'Khusus staf akademik' : 'Khusus mahasiswa' ?>
            </div>

            <p class="intro-heading">
                <?= $isAdmin
                    ? 'Kelola pengajuan surat mahasiswa dengan rapi.'
                    : 'Ajukan dan pantau surat mahasiswa dengan mudah.' ?>
            </p>

            <div class="feature-list">

                <div class="feature">

                    <svg viewBox="0 0 24 24">
                        <path d="m5 12 4 4L19 6"/>
                    </svg>

                    <span>
                        <?= $isAdmin
                            ? 'Periksa kelengkapan dokumen mahasiswa.'
                            : 'Ajukan surat dan unggah dokumen persyaratan.' ?>
                    </span>

                </div>

                <div class="feature">

                    <svg viewBox="0 0 24 24">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                    <span>
                        <?= $isAdmin
                            ? 'Proses, setujui, atau tolak pengajuan dengan catatan.'
                            : 'Pantau proses pengajuan dan catatan dari admin.' ?>
                    </span>

                </div>

                <div class="feature">

                    <svg viewBox="0 0 24 24">
                        <path d="M21 3 10 14M21 3l-7 18-4-7-7-4 18-7Z"/>
                    </svg>

                    <span>
                        <?= $isAdmin
                            ? 'Terbitkan surat dan pantau laporan.'
                            : 'Unduh surat yang telah selesai diterbitkan.' ?>
                    </span>

                </div>

            </div>

        </div>

    </aside>


    <!-- PANEL KANAN -->

    <main class="form-panel">

        <div class="form-content">

            <h1><?= e($judul) ?></h1>

            <p class="subtitle">
                <?= $isAdmin
                    ? 'Gunakan email staf akademik.'
                    : 'Gunakan NIM atau email mahasiswa.' ?>
            </p>


            <!-- PESAN NOTIFIKASI -->

            <?php if (!empty($_SESSION['flash'])):

                [$flashType, $flashMessage] = $_SESSION['flash'];

                unset($_SESSION['flash']);

            ?>

                <div class="alert <?= e($flashType) ?>">
                    <?= e($flashMessage) ?>
                </div>

            <?php endif; ?>


            <?php if ($error): ?>

                <div class="alert err" role="alert">
                    <?= e($error) ?>
                </div>

            <?php endif; ?>


            <!-- FORM LOGIN -->

            <form
                method="post"
                action="<?= url('login.php') ?>"
                autocomplete="on"
            >

                <?= csrf_field() ?>

                <input
                    type="hidden"
                    name="role"
                    value="<?= e($role) ?>"
                >

                <div class="field">

                    <label for="identitas">
                        <?= $isAdmin
                            ? 'Email staf'
                            : 'NIM atau email mahasiswa' ?>
                    </label>

                    <input
                        id="identitas"
                        type="text"
                        name="identitas"
                        value="<?= e($identitas) ?>"
                        required
                        autofocus
                        autocomplete="username"
                    >

                </div>


                <!-- INPUT KATA SANDI DENGAN IKON MATA -->

                <div class="field">

                    <label for="kata_sandi">
                        Kata sandi
                    </label>

                    <div class="password-wrapper">

                        <input
                            id="kata_sandi"
                            type="password"
                            name="kata_sandi"
                            required
                            autocomplete="current-password"
                        >

                        <button
                            type="button"
                            id="togglePassword"
                            class="toggle-password"
                            aria-label="Tampilkan kata sandi"
                            aria-pressed="false"
                        >

                            <!-- IKON MATA TERBUKA -->

                            <svg
                                id="eyeOpen"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >

                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>

                                <circle cx="12" cy="12" r="3"/>

                            </svg>


                            <!-- IKON MATA TERTUTUP -->

                            <svg
                                id="eyeClosed"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                hidden
                            >

                                <path d="M3 3l18 18"/>

                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>

                                <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-3 3.8"/>

                                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.5 0 2.8-.4 4-1"/>

                            </svg>

                        </button>

                    </div>

                </div>


                <button class="submit-btn" type="submit">

                    Masuk ke portal <?= $isAdmin ? 'admin' : 'mahasiswa' ?>

                </button>

            </form>


            <!-- PINDAH PORTAL -->

            <p class="switch-link">

                <?= $isAdmin ? 'Mahasiswa?' : 'Staf akademik?' ?>

                <a href="<?= url('login.php?role=' . ($isAdmin ? 'mahasiswa' : 'admin')) ?>">

                    Masuk sebagai <?= $isAdmin ? 'mahasiswa' : 'admin' ?>

                </a>

            </p>


            <!-- DAFTAR MAHASISWA / INFORMASI ADMIN -->

            <?php if ($isAdmin): ?>

                <p class="prototype-note">
                    Prototipe: isi data akun admin yang sudah terdaftar di database.
                </p>

            <?php else: ?>

                <p class="register-note">

                    Belum memiliki akun?

                    <a href="<?= url('register.php') ?>">
                        Daftar sebagai mahasiswa
                    </a>

                </p>

            <?php endif; ?>

        </div>

    </main>

</div>


<!-- JAVASCRIPT LIHAT / SEMBUNYIKAN PASSWORD -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const passwordInput = document.getElementById('kata_sandi');

    const togglePassword = document.getElementById('togglePassword');

    const eyeOpen = document.getElementById('eyeOpen');

    const eyeClosed = document.getElementById('eyeClosed');

    if (
        !passwordInput ||
        !togglePassword ||
        !eyeOpen ||
        !eyeClosed
    ) {
        return;
    }

    togglePassword.addEventListener('click', function () {

        const sedangTersembunyi =
            passwordInput.type === 'password';

        // Mengubah tipe input.
        passwordInput.type = sedangTersembunyi
            ? 'text'
            : 'password';

        // Mengganti ikon mata.
        eyeOpen.hidden = sedangTersembunyi;

        eyeClosed.hidden = !sedangTersembunyi;

        // Memperbarui keterangan aksesibilitas.
        togglePassword.setAttribute(
            'aria-label',
            sedangTersembunyi
                ? 'Sembunyikan kata sandi'
                : 'Tampilkan kata sandi'
        );

        togglePassword.setAttribute(
            'aria-pressed',
            sedangTersembunyi ? 'true' : 'false'
        );

    });

});

</script>

</body>
</html>
