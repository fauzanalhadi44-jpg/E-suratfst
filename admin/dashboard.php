
<?php
require __DIR__ . '/../includes/bootstrap.php';

$u = require_login('admin');
$judul = 'Dashboard Admin';

$c = [
    'Menunggu' => 0,
    'Diproses' => 0,
    'Disetujui' => 0,
    'Ditolak' => 0
];

foreach ($pdo->query('SELECT status, COUNT(*) n FROM pengajuan GROUP BY status')->fetchAll() as $r) {
    $c[$r['status']] = $r['n'];
}

// Data pengajuan enam bulan terakhir
$bulan = [];

for ($i = 5; $i >= 0; $i--) {
    $bulan[date('Y-m', strtotime("first day of -$i month"))] = 0;
}

foreach (
    q(
        $pdo,
        "SELECT DATE_FORMAT(tanggal_pengajuan,'%Y-%m') ym,
        COUNT(*) n
        FROM pengajuan
        WHERE tanggal_pengajuan >= ?
        GROUP BY ym",
        [date('Y-m-01', strtotime('first day of -5 month'))]
    )->fetchAll() as $r
) {
    if (isset($bulan[$r['ym']])) {
        $bulan[$r['ym']] = (int)$r['n'];
    }
}

$max = max(1, max($bulan));

// Pengajuan terbaru
$terbaru = $pdo->query(
    'SELECT p.*, u.nama, u.nim, j.nama_jenis
    FROM pengajuan p
    JOIN pengguna u ON u.id_pengguna=p.id_pengguna
    JOIN jenis_surat j ON j.id_jenis=p.id_jenis
    ORDER BY p.tanggal_pengajuan DESC
    LIMIT 8'
)->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<!-- ================= DASHBOARD ADMIN ================= -->

<h1>Dashboard Admin</h1>

<div class="grid g4">
    <?php foreach ($c as $s => $n): ?>
        <a
            class="card stat"
            style="text-decoration:none;color:inherit"
            href="<?= url('admin/pengajuan.php?status=' . $s) ?>"
        >
            <div class="n"><?= $n ?></div>
            <?= pill($s) ?>
        </a>
    <?php endforeach; ?>
</div>

<!-- Grafik pengajuan -->
<div class="card">
    <h2>Pengajuan per bulan (6 bulan terakhir)</h2>

    <div class="chart">
        <?php foreach ($bulan as $ym => $n): ?>
            <div>
                <small><?= $n ?></small>

                <i style="height:<?= round($n / $max * 120) ?>px"></i>

                <small>
                    <?= date('M y', strtotime($ym . '-01')) ?>
                </small>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Tabel pengajuan terbaru -->
<div class="card tablewrap">
    <h2>Pengajuan terbaru</h2>

    <table>
        <tr>
            <th>No.</th>
            <th>Mahasiswa</th>
            <th>Jenis</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th></th>
        </tr>

        <?php foreach ($terbaru as $r): ?>
            <tr>
                <td><?= e($r['nomor_pengajuan']) ?></td>

                <td>
                    <?= e($r['nama']) ?><br>
                    <span class="muted"><?= e($r['nim']) ?></span>
                </td>

                <td><?= e($r['nama_jenis']) ?></td>

                <td><?= tgl($r['tanggal_pengajuan']) ?></td>

                <td><?= pill($r['status']) ?></td>

                <td>
                    <a
                        class="btn sm sec"
                        href="<?= url('admin/detail.php?id=' . $r['id_pengajuan']) ?>"
                    >
                        Buka
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>

        <?php if (!$terbaru): ?>
            <tr>
                <td colspan="6" class="muted">
                    Belum ada pengajuan.
                </td>
            </tr>
        <?php endif; ?>
    </table>
</div>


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


<!-- Isi modal -->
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

            <!-- Tombol batal -->
            <button
                type="button"
                id="logoutCancelBtn"
                class="logout-btn-cancel"
            >
                Batal
            </button>

            <!-- Form logout dengan keamanan CSRF -->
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

    // Membuka modal
    function openLogoutModal() {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // Menutup modal
    function closeLogoutModal() {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Memeriksa apakah alamat mengarah ke logout.php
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

    /*
     * Menangkap tombol/link logout yang sudah ada
     * di header atau sidebar.
     */
    document.addEventListener('click', function (event) {

        const link = event.target.closest('a[href]');

        if (!link || !isLogoutUrl(link.href)) {
            return;
        }

        event.preventDefault();
        event.stopImmediatePropagation();

        openLogoutModal();

    }, true);

    /*
     * Menangkap form logout lama jika ada.
     * Form modal sendiri tidak ikut ditangkap.
     */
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

    // Klik area luar modal untuk menutup
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeLogoutModal();
        }
    });

    // Tombol Escape untuk menutup modal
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
