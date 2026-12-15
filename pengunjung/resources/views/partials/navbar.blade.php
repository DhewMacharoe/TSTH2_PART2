@php
    $currentLocale = app()->getLocale();
@endphp

@include('partials.responsive-scale')

<style>
    /* Prevent overflow-x and guarantee scrollbar stability */
    html {
        overflow-y: scroll;
    }
    html, body {
        overflow-x: clip !important;
    }

    /* ═══════════════════════════════════════════════
       2-TIER NAVBAR SYSTEM (PERSIS SEPERTI GAMBAR)
       ═══════════════════════════════════════════════ */
    .tsth2-navbar-wrapper {
        --font-heading: 'Outfit', sans-serif;
        --font-body: 'Inter', sans-serif;
        position: sticky !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        z-index: 1000 !important;
        font-family: 'Inter', sans-serif !important;
        line-height: 1.65 !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06) !important;
        transition: all 0.3s ease;
    }
    .tsth2-navbar-wrapper *,
    .tsth2-navbar-wrapper *::before,
    .tsth2-navbar-wrapper *::after {
        box-sizing: border-box !important;
    }

    /* ── 1. TOP BAR (WARNA ATAS: HIJAU TUA BOTANIK #0e342a) ── */
    .top-header-bar {
        background: #0e342a !important;
        color: #ffffff !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 0.825rem !important;
        font-weight: 500 !important;
        line-height: 1.5 !important;
        height: 38px !important;
        display: flex !important;
        align-items: center !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.12) !important;
    }
    .top-header-container {
        width: 100%;
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-sizing: border-box;
    }
    .top-header-left {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: rgba(255, 255, 255, 0.85);
        font-size: 0.775rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .top-header-right {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-left: auto;
    }
    .top-nav-link {
        color: #ffffff;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.8rem;
        transition: opacity 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }
    .top-nav-link:hover {
        opacity: 0.85;
        text-decoration: underline;
    }
    .top-nav-divider {
        color: rgba(255, 255, 255, 0.35);
        font-size: 0.8rem;
    }

    /* Top Language Dropdown with Flag (Seperti di gambar) */
    .lang-top-dropdown {
        position: relative;
        display: inline-block;
    }
    .lang-top-btn {
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 6px;
        padding: 3px 8px;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.2s ease;
        line-height: 1;
    }
    .lang-top-btn:hover,
    .lang-top-dropdown.is-open .lang-top-btn {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.45);
    }
    .lang-top-caret {
        transition: transform 0.2s ease;
        stroke-width: 2.5;
    }
    .lang-top-dropdown.is-open .lang-top-caret {
        transform: rotate(180deg);
    }
    .lang-top-menu {
        position: absolute;
        top: calc(100% + 6px);
        right: 0;
        background: #ffffff;
        color: #1e293b;
        border-radius: 10px;
        box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.2), 0 4px 8px -2px rgba(0, 0, 0, 0.1);
        border: 1px solid #e2e8f0;
        padding: 5px;
        min-width: 175px;
        z-index: 1050;
        display: none;
        box-sizing: border-box;
    }
    .lang-top-dropdown.is-open .lang-top-menu {
        display: block !important;
        animation: dropFadeIn 0.2s ease-out;
    }
    .lang-top-item {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 8px 12px;
        background: none;
        border: none;
        border-radius: 6px;
        font-size: 0.825rem;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
        text-align: left;
        transition: background 0.15s, color 0.15s;
        box-sizing: border-box;
    }
    .lang-top-item:hover {
        background: #f0fdf4;
        color: #164E3F;
    }
    .lang-top-item.active {
        background: #f0fdf4;
        color: #164E3F;
        font-weight: 700;
    }

    /* ── 2. MAIN BAR (WARNA BAWAH: WHITE #ffffff) ── */
    .main-header,
    .main-header.scrolled {
        background: #ffffff !important;
        border-bottom: 1px solid rgba(0, 0, 0, 0.08) !important;
        padding: 0.65rem 0 !important;
        box-shadow: none !important;
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        transition: none !important;
    }
    .header-container {
        width: 100% !important;
        max-width: 1280px !important;
        margin: 0 auto !important;
        padding: 0 1.5rem !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        box-sizing: border-box !important;
        gap: 1.5rem !important;
        flex-wrap: nowrap !important; /* JANGAN TURUN KEBAWAH */
    }

    /* Logo & Institutional Title */
    .logo-container {
        display: flex !important;
        align-items: center !important;
        gap: 0.75rem !important;
        text-decoration: none !important;
        flex-shrink: 0 !important;
    }
    .logo-container img,
    .logo-container:hover img {
        height: 44px !important;
        width: auto !important;
        display: block !important;
        object-fit: contain !important;
        flex-shrink: 0 !important;
        transform: none !important;
    }
    .logo-title-wrap {
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        min-width: 0 !important;
    }
    .logo-text {
        color: #0f172a !important;
        font-size: 1.25rem !important;
        line-height: 1.15 !important;
        font-weight: 800 !important;
        letter-spacing: -0.02em !important;
        font-family: 'Outfit', sans-serif !important;
    }
    .logo-subtext {
        color: #64748b !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 0.72rem !important;
        font-weight: 600 !important;
        line-height: 1.2 !important;
        letter-spacing: 0.2px !important;
        display: block !important;
        white-space: nowrap !important;
    }

    /* ── MENU NAVIGASI: TIDAK SEMUA HURUF KAPITAL & HARUS SEBARIS ── */
    .nav-menu {
        display: flex !important;
        align-items: center !important;
        gap: 1.35rem !important; /* Gap proporsional agar muat 1 baris */
        flex-wrap: nowrap !important; /* DIJAMIN SEBARIS */
        margin: 0 !important;
        padding: 0 !important;
    }
    .nav-link {
        color: #1e293b !important;
        font-family: 'Outfit', sans-serif !important;
        font-weight: 600 !important;
        font-size: 0.925rem !important; /* Ukuran terbaca, proporsional */
        line-height: 1.5 !important;
        letter-spacing: 0px !important;
        text-transform: none !important; /* JANGAN SEMUA HURUF KAPITAL */
        white-space: nowrap !important; /* SEBARIS */
        text-decoration: none !important;
        padding: 0.45rem 0.25rem !important;
        position: relative !important;
        transition: color 0.2s ease !important;
        flex-shrink: 0 !important;
        background: transparent !important;
        border-radius: 0 !important;
        display: inline-block !important;
    }
    .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0%;
        height: 2.5px;
        background: #164E3F;
        border-radius: 99px;
        transition: width 0.25s ease;
        transform: none !important;
    }
    .nav-link:hover::after,
    .nav-link.active::after {
        width: 100% !important;
    }
    .nav-link:hover,
    .nav-link.active {
        color: #164E3F !important;
        background: transparent !important;
    }

    /* Clean trigger button for Katalog dropdown in navbar */
    .nav-dropdown {
        position: relative;
        display: inline-flex;
        align-items: center;
        flex-shrink: 0;
    }
    .nav-dropdown-btn-clean {
        background: none !important;
        border: none;
        cursor: pointer;
        font-family: var(--font-heading, sans-serif);
        font-size: 0.925rem;
        font-weight: 600;
        text-transform: none !important; /* JANGAN SEMUA HURUF KAPITAL */
        white-space: nowrap !important; /* SEBARIS */
        color: #1e293b;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 0.45rem 0.25rem;
        position: relative;
        transition: color 0.2s ease;
        flex-shrink: 0;
        border-radius: 0 !important;
    }
    .nav-dropdown-btn-clean::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0%;
        height: 2.5px;
        background: #164E3F;
        border-radius: 99px;
        transition: width 0.25s ease;
        transform: none !important;
    }
    .nav-dropdown-btn-clean:hover::after,
    .nav-dropdown.is-open .nav-dropdown-btn-clean::after {
        width: 100% !important;
    }
    .nav-dropdown-btn-clean:hover,
    .nav-dropdown.is-open .nav-dropdown-btn-clean {
        color: #164E3F !important;
        background: transparent !important;
    }
    .dropdown-arrow-icon {
        transition: transform 0.25s ease;
    }
    .nav-dropdown.is-open .dropdown-arrow-icon {
        transform: rotate(180deg);
    }

    .tsth2-dropdown-menu {
        position: absolute;
        top: calc(100% + 10px);
        left: 0;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        box-shadow: 0 12px 28px -4px rgba(15, 23, 42, 0.15), 0 4px 10px -2px rgba(15, 23, 42, 0.08);
        padding: 6px 0;
        z-index: 1050;
        display: none;
        min-width: 220px;
        box-sizing: border-box;
    }
    .tsth2-dropdown-menu.is-active {
        display: block !important;
        animation: dropFadeIn 0.2s ease-out;
    }
    .dropdown-plain-item {
        display: block;
        padding: 11px 18px;
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
        text-decoration: none;
        transition: background-color 0.15s ease, color 0.15s ease;
        text-transform: none;
        white-space: nowrap;
    }
    .dropdown-plain-item:not(:last-child) {
        border-bottom: 1px solid #f1f5f9;
    }
    .dropdown-plain-item:hover {
        background-color: #f0fdf4;
        color: #164E3F;
    }

    /* Action button di kanan (Pill button seperti tombol Register di gambar ITB) */
    .nav-actions-desktop {
        display: flex;
        gap: 0.75rem;
        align-items: center;
        flex-shrink: 0;
    }
    .btn-register-pill {
        background: #164E3F !important;
        color: #ffffff !important;
        font-family: 'Inter', sans-serif !important;
        font-size: 0.9rem !important;
        font-weight: 700 !important;
        line-height: 1.4 !important;
        padding: 0.55rem 1.4rem !important;
        border-radius: 9999px !important;
        border: none !important;
        box-shadow: 0 3px 10px rgba(22, 78, 63, 0.25) !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        text-decoration: none !important;
        white-space: nowrap !important;
        transition: all 0.2s ease !important;
        cursor: pointer !important;
    }
    .btn-register-pill:hover {
        background: #0e342a !important;
        box-shadow: 0 5px 14px rgba(14, 52, 42, 0.35) !important;
        transform: translateY(-1px);
    }
    .btn-logout-pill {
        background: #f1f5f9;
        color: #475569;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        border: 1px solid #cbd5e1;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
    }
    .btn-logout-pill:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    @keyframes dropFadeIn {
        from { opacity: 0; transform: translateY(-6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Mobile hamburger & drawer */
    .mobile-menu-toggle {
        display: none;
        background: none;
        border: none;
        cursor: pointer;
        color: #1e293b;
        padding: 6px;
    }

    @media (max-width: 1024px) {
        .top-header-left {
            display: none !important;
        }
        .nav-menu {
            display: none !important;
        }
        .nav-actions-desktop {
            display: none !important;
        }
        .mobile-menu-toggle {
            display: flex !important;
            align-items: center;
            justify-content: center;
        }
    }

    @media (max-width: 640px) {
        .top-header-bar {
            height: 34px;
            font-size: 0.75rem;
        }
        .logo-container img {
            height: 36px;
        }
        .logo-text {
            font-size: 1.1rem !important;
        }
        .logo-subtext {
            display: none !important;
        }
    }

    /* Mobile Menu Drawer Styling */
    .mobile-menu-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 35, 65, 0.5);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        z-index: 99999;
        display: none;
        justify-content: flex-end;
    }
    .mobile-menu-content {
        background: #ffffff;
        width: 85%;
        max-width: 320px;
        height: 100%;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        box-shadow: -5px 0 25px rgba(0,0,0,0.15);
        box-sizing: border-box;
    }
    .mobile-menu-close {
        align-self: flex-end;
        background: #f1f5f9;
        border: none;
        cursor: pointer;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin-bottom: 1rem;
    }
    .mobile-nav-links {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        margin-bottom: 2rem;
    }
    .mobile-nav-links a {
        font-family: 'Outfit', sans-serif !important;
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
        text-decoration: none;
        padding: 0.65rem 0.5rem;
        border-radius: 8px;
        text-transform: none;
    }
    .mobile-nav-links a.active, .mobile-nav-links a:hover {
        background: #f0fdf4;
        color: #164E3F;
    }

    /* Suppression of unwanted Google Translate banners & overlays */
    .goog-te-banner-frame,
    .goog-te-banner-frame.skiptranslate,
    iframe.goog-te-banner-frame,
    .VIpgJd-ZVi9od-ORHb-OEVmcb,
    .VIpgJd-ZVi9od-ORHb-OEVmcb-ti6hGc,
    .VIpgJd-ZVi9od-aZ2wEe-wOHMyf,
    .VIpgJd-ZVi9od-l4eHX-hSRGPd,
    iframe.VIpgJd-ZVi9od-ORHb-OEVmcb,
    body > .skiptranslate,
    body > iframe[src*="translate"],
    body > iframe[id*="goog"],
    #goog-gt-tt,
    .goog-tooltip,
    .goog-tooltip:hover,
    .goog-te-balloon-frame {
        display: none !important;
        visibility: hidden !important;
        height: 0 !important;
        width: 0 !important;
        opacity: 0 !important;
        pointer-events: none !important;
    }
    body {
        top: 0px !important;
        position: static !important;
    }
</style>

<!-- ═══════════════════════════════════════════════════════════════
     HEADER 2-WARNA (TOP BAR BIRU TUA + MAIN BAR PUTIH)
     ═══════════════════════════════════════════════════════════════ -->
<div class="tsth2-navbar-wrapper">
    <!-- 1. TOP BAR (WARNA ATAS) -->
    <div class="top-header-bar">
        <div class="top-header-container">
            <div class="top-header-right">
                <!-- Language Switcher dengan Bendera & Dropdown (Persis seperti gambar ITB) -->
                <div class="lang-top-dropdown notranslate" translate="no" id="langTopDropdown">
                    <button type="button" class="lang-top-btn" id="langTopBtn" aria-label="Pilih Bahasa / Select Language">
                        @if($currentLocale === 'en')
                            <!-- Bendera Inggris (UK) SVG -->
                            <svg class="flag-icon" width="18" height="13" viewBox="0 0 60 30" xmlns="http://www.w3.org/2000/svg" style="border-radius: 2px; box-shadow: 0 0 1px rgba(0,0,0,0.5); flex-shrink: 0;">
                                <clipPath id="uk-flag-top"><path d="M0,0 v30 h60 v-30 z"/></clipPath>
                                <g clip-path="url(#uk-flag-top)">
                                    <path d="M0,0 v30 h60 v-30 z" fill="#012169"/>
                                    <path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/>
                                    <path d="M0,0 L60,30 M60,0 L0,30" stroke="#C8102E" stroke-width="4"/>
                                    <path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/>
                                    <path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/>
                                </g>
                            </svg>
                        @else
                            <!-- Bendera Indonesia SVG -->
                            <svg class="flag-icon" width="18" height="13" viewBox="0 0 20 15" fill="none" xmlns="http://www.w3.org/2000/svg" style="border-radius: 2px; box-shadow: 0 0 1px rgba(0,0,0,0.5); flex-shrink: 0;">
                                <rect width="20" height="7.5" fill="#e11d48"/>
                                <rect y="7.5" width="20" height="7.5" fill="#ffffff"/>
                            </svg>
                        @endif
                        <svg class="lang-top-caret" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m6 9 6 6 6-6"/></svg>
                    </button>

                    <div class="lang-top-menu" id="langTopMenu">
                        <button type="button" onclick="setSiteLanguage('id')" class="lang-top-item {{ $currentLocale !== 'en' ? 'active' : '' }}">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <svg width="18" height="13" viewBox="0 0 20 15" fill="none" xmlns="http://www.w3.org/2000/svg" style="border-radius: 2px; box-shadow: 0 0 1px rgba(0,0,0,0.4);">
                                    <rect width="20" height="7.5" fill="#e11d48"/>
                                    <rect y="7.5" width="20" height="7.5" fill="#ffffff"/>
                                </svg>
                                <span>Bahasa Indonesia</span>
                            </div>
                            @if($currentLocale !== 'en')
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#164E3F" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                            @endif
                        </button>

                        <button type="button" onclick="setSiteLanguage('en')" class="lang-top-item {{ $currentLocale === 'en' ? 'active' : '' }}">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <svg width="18" height="13" viewBox="0 0 60 30" xmlns="http://www.w3.org/2000/svg" style="border-radius: 2px; box-shadow: 0 0 1px rgba(0,0,0,0.4);">
                                    <clipPath id="uk-flag-menu"><path d="M0,0 v30 h60 v-30 z"/></clipPath>
                                    <g clip-path="url(#uk-flag-menu)">
                                        <path d="M0,0 v30 h60 v-30 z" fill="#012169"/>
                                        <path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/>
                                        <path d="M0,0 L60,30 M60,0 L0,30" stroke="#C8102E" stroke-width="4"/>
                                        <path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/>
                                        <path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/>
                                    </g>
                                </svg>
                                <span>English</span>
                            </div>
                            @if($currentLocale === 'en')
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#164E3F" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                            @endif
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. MAIN BAR (WARNA BAWAH: PUTIH) -->
    <header class="main-header" id="header">
        <div class="header-container">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="logo-container">
                <img src="{{ asset('assets/logo.png') }}" alt="TSTH2 Logo">
                <div class="logo-title-wrap">
                    <span class="logo-text">TSTH2</span>
                    <span class="logo-subtext">Taman Sains Teknologi Herbal dan Hortikultura</span>
                </div>
            </a>
            
            <!-- Menu Navigasi: Sebaris & Bukan Huruf Kapital Semua -->
            <nav class="nav-menu">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">{{ __('site.nav_home') }}</a>
                <a href="{{ route('profil-public') }}" class="nav-link {{ request()->routeIs('profil-public') ? 'active' : '' }}">{{ __('site.nav_profile') }}</a>
                <a href="{{ route('penelitian') }}" class="nav-link {{ request()->routeIs('penelitian') ? 'active' : '' }}">{{ __('site.nav_research') }}</a>
                <a href="{{ route('berita') }}" class="nav-link {{ request()->routeIs('berita') ? 'active' : '' }}">{{ __('site.nav_news') }}</a>
                <a href="{{ route('galeri') }}" class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}">{{ __('site.nav_gallery') }}</a>
                
                <!-- Link Katalog (langsung ke koleksi greenhouse) -->
                <a href="{{ config('app.url_katalog', env('URL_KATALOG', 'http://localhost:8003')) }}/collection" class="nav-link">{{ __('site.nav_catalog') }}</a>
            </nav>

            <!-- Action Button di Kanan -->
            <div class="nav-actions-desktop">
                @auth
                    @php
                        $pubUser = auth()->user();
                        $pubPhoto = $pubUser->profile_photo_url;
                        $pubPortalTarget = $pubUser->isWebAdmin()
                            ? route('web.management.home')
                            : (in_array($pubUser->role, ['pic_gudang', 'pic_lab'])
                                ? route('sso.jump', ['portal' => 'warehouse', 'target' => '/dasbor'])
                                : ($pubUser->role === 'admin_katalog'
                                    ? route('sso.jump', ['portal' => 'katalog', 'target' => '/admin/plants'])
                                    : route('sso.jump', ['portal' => 'logbook', 'target' => match($pubUser->role) {
                                        'pimpinan' => '/pimpinan/dashboard',
                                        'kepala_departemen' => '/kepala-departemen/dashboard',
                                        'kepala_divisi' => '/kepala-divisi/dashboard',
                                        'admin' => '/admin/dashboard',
                                        default => '/dashboard',
                                    }])));
                    @endphp
                    <div id="pubUserMenuWrapper" style="position: relative;">
                        <button type="button" id="pubUserMenuBtn" aria-expanded="false" aria-controls="pubUserMenuDropdown"
                            style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.35rem 0.75rem 0.35rem 0.4rem; border-radius: 9999px; background: #f0fdf4; border: 1px solid #bbf7d0; cursor: pointer; font-weight: 700; font-size: 0.82rem; color: #054439;">
                            @if($pubPhoto)
                                <img src="{{ $pubPhoto }}" alt="{{ $pubUser->display_name }}"
                                    style="width: 1.85rem; height: 1.85rem; border-radius: 9999px; object-fit: cover; border: 1px solid #d1d5db;"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                                <span style="display: none; width: 1.85rem; height: 1.85rem; border-radius: 9999px; background: #054439; color: white; align-items: center; justify-content: center; font-size: 0.78rem; font-weight: 800;">{{ $pubUser->display_initial }}</span>
                            @else
                                <span style="display: inline-flex; width: 1.85rem; height: 1.85rem; border-radius: 9999px; background: #054439; color: white; align-items: center; justify-content: center; font-size: 0.78rem; font-weight: 800;">{{ $pubUser->display_initial }}</span>
                            @endif
                            <span>{{ $pubUser->display_name }}</span>
                            <svg id="pubUserMenuArrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="transition: transform 0.2s;"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>
                        <div id="pubUserMenuDropdown" style="display:none; position: absolute; right: 0; top: calc(100% + 0.5rem); width: 15.5rem; background: #ffffff; border-radius: 1rem; box-shadow: 0 18px 36px rgba(0,0,0,0.14); border: 1px solid #e5e7eb; padding: 0.45rem; z-index: 1200;">
                            <div style="padding: 0.55rem 0.75rem; border-bottom: 1px solid #f1f5f9;">
                                <div style="font-size: 0.82rem; font-weight: 800; color: #111827;">{{ $pubUser->display_name }}</div>
                                <div style="font-size: 0.7rem; font-weight: 600; color: #64748b; text-transform: uppercase;">{{ $pubUser->role_label }}</div>
                            </div>
                            <a href="{{ $pubPortalTarget }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.55rem 0.75rem; border-radius: 0.65rem; font-size: 0.8rem; font-weight: 700; color: #054439; text-decoration: none;" onmouseover="this.style.background='#f0fdf4'" onmouseout="this.style.background='transparent'">
                                <span>Portal Kerja Saya</span>
                            </a>
                            @if($pubUser->isWebAdmin())
                                <a href="{{ route('sso.jump', ['portal' => 'katalog', 'target' => '/admin/plants']) }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.55rem 0.75rem; border-radius: 0.65rem; font-size: 0.8rem; font-weight: 600; color: #374151; text-decoration: none;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                                    <span>Manajemen Katalog</span>
                                </a>
                                <a href="{{ route('sso.jump', ['portal' => 'logbook', 'target' => '/admin/users']) }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.55rem 0.75rem; border-radius: 0.65rem; font-size: 0.8rem; font-weight: 600; color: #374151; text-decoration: none;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                                    <span>Manajemen User</span>
                                </a>
                            @elseif($pubUser->role !== 'admin_katalog')
                                <a href="{{ route('sso.jump', ['portal' => 'warehouse', 'target' => in_array($pubUser->role, ['pic_gudang', 'pic_lab']) ? '/dasbor' : '/permintaan']) }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.55rem 0.75rem; border-radius: 0.65rem; font-size: 0.8rem; font-weight: 600; color: #374151; text-decoration: none;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                                    <span>Warehouse &amp; Lab</span>
                                </a>
                            @endif
                            <a href="{{ route('sso.jump', ['portal' => 'logbook', 'target' => '/profile/show']) }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.55rem 0.75rem; border-radius: 0.65rem; font-size: 0.8rem; font-weight: 600; color: #374151; text-decoration: none;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                                <span>Profil &amp; Foto Saya</span>
                            </a>
                            <div style="border-top: 1px solid #f1f5f9; margin-top: 0.35rem; padding-top: 0.35rem;">
                                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" style="width: 100%; text-align: left; padding: 0.55rem 0.75rem; border-radius: 0.65rem; font-size: 0.8rem; font-weight: 700; color: #dc2626; background: transparent; border: none; cursor: pointer;" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='transparent'">{{ __('site.nav_logout') }}</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <script>
                        (function() {
                            const wrap = document.getElementById('pubUserMenuWrapper');
                            const btn = document.getElementById('pubUserMenuBtn');
                            const menu = document.getElementById('pubUserMenuDropdown');
                            const arrow = document.getElementById('pubUserMenuArrow');
                            if (!wrap || !btn || !menu) return;
                            const setOpen = (isOpen) => {
                                menu.style.display = isOpen ? 'block' : 'none';
                                btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                                if (arrow) arrow.style.transform = isOpen ? 'rotate(180deg)' : 'rotate(0deg)';
                            };
                            btn.addEventListener('click', function(e) {
                                e.stopPropagation();
                                setOpen(menu.style.display !== 'block');
                            });
                            document.addEventListener('click', function(e) {
                                if (!wrap.contains(e.target)) setOpen(false);
                            });
                            document.addEventListener('keydown', function(e) {
                                if (e.key === 'Escape') setOpen(false);
                            });
                        })();
                    </script>
                @else
                    <a href="{{ route('login') }}" class="btn-register-pill">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                        <span>{{ __('site.nav_portal_login') }}</span>
                    </a>
                @endauth
            </div>

            <!-- Hamburger Button for Mobile -->
            <button class="mobile-menu-toggle" id="mobileMenuBtn" aria-label="Toggle Menu">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
        </div>
    </header>
</div>

<!-- Mobile Menu Overlay Drawer -->
<div class="mobile-menu-overlay" id="mobileMenu" style="display: none;">
    <div class="mobile-menu-content">
        <button class="mobile-menu-close" id="mobileMenuClose" aria-label="Close Menu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        
        <div style="margin-bottom: 1.5rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 1rem;">
            <div style="font-weight: 800; color: #164E3F; font-size: 1.25rem;">TSTH2 Hub</div>
            <div style="font-size: 0.75rem; color: #64748b;">Taman Sains Teknologi Herbal &amp; Hortikultura</div>
        </div>

        <!-- Mobile Language Switcher -->
        <div class="notranslate" translate="no" style="margin-bottom: 1.25rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9;">
            <div style="font-size: 0.75rem; font-weight: 700; color: #64748b; margin-bottom: 0.5rem;">Pilih Bahasa / Language:</div>
            <div style="display: flex; gap: 0.5rem;">
                <button type="button" onclick="setSiteLanguage('id')" style="flex: 1; padding: 0.5rem; border-radius: 8px; font-size: 0.85rem; font-weight: 700; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; {{ $currentLocale !== 'en' ? 'background: #164E3F; color: white;' : 'background: #f1f5f9; color: #475569;' }}">
                    <span>ID · Indonesia</span>
                </button>
                <button type="button" onclick="setSiteLanguage('en')" style="flex: 1; padding: 0.5rem; border-radius: 8px; font-size: 0.85rem; font-weight: 700; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; {{ $currentLocale === 'en' ? 'background: #164E3F; color: white;' : 'background: #f1f5f9; color: #475569;' }}">
                    <span>EN · English</span>
                </button>
            </div>
        </div>

        <nav class="mobile-nav-links">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">{{ __('site.nav_home') }}</a>
            <a href="{{ route('profil-public') }}" class="{{ request()->routeIs('profil-public') ? 'active' : '' }}">{{ __('site.nav_profile') }}</a>
            <a href="{{ route('penelitian') }}" class="{{ request()->routeIs('penelitian') ? 'active' : '' }}">{{ __('site.nav_research') }}</a>
            <a href="{{ route('berita') }}" class="{{ request()->routeIs('berita') ? 'active' : '' }}">{{ __('site.nav_news') }}</a>
            <a href="{{ route('galeri') }}" class="{{ request()->routeIs('galeri') ? 'active' : '' }}">{{ __('site.nav_gallery') }}</a>
            <a href="{{ config('app.url_katalog', env('URL_KATALOG', 'http://localhost:8003')) }}/collection">{{ __('site.nav_catalog') }}</a>
            <a href="#kontak" onclick="document.getElementById('mobileMenu').style.display='none';">Hubungi Kami</a>
        </nav>
        
        <div class="mobile-nav-actions" style="margin-top: auto; padding-top: 1rem; border-top: 1px solid #f1f5f9;">
            @auth
                <div style="display: flex; align-items: center; gap: 0.65rem; padding: 0.5rem 0.75rem; background: #f8fafc; border-radius: 0.75rem; margin-bottom: 0.75rem;">
                    @if(auth()->user()->profile_photo_url)
                        <img src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->display_name }}"
                            style="width: 2.25rem; height: 2.25rem; border-radius: 9999px; object-fit: cover;">
                    @else
                        <span style="display: inline-flex; width: 2.25rem; height: 2.25rem; border-radius: 9999px; background: #054439; color: white; align-items: center; justify-content: center; font-weight: 800;">{{ auth()->user()->display_initial }}</span>
                    @endif
                    <div>
                        <div style="font-size: 0.85rem; font-weight: 800; color: #111827;">{{ auth()->user()->display_name }}</div>
                        <div style="font-size: 0.7rem; color: #64748b; text-transform: uppercase;">{{ auth()->user()->role_label }}</div>
                    </div>
                </div>
                <a href="{{ route('sso.jump', ['portal' => 'logbook', 'target' => '/profile/show']) }}" class="btn-register-pill" style="width: 100%; justify-content: center; margin-bottom: 8px;">Profil &amp; Portal Hub</a>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0; width: 100%;">
                    @csrf
                    <button type="submit" class="btn-logout-pill" style="width: 100%;">{{ __('site.nav_logout') }}</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-register-pill" style="width: 100%; justify-content: center;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    <span>{{ __('site.nav_portal_login') }}</span>
                </a>
            @endauth
        </div>
    </div>
</div>

<!-- Google Translate Element Fallback Container -->
<div id="google_translate_element" style="display:none;" aria-hidden="true"></div>

<!-- ═══════════════════════════════════════════════════════════════
     SCRIPT: INTERAKSI DROPDOWN & TRANSLATE ENGINE
     ═══════════════════════════════════════════════════════════════ -->
<script>
    // Fungsi pembersihan tuntas semua variasi cookie Google Translate
    function clearAllGoogleTranslateCookies() {
        const hostname = window.location.hostname;
        const paths = ['/', ''];
        const domainList = ['', hostname, '.' + hostname];
        
        const parts = hostname.split('.');
        for (let i = 0; i < parts.length - 1; i++) {
            const d = parts.slice(i).join('.');
            domainList.push('.' + d);
            domainList.push(d);
        }

        const cookieNames = ['googtrans'];
        paths.forEach(function(p) {
            domainList.forEach(function(d) {
                const domainStr = d ? '; domain=' + d : '';
                const pathStr = '; path=' + (p || '/');
                cookieNames.forEach(function(name) {
                    document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 UTC; max-age=0' + pathStr + domainStr + ';';
                    document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 UTC; max-age=0' + pathStr + domainStr + '; SameSite=Lax;';
                    document.cookie = name + '=; expires=Thu, 01 Jan 1970 00:00:00 UTC; max-age=0' + pathStr + domainStr + '; SameSite=None; Secure;';
                });
            });
        });
    }

    @if($currentLocale !== 'en')
        // Saat dalam Bahasa Indonesia, pastikan cookie googtrans terhapus tuntas
        clearAllGoogleTranslateCookies();
    @endif

    // 1. Language switcher function (Reliable across hosting, HTTPS & subdomains)
    function setSiteLanguage(lang) {
        const expires = new Date(Date.now() + 365 * 864e5).toUTCString();
        const isHttps = window.location.protocol === 'https:' ? '; Secure' : '';
        const host = window.location.hostname;
        
        // Simpan cookie site_pref_lang untuk Laravel
        document.cookie = "site_pref_lang=" + lang + "; expires=" + expires + "; path=/; SameSite=Lax" + isHttps;
        localStorage.setItem('site_pref_lang', lang);
        
        // Atur cookie googtrans hanya bila memilih English
        if (lang === 'en') {
            document.cookie = "googtrans=/id/en; expires=" + expires + "; path=/; SameSite=Lax" + isHttps;
            if (host.includes('.')) {
                const parts = host.split('.');
                if (parts.length > 2) {
                    const rootDomain = parts.slice(-2).join('.');
                    document.cookie = "googtrans=/id/en; expires=" + expires + "; path=/; domain=." + rootDomain + "; SameSite=Lax" + isHttps;
                }
            }
        } else {
            clearAllGoogleTranslateCookies();
        }
        
        // Redirect ke route Laravel /lang/{locale}
        window.location.href = "{{ url('/lang') }}/" + lang;
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Toggle Dropdown Bahasa di Top Bar
        const langTopDropdown = document.getElementById('langTopDropdown');
        const langTopBtn = document.getElementById('langTopBtn');
        
        if (langTopBtn && langTopDropdown) {
            langTopBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                langTopDropdown.classList.toggle('is-open');
            });
        }

        // Click outside closes language dropdown
        document.addEventListener('click', function(e) {
            if (langTopDropdown && !langTopDropdown.contains(e.target)) {
                langTopDropdown.classList.remove('is-open');
            }
        });

        // Mobile Drawer
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenuClose = document.getElementById('mobileMenuClose');
        const mobileMenu = document.getElementById('mobileMenu');
        
        if (mobileMenuBtn && mobileMenu && mobileMenuClose) {
            mobileMenuBtn.addEventListener('click', function() {
                mobileMenu.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
            mobileMenuClose.addEventListener('click', function() {
                mobileMenu.style.display = 'none';
                document.body.style.overflow = '';
            });
            mobileMenu.addEventListener('click', function(e) {
                if (e.target === mobileMenu) {
                    mobileMenu.style.display = 'none';
                    document.body.style.overflow = '';
                }
            });
        }
    });

    // 2. AUTOMATIC CLIENT-SIDE TRANSLATION ENGINE (TAMBAHAN TRANSLATE OTOMATIS)
    // Berfungsi menerjemahkan teks dinamis secara instan dan mandiri tanpa bergantung pada Google di hosting
    (function() {
        const currentLang = '{{ $currentLocale }}';
        if (currentLang !== 'en') return;

        // Kamus terjemahan otomatis bahasa Indonesia -> Inggris
        const idToEnMap = {
            'Beranda': 'Home',
            'Profil': 'Profile',
            'Penelitian': 'Research',
            'Berita': 'News',
            'Galeri': 'Gallery',
            'Katalog': 'Catalog',
            'Hubungi Kami': 'Contact Us',
            'Portal Login': 'Portal Login',
            'Dasbor Admin': 'Admin Dashboard',
            'Koleksi Greenhouse': 'Greenhouse Collection',
            'Koleksi Outdoor': 'Outdoor Flora Collection',
            'Baca Selengkapnya': 'Read More',
            'Lihat Semua': 'View All',
            'Detail': 'Details',
            'Kembali': 'Back',
            'Cari': 'Search',
            'Temukan': 'Discover',
            'Dipublikasikan pada': 'Published on',
            'Peneliti Utama': 'Lead Researcher',
            'Lokasi': 'Location',
            'Fasilitas Laboratorium': 'Laboratory Facilities',
            'Tentang TSTH2': 'About TSTH2',
            'Berita Terkini': 'Latest News',
            'Galeri Dokumentasi': 'Documentation Gallery',
            'Riset & Aktivitas': 'Research & Activities',
            'Pencarian': 'Search',
            'Tidak ada data': 'No data available',
            'Semua': 'All',
            'Kategori': 'Category',
            'Penulis': 'Author',
            'Bagikan': 'Share',
            'Tutup': 'Close'
        };

        function autoTranslateNodes(node) {
            if (node.nodeType === Node.TEXT_NODE) {
                let text = node.textContent.trim();
                if (text && idToEnMap[text]) {
                    node.textContent = node.textContent.replace(text, idToEnMap[text]);
                }
            } else if (node.nodeType === Node.ELEMENT_NODE && !node.classList.contains('notranslate')) {
                for (let child of node.childNodes) {
                    autoTranslateNodes(child);
                }
            }
        }

        window.addEventListener('DOMContentLoaded', function() {
            autoTranslateNodes(document.body);
        });
    })();

    // 3. Google Translate Progressive Fallback (Hanya diaktifkan jika memilih bahasa English)
    @if($currentLocale === 'en')
    function googleTranslateElementInit() {
        try {
            new google.translate.TranslateElement({
                pageLanguage: 'id',
                includedLanguages: 'en,id',
                autoDisplay: false
            }, 'google_translate_element');
        } catch(e) {}
    }

    // Pembersihan toolbar Google Translate jika muncul di hosting
    (function() {
        function cleanGoogleTranslateUI() {
            if (document.body && document.body.style.top && document.body.style.top !== '0px') {
                document.body.style.top = '0px';
            }
            if (document.documentElement && document.documentElement.style.top && document.documentElement.style.top !== '0px') {
                document.documentElement.style.top = '0px';
            }
            const junk = document.querySelectorAll('.goog-te-banner-frame, .VIpgJd-ZVi9od-ORHb-OEVmcb, body > .skiptranslate');
            junk.forEach(function(el) {
                el.style.display = 'none';
                el.style.visibility = 'hidden';
            });
        }
        setInterval(cleanGoogleTranslateUI, 200);
    })();
    @endif
</script>
@if($currentLocale === 'en')
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async defer></script>
@endif
