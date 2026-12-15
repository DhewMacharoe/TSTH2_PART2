@once
<style id="tsth2-unified-scale">
    /* ── Skala Viewport Adaptif Seragam (Lintas Jenis & Resolusi Layar Laptop) ── */
    html {
        font-size: 16px;
        -webkit-text-size-adjust: 100%;
    }
    @media (max-width: 1023px) {
        html { font-size: 14.5px; }
    }
    @media (min-width: 1024px) and (max-width: 1279px) {
        html { font-size: 13px; }
    }
    @media (min-width: 1280px) and (max-width: 1399px) {
        html { font-size: 13.75px; }
    }
    @media (min-width: 1400px) and (max-width: 1599px) {
        html { font-size: 14.5px; }
    }
    @media (min-width: 1600px) and (max-width: 1919px) {
        html { font-size: 15.25px; }
    }
    @media (min-width: 1920px) {
        html { font-size: clamp(15.5px, 0.82vw, 17.5px); }
    }

    :root {
        --tsth-sidebar-w: clamp(14.75rem, 16vw, 17rem);
        --tsth-container-max: min(86rem, 100%);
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

    main > .max-w-7xl,
    main > .tsth-container {
        max-width: var(--tsth-container-max) !important;
        width: 100%;
        margin-left: auto;
        margin-right: auto;
    }

    .top-header-container,
    .header-container,
    .container {
        max-width: min(82rem, 94vw) !important;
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
