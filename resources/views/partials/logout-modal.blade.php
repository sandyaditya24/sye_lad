<style>
    .syelad-logout-modal .modal-content {
        background-color: #ffffff;
        border: 1px solid #E5C5C9;
        border-radius: 18px;
        box-shadow: 0 14px 36px rgba(102, 42, 47, 0.18);
        padding: 28px 24px 24px;
    }

    .syelad-logout-icon-circle {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        border: 1.5px solid #D9AFB4;
        background-color: #FDF6F7;
        color: #A34E54;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin: 0 auto 14px;
    }

    .syelad-logout-title {
        font-size: 16.5px;
        font-weight: 700;
        color: #1F1F1F;
        margin-bottom: 6px;
    }

    .syelad-logout-desc {
        font-size: 13px;
        color: #666666;
        line-height: 1.45;
        margin: 0 auto 22px;
        max-width: 260px;
    }

    .syelad-logout-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin: 0;
    }

    .btn-syelad-batal {
        flex: 1;
        padding: 9px 16px;
        border-radius: 10px;
        border: 1px solid #E2C0C4;
        background-color: #F3E5E7;
        color: #333333;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-syelad-batal:hover {
        background-color: #EAD0D3;
        color: #111111;
    }

    .btn-syelad-keluar {
        flex: 1;
        padding: 9px 16px;
        border-radius: 10px;
        border: none;
        background-color: #A34E54;
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-syelad-keluar:hover {
        background-color: #8B3E43;
        color: #ffffff;
    }
</style>

<div class="modal fade syelad-logout-modal" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 380px;">
        <div class="modal-content text-center">
            <div class="syelad-logout-icon-circle">
                <i class="bi bi-box-arrow-right"></i>
            </div>
            <h5 class="syelad-logout-title" id="logoutModalLabel">Konfirmasi Logout</h5>
            <p class="syelad-logout-desc">Apakah Anda yakin ingin keluar dari akun SYE_LAD sekarang?</p>
            <form method="POST" action="{{ route('logout') }}" class="syelad-logout-actions">
                @csrf
                <button type="button" class="btn-syelad-batal" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn-syelad-keluar">Keluar</button>
            </form>
        </div>
    </div>
</div>
