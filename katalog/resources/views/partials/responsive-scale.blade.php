@once
<style id="tsth2-unified-scale">
    /* ── Skala Viewport Adaptif Seragam (Menyamai Proporsi Rapi Logbook di Semua Laptop) ── */
    html {
        font-size: 15.5px;
        -webkit-text-size-adjust: 100%;
    }
    @media (max-width: 1023px) {
        html {
            font-size: 14px;
        }
    }
    @media (min-width: 1024px) {
        /* Menjaga lebar virtual konstan (~119rem-124rem) di laptop 1280px, 1366px, 1440px, 1536px (125% DPI), hingga 1920px+ */
        html {
            font-size: clamp(11.5px, 0.82vw, 15.5px);
        }
    }

    :root {
        --tsth-sidebar-w: clamp(14.5rem, 14.2vw, 16.5rem);
        --tsth-container-max: min(78rem, 96%);
    }

    html, body {
        max-width: 100%;
        overflow-x: clip !important;
    }

    @media (min-width: 1024px) {
        aside#sidebar {
            width: var(--tsth-sidebar-w) !important;
        }
        .tsth-main-wrapper,
        .main-wrapper,
        #mainWrapper {
            margin-left: var(--tsth-sidebar-w) !important;
        }
    }

    /* Seragamkan proporsi sidebar, logo header, link menu, dan topbar di 4 portal persis Logbook */
    aside#sidebar > div:first-child {
        height: 5rem !important;
        padding-left: 1.25rem !important;
        padding-right: 1.25rem !important;
    }
    aside#sidebar nav {
        padding: 1.25rem 0.9rem !important;
    }
    aside#sidebar nav a {
        font-size: 0.875rem !important;
        line-height: 1.25rem !important;
        padding: 0.68rem 0.95rem !important;
    }
    aside#sidebar nav > p {
        font-size: 0.6875rem !important;
    }
    aside#sidebar .material-symbols-rounded {
        font-size: 1.25rem !important;
    }

    .tsth-main-wrapper > header,
    .main-wrapper > header,
    #mainWrapper > header {
        height: 4.5rem !important;
    }

    main > .max-w-7xl,
    main > .tsth-container {
        max-width: var(--tsth-container-max) !important;
        width: 100%;
        margin-left: auto;
        margin-right: auto;
    }

    /* Portal Publik: seragamkan tinggi navbar & kontainer proporsional terhadap rem */
    .tsth2-navbar-wrapper .top-header-bar {
        height: 2.35rem !important;
    }
    .tsth2-navbar-wrapper .logo-container img,
    .tsth2-navbar-wrapper .logo-container:hover img {
        height: 2.65rem !important;
    }
    .top-header-container,
    .header-container,
    .container {
        max-width: min(80rem, 94vw) !important;
    }

    @media (min-width: 1025px) and (max-width: 1279px) {
        .tsth2-navbar-wrapper .nav-menu {
            gap: 0.85rem !important;
        }
    }
    @media (min-width: 1025px) and (max-width: 1180px) {
        .tsth2-navbar-wrapper .logo-subtext {
            max-width: 15.5rem;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    }

    .overflow-x-auto {
        -webkit-overflow-scrolling: touch;
        max-width: 100%;
    }
</style>
@endonce