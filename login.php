<?php
require __DIR__ . '/includes/bootstrap.php';

if (user()) {
    redirect(user()['role'] === 'admin' ? 'admin/dashboard.php' : 'mahasiswa/dashboard.php');
}

$error = '';
$identitas = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $now = time();
    $identitas = trim($_POST['identitas'] ?? '');
    $password = (string)($_POST['kata_sandi'] ?? '');
    $blockedUntil = (int)($_SESSION['login_blocked_until'] ?? 0);

    if ($blockedUntil > $now) {
        $error = 'Terlalu banyak percobaan masuk. Coba lagi dalam ' . ($blockedUntil - $now) . ' detik.';
    } else {
        unset($_SESSION['login_blocked_until']);
        $_SESSION['login_attempts'] = array_values(array_filter(
            $_SESSION['login_attempts'] ?? [],
            static fn($t) => $t > $now - 30
        ));
        if (count($_SESSION['login_attempts']) >= 5) {
            $_SESSION['login_blocked_until'] = $now + 30;
            $error = 'Terlalu banyak percobaan masuk. Coba lagi dalam 30 detik.';
        } elseif ($identitas === '' || $password === '') {
            $error = 'Isi identitas dan kata sandi terlebih dahulu.';
        } else {
            // Peran ditentukan oleh database, bukan oleh input pengguna.
            $stmt = q($pdo, "SELECT * FROM pengguna WHERE email = ? OR (role = 'mahasiswa' AND nim = ?) OR (role = 'admin' AND username = ?) LIMIT 2", [$identitas, $identitas, $identitas]);
            $akunList = $stmt->fetchAll();
            $akun = count($akunList) === 1 ? $akunList[0] : null;
            if ($akun && in_array($akun['role'], ['admin', 'mahasiswa'], true) && password_verify($password, $akun['kata_sandi'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => (int)$akun['id_pengguna'],
                    'nama' => $akun['nama'],
                    'role' => $akun['role']
                ];
                unset($_SESSION['login_attempts'], $_SESSION['login_blocked_until']);
                redirect($akun['role'] === 'admin' ? 'admin/dashboard.php' : 'mahasiswa/dashboard.php');
            }
            $_SESSION['login_attempts'][] = $now;
            if (count($_SESSION['login_attempts']) >= 5) {
                $_SESSION['login_blocked_until'] = $now + 30;
                $error = 'Terlalu banyak percobaan masuk. Coba lagi dalam 30 detik.';
            } else {
                $error = 'NIM, username, email, atau kata sandi salah.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Masuk | <?= e(APP_NAME) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Inter,Arial,sans-serif;color:#151515;background:#fff}
.login-screen{min-height:100vh;display:grid;grid-template-columns:56% 44%}
.intro-panel{background:#47511e;color:#fff;display:flex;align-items:center;padding:70px clamp(30px,6vw,100px)}
.intro-content{width:100%;max-width:510px}
.brand{display:flex;align-items:center;gap:10px;font-size:17px;font-weight:600;margin-bottom:4px}
.brand-link{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none;width:fit-content;border-radius:9px}.brand-link:hover{opacity:.86}.brand-link:focus-visible{outline:3px solid #d6d986;outline-offset:5px}.brand-icon{display:grid;place-items:center;width:35px;height:35px;background:#596c35;border-radius:8px;font-size:24px}
.role-label{display:inline-block;background:#b6ab0b;padding:5px 25px;border-radius:22px;font-size:13px;margin-bottom:12px}
.intro-heading{font-size:clamp(24px,2.25vw,34px);line-height:1.25;font-weight:800;max-width:400px;margin:0 0 24px}
.feature-list{display:grid;gap:16px}
.feature{background:#596d34;border-radius:16px;padding:19px 26px;font-size:14px;line-height:1.5;min-height:62px}
.form-panel{display:flex;justify-content:center;align-items:center;padding:55px clamp(25px,5vw,90px)}
.form-content{width:100%;max-width:400px}
h1{font-size:clamp(28px,2.5vw,37px);margin:0 0 8px;font-weight:800;letter-spacing:-.7px}
.subtitle{color:#888;font-size:14px;margin:0 0 42px}
.field{margin-bottom:20px}
.field label{display:block;margin:0 0 8px 13px;font-size:12px;color:#666}
.field input{display:block;width:100%;height:45px;border:1px solid #dedede;border-radius:25px;padding:0 17px;font:14px Inter,Arial,sans-serif;outline:none}
.field input:focus{border-color:#596d34;box-shadow:0 0 0 3px #596d3420}
.password-wrapper{position:relative}
.password-wrapper input{padding-right:58px}
.toggle-password{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:0;cursor:pointer;color:#596d34;font-size:12px;padding:8px}
.submit-btn{width:100%;height:45px;border:0;border-radius:25px;background:#596d34;color:#fff;font-weight:700;font-family:inherit;cursor:pointer;margin-top:12px}
.submit-btn:hover{background:#46551e}
.register-note{text-align:center;font-size:12px;color:#888;margin-top:22px}
.register-note a{color:#47511e;font-weight:700;text-decoration:none}
.alert{padding:12px 15px;border-radius:10px;font-size:13px;margin-bottom:20px;line-height:1.5}
.alert.err{background:#fff0ef;color:#a32720;border:1px solid #f2d0cd}
.alert.ok{background:#eef8ec;color:#276b20}
@media(max-width:800px){.login-screen{grid-template-columns:1fr}.intro-panel{padding:42px 7%}.intro-heading{font-size:25px}.feature{padding:14px 20px;min-height:auto}.form-panel{padding:60px 7%}.form-content{max-width:460px}}
@media(max-width:420px){.intro-panel{padding:32px 6%}.form-panel{padding:45px 6%}.feature-list{gap:10px}.intro-heading{font-size:23px}}
</style>
</head>
<body>
<div class="login-screen">
<aside class="intro-panel">
 <div class="intro-content">
  <div class="brand"><a class="brand-link" href="<?= url('index.php') ?>" aria-label="Kembali ke halaman utama"><span class="brand-icon" aria-hidden="true">➤</span><span>Surat Mahasiswa</span></a></div>
  <div class="role-label">Portal Akademik</div>
  <h2 class="intro-heading">Urus surat kampus<br>tanpa bolak-balik ke<br>bagian akademik</h2>
  <div class="feature-list">
   <div class="feature">Unggah dokumen persyaratan dan ajukan surat dari mana saja.</div>
   <div class="feature">Pantau setiap tahap pemeriksaan secara langsung.</div>
   <div class="feature">Unduh surat final dalam format PDF.</div>
  </div>
 </div>
</aside>
<main class="form-panel">
 <div class="form-content">
  <h1>Layanan Surat Digital</h1>
  <p class="subtitle">Gunakan email atau NIM akunmu.</p>
  <?php if (!empty($_SESSION['flash'])): ?>
   <?php [$flashType, $flashMessage] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
   <div class="alert <?= e($flashType === 'ok' ? 'ok' : 'err') ?>" role="status"><?= e($flashMessage) ?></div>
  <?php endif; ?>
  <?php if ($error): ?><div class="alert err" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="<?= url('login.php') ?>">
   <?= csrf_field() ?>
   <div class="field"><label for="identitas">NIM atau email</label><input id="identitas" type="text" name="identitas" value="<?= e($identitas) ?>" required autofocus autocomplete="username"></div>
   <div class="field"><label for="kata_sandi">Kata sandi</label><div class="password-wrapper"><input id="kata_sandi" type="password" name="kata_sandi" required autocomplete="current-password"><button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan kata sandi" aria-pressed="false">Lihat</button></div></div>
   <button class="submit-btn" type="submit">Masuk</button>
  </form>
  <p class="register-note">Belum memiliki akun mahasiswa? <a href="<?= url('register.php') ?>">Daftar di sini</a></p>
 </div>
</main>
</div>
<script>
const toggle=document.getElementById('togglePassword');
const password=document.getElementById('kata_sandi');
toggle.addEventListener('click',()=>{const show=password.type==='password';password.type=show?'text':'password';toggle.textContent=show?'Sembunyikan':'Lihat';toggle.setAttribute('aria-pressed',String(show));toggle.setAttribute('aria-label',show?'Sembunyikan kata sandi':'Tampilkan kata sandi');});
</script>
</body>
</html>
