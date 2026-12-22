<?php
require __DIR__ . '/../includes/bootstrap.php';

$u = require_login('mahasiswa');
$judul = 'Dashboard';

$c = [
    'Menunggu' => 0,
    'Diproses' => 0,
    'Disetujui' => 0,
    'Ditolak' => 0
];

// Menghitung status pengajuan mahasiswa
foreach (
    q(
        $pdo,
        'SELECT status, COUNT(*) n
        FROM pengajuan
        WHERE id_pengguna=?
        GROUP BY status',
        [$u['id']]
    ) as $r
) {
    $c[$r['status']] = $r['n'];
}

// Mengambil pengajuan yang masih berjalan
$jalan = q(
    $pdo,
    "SELECT p.*, j.nama_jenis, s.id_surat
    FROM pengajuan p
    JOIN jenis_surat j ON j.id_jenis=p.id_jenis
    LEFT JOIN surat s ON s.id_pengajuan=p.id_pengajuan
    WHERE p.id_pengguna=?
    AND (
        p.status IN ('Menunggu','Diproses')
        OR (p.status='Disetujui' AND s.id_surat IS NULL)
    )
    ORDER BY p.tanggal_pengajuan DESC",
    [$u['id']]
)->fetchAll();

// Mengambil lima pengajuan terbaru
$terbaru = q(
    $pdo,
    'SELECT p.*, j.nama_jenis
    FROM pengajuan p
    JOIN jenis_surat j ON j.id_jenis=p.id_jenis
    WHERE p.id_pengguna=?
    ORDER BY p.tanggal_pengajuan DESC
    LIMIT 5',
    [$u['id']]
)->fetchAll();

// Mengambil tiga notifikasi terbaru
$notifs = q(
    $pdo,
    'SELECT *
    FROM notifikasi
    WHERE id_pengguna=?
    ORDER BY waktu DESC
    LIMIT 3',
    [$u['id']]
)->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<!-- ================= DASHBOARD MAHASISWA ================= -->

<section class="student-dashboard">
    <div class="dashboard-welcome">
        <div>
            <h1>Halo, <?= e($u['nama']) ?></h1>
            <p class="muted">Ringkasan pengajuan surat Anda.</p>
        </div>
        <a class="btn" href="<?= url('mahasiswa/ajukan.php') ?>">+ Ajukan surat</a>
    </div>

<!-- Statistik pengajuan -->
<div class="grid g4 dashboard-stats">
    <?php foreach ($c as $s => $n): ?>
        <div class="card stat">
            <div class="n"><?= $n ?></div>
            <?= pill($s) ?>
        </div>
    <?php endforeach; ?>
</div>

<!-- Pengajuan berjalan -->
<div class="card">
    <h2>Pengajuan berjalan</h2>

    <?php if (!$jalan): ?>
        <p class="muted dashboard-empty">
            Tidak ada pengajuan berjalan.
            <a href="<?= url('mahasiswa/ajukan.php') ?>">Ajukan surat baru.</a>
        </p>
    <?php endif; ?>

    <?php foreach ($jalan as $p): ?>

        <p>
            <a href="<?= url('mahasiswa/detail.php?id=' . $p['id_pengajuan']) ?>">
                <?= e($p['nama_jenis']) ?>
            </a>

            <?= pill($p['status']) ?>
        </p>

        <div class="bar">
            <i style="width:<?= progres($p['status'], $p['id_surat']) ?>%"></i>
        </div>

    <?php endforeach; ?>
</div>

<!-- Notifikasi dan pengajuan terbaru -->
<div class="grid g2 dashboard-recent">

    <!-- Notifikasi -->
    <div class="card">
        <h2>Notifikasi terbaru</h2>

        <?php if (!$notifs): ?>
            <p class="muted">
                Belum ada notifikasi. Pembaruan status surat dari admin akan muncul di sini.
            </p>
        <?php endif; ?>

        <?php foreach ($notifs as $n): ?>

            <p>
                <a href="<?= url('notifikasi.php?buka=' . $n['id_notifikasi']) ?>">
                    <?= e($n['pesan']) ?>
                </a>
                <br>

                <span class="muted">
                    <?= tgl($n['waktu'], true) ?>
                </span>
            </p>

        <?php endforeach; ?>
    </div>

    <!-- Pengajuan terbaru -->
    <div class="card">
        <h2>Pengajuan terbaru</h2>

        <?php if (!$terbaru): ?>
            <p class="muted">
                Belum ada pengajuan. Surat yang sudah Anda ajukan akan muncul di sini.
            </p>
        <?php endif; ?>

        <?php foreach ($terbaru as $p): ?>

            <p>
                <a href="<?= url('mahasiswa/detail.php?id=' . $p['id_pengajuan']) ?>">
                    <?= e($p['nama_jenis']) ?>
                </a>

                <?= pill($p['status']) ?>

                <br>

                <span class="muted">
                    <?= tgl($p['tanggal_pengajuan']) ?>
                </span>
            </p>

        <?php endforeach; ?>
    </div>

</div>




<?php if (!$terbaru): ?>
<section class="card dashboard-guide" aria-labelledby="dashboard-guide-title">
    <h2 id="dashboard-guide-title">Cara mengajukan surat</h2>
    <p class="muted">Ikuti langkah berikut untuk memulai pengajuan.</p>
    <ol class="dashboard-steps">
        <li>
            <span class="dashboard-step-number" aria-hidden="true">1</span>
            <div><strong>Pilih jenis surat</strong><p>Buka menu Ajukan Surat, pilih jenis surat, lalu isi tujuan dan keperluan.</p></div>
        </li>
        <li>
            <span class="dashboard-step-number" aria-hidden="true">2</span>
            <div><strong>Unggah dokumen</strong><p>Lengkapi persyaratan sesuai jenis surat dan kirim pengajuan.</p></div>
        </li>
        <li>
            <span class="dashboard-step-number" aria-hidden="true">3</span>
            <div><strong>Pantau status</strong><p>Lihat perkembangan surat melalui Riwayat Pengajuan dan Notifikasi.</p></div>
        </li>
    </ol>
</section>
<?php endif; ?>
</section>

<!-- ================= MODAL KONFIRMASI LOGOUT ================= -->

<style>
.logout-confirm-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(20, 40, 45, 0.55);
    backdrop-filter: blur(2px);
    justify-content: center;
    align-items: center;
    z-index: 999999;
    padding: 20px;
}

.logout-confirm-overlay.active {
    display: flex;
}

.logout-confirm-box {
    background: #ffffff;
    width: 395px;
    max-width: 100%;
    padding: 34px 35px;
    border-radius: 25px;
    box-shadow: 0 15px 45px rgba(0, 0, 0, 0.18);
    animation: logoutShow 0.2s ease-out;
}

@keyframes logoutShow {
    from {
        opacity: 0;
        transform: translateY(10px) scale(0.97);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.logout-confirm-box h3 {
    font-size: 20px;
    font-weight: 600;
    color: #26352d;
    margin: 0 0 10px;
}

.logout-confirm-box p {
    font-size: 13px;
    line-height: 1.6;
    color: #777d73;
    margin: 0 0 27px;
}

.logout-confirm-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 12px;
}

.logout-confirm-actions form {
    margin: 0;
}

.logout-btn-cancel,
.logout-btn-confirm {
    border: none;
    padding: 12px 21px;
    border-radius: 25px;
    font-size: 13px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.2s;
    white-space: nowrap;
}

.logout-btn-cancel {
    background: #eeeeea;
    border: 1px solid #d0d0c9;
    color: #44483e;
}

.logout-btn-cancel:hover {
    background: #deded8;
}

.logout-btn-confirm {
    background: #414b18;
    color: #ffffff;
}

.logout-btn-confirm:hover {
    background: #303912;
}

@media (max-width: 480px) {
    .logout-confirm-box {
        padding: 28px 23px;
    }

    .logout-confirm-actions {
        gap: 8px;
    }

    .logout-btn-cancel,
    .logout-btn-confirm {
        padding: 11px 16px;
        font-size: 12px;
    }
}
</style>


<!-- Tampilan modal -->
<div
    id="logoutConfirmModal"
    class="logout-confirm-overlay"
    role="dialog"
    aria-modal="true"
    aria-labelledby="logoutConfirmTitle"
>
    <div class="logout-confirm-box">

        <h3 id="logoutConfirmTitle">
            Keluar dari Akun?
        </h3>

        <p>
            Anda akan keluar dan perlu masuk lagi
            untuk mengakses sistem.
        </p>

        <div class="logout-confirm-actions">

            <button
                type="button"
                id="logoutCancelBtn"
                class="logout-btn-cancel"
            >
                Batal
            </button>

            <form
                method="POST"
                action="<?= e(url('logout.php')) ?>"
            >

                <?= csrf_field() ?>

                <button
                    type="submit"
                    class="logout-btn-confirm"
                >
                    Ya, lanjutkan
                </button>

            </form>

        </div>

    </div>
</div>


<!-- ================= JAVASCRIPT LOGOUT ================= -->

<script>
(function () {

    const modal = document.getElementById('logoutConfirmModal');
    const cancelBtn = document.getElementById('logoutCancelBtn');

    if (!modal || !cancelBtn) {
        return;
    }

    // Membuka modal logout
    function openLogoutModal() {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // Menutup modal logout
    function closeLogoutModal() {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Memeriksa alamat logout
    function isLogoutUrl(address) {
        try {
            const pathname = new URL(
                address,
                window.location.href
            ).pathname;

            return /\/logout\.php$/i.test(pathname);

        } catch (error) {
            return false;
        }
    }

    // Menangkap tombol logout pada header/sidebar
    document.addEventListener('click', function (event) {

        const link = event.target.closest('a[href]');

        if (!link || !isLogoutUrl(link.href)) {
            return;
        }

        event.preventDefault();
        event.stopImmediatePropagation();

        openLogoutModal();

    }, true);

    // Menangkap form logout lama
    document.addEventListener('submit', function (event) {

        const form = event.target;

        if (
            !(form instanceof HTMLFormElement) ||
            modal.contains(form)
        ) {
            return;
        }

        const action = form.getAttribute('action') || '';

        if (!isLogoutUrl(action)) {
            return;
        }

        event.preventDefault();
        event.stopImmediatePropagation();

        openLogoutModal();

    }, true);

    // Tombol Batal
    cancelBtn.addEventListener('click', function () {
        closeLogoutModal();
    });

    // Klik di luar kotak modal
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeLogoutModal();
        }
    });

    // Tombol Escape
    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            modal.classList.contains('active')
        ) {
            closeLogoutModal();
        }
    });

})();
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
