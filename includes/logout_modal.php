<!-- ================= MODAL KONFIRMASI LOGOUT ================= -->

<style>
/* Shared logout confirmation */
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


