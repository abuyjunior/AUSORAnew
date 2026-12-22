<div class="topbar-in">
    <a class="brand" href="admin.php" aria-label="AUSORA beranda admin">
        <img class="brand-mark" src="assets/logoyaa.svg" width="45" height="45" alt="" aria-hidden="true">
        <span class="brand-name">AUSORA</span>
        <span class="mode-tag admin" id="roleTag">Admin</span>
    </a>
    <div class="topbar-right">
        <div class="usermenu" id="userMenu">
            <button type="button" class="usermenu-trigger" id="userMenuBtn" aria-haspopup="menu" aria-expanded="false"
                aria-controls="userMenuList" aria-label="Menu akun">
                <span class="avatar" id="avatar" aria-hidden="true"></span>
                <span class="u-text"><strong id="userName"></strong><small id="userRole"></small></span>
                <svg class="usermenu-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </button>
            <div class="usermenu-list" id="userMenuList" role="menu" aria-label="Akun" hidden>
                <div class="usermenu-head" aria-hidden="true"><strong data-um-name></strong><small data-um-role></small>
                </div>
                <button type="button" class="usermenu-item" role="menuitem" id="profileBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M4 21a8 8 0 0 1 16 0" />
                    </svg>
                    Profil
                </button>
                <button type="button" class="usermenu-item" role="menuitem" id="passBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <rect x="4" y="11" width="16" height="10" rx="2" />
                        <path d="M8 11V8a4 4 0 0 1 8 0v3" />
                    </svg>
                    Kata sandi
                </button>
                <div class="usermenu-sep" role="separator"></div>
                <button type="button" class="usermenu-item danger" role="menuitem" id="logoutBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <path d="m16 17 5-5-5-5" />
                        <path d="M21 12H9" />
                    </svg>
                    Keluar
                </button>
            </div>
        </div>
    </div>
</div>