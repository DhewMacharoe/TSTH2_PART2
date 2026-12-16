<?php if (! $__env->hasRenderedOnce('2bcba3ce-8761-4e01-8166-d5407fc9e86e')): $__env->markAsRenderedOnce('2bcba3ce-8761-4e01-8166-d5407fc9e86e'); ?>
<style id="tsth2-unified-scale">
    /* ── 1. Skala Viewport Adaptif Proporsional (Dashboard/Admin vs Portal Publik) ── */
    html {
        font-size: 15px;
        -webkit-text-size-adjust: 100%;
    }
    @media (max-width: 1023px) {
        html:has(.tsth-main-wrapper, .main-wrapper, #mainWrapper, aside#sidebar) {
            font-size: 13.5px;
        }
        html:not(:has(.tsth-main-wrapper, .main-wrapper, #mainWrapper, aside#sidebar)) {
            font-size: 15px;
        }
    }
    @media (min-width: 1024px) {
        /* Dashboard & Admin: skala linear 0.805vw agar seragam persis Logbook di semua laptop */
        html:has(.tsth-main-wrapper, .main-wrapper, #mainWrapper, aside#sidebar) {
            font-size: clamp(10.75px, 0.805vw, 17px);
        }
        /* Portal Publik (Pengunjung & Katalog): jaga skala nyaman & proporsional di semua ukuran layar */
        html:not(:has(.tsth-main-wrapper, .main-wrapper, #mainWrapper, aside#sidebar)) {
            font-size: clamp(15px, 1vw, 17.5px);
        }
    }

    :root {
        --tsth-sidebar-w: 15.25rem;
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

    /* ── 2. Konsistensi Font Family Tunggal (Inter & Outfit) di 4 Portal ── */
    aside#sidebar,
    .tsth-main-wrapper,
    .main-wrapper,
    #mainWrapper,
    :where(aside#sidebar, .tsth-main-wrapper, .main-wrapper, #mainWrapper) .font-sans {
        font-family: 'Inter', sans-serif !important;
    }
    aside#sidebar h1, aside#sidebar h2, aside#sidebar h3,
    .tsth-main-wrapper h1, .tsth-main-wrapper h2, .tsth-main-wrapper h3, .tsth-main-wrapper h4,
    .main-wrapper h1, .main-wrapper h2, .main-wrapper h3, .main-wrapper h4,
    #mainWrapper h1, #mainWrapper h2, #mainWrapper h3, #mainWrapper h4,
    :where(aside#sidebar, .tsth-main-wrapper, .main-wrapper, #mainWrapper) .font-heading {
        font-family: 'Outfit', sans-serif !important;
    }

    /* ── 3. Sidebar Persis Logbook di 4 Portal ── */
    aside#sidebar > div:first-child {
        height: 4.75rem !important;
        padding-left: 1.25rem !important;
        padding-right: 1.25rem !important;
    }
    aside#sidebar h1 {
        font-size: 1.125rem !important;
        line-height: 1.25 !important;
        font-weight: 800 !important;
    }
    aside#sidebar > div:first-child p {
        font-size: 0.65rem !important;
        line-height: 1.2 !important;
        letter-spacing: 0.05em !important;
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
        line-height: 1.2 !important;
        letter-spacing: 0.06em !important;
    }
    aside#sidebar .material-symbols-rounded {
        font-size: 1.25rem !important;
    }

    /* ── 4. Topbar & Footer Seragam Persis Logbook ── */
    .tsth-main-wrapper > header,
    .main-wrapper > header,
    #mainWrapper > header {
        height: 4.5rem !important;
    }
    .tsth-main-wrapper > header h2,
    .main-wrapper > header h2,
    #mainWrapper > header h2 {
        font-size: 1.125rem !important;
        line-height: 1.3 !important;
        font-weight: 700 !important;
    }
    .tsth-main-wrapper > header p,
    .main-wrapper > header p,
    #mainWrapper > header p {
        font-size: 0.75rem !important;
        line-height: 1.2 !important;
    }
    .tsth-main-wrapper > header .text-sm,
    .main-wrapper > header .text-sm,
    #mainWrapper > header div[style*="font-weight: 700"] {
        font-size: 0.875rem !important;
    }
    .tsth-main-wrapper > footer,
    .main-wrapper > footer,
    #mainWrapper > footer {
        font-size: 0.8125rem !important;
    }

    /* ── 5. Skala Tipografi Konten Halaman Seragam Persis Logbook ── */
    :where(.tsth-main-wrapper, .main-wrapper, #mainWrapper) main {
        font-size: 0.875rem;
    }
    :where(.tsth-main-wrapper, .main-wrapper, #mainWrapper) main p {
        font-size: 0.875rem;
        line-height: 1.5;
    }
    :where(.tsth-main-wrapper, .main-wrapper, #mainWrapper) main table,
    :where(.tsth-main-wrapper, .main-wrapper, #mainWrapper) main td {
        font-size: 0.875rem;
        line-height: 1.45;
    }
    :where(.tsth-main-wrapper, .main-wrapper, #mainWrapper) main th {
        font-size: 0.75rem;
        font-weight: 700;
        line-height: 1.35;
    }
    :where(.tsth-main-wrapper, .main-wrapper, #mainWrapper) main :is(button, input, select, textarea) {
        font-family: inherit;
        font-size: 0.875rem;
    }

    .tsth-main-wrapper main h1,
    .main-wrapper main h1,
    #mainWrapper main h1,
    .main-wrapper > div.border-b h2,
    .tsth-main-wrapper > div.border-b h2 {
        font-size: 1.25rem !important;
        line-height: 1.3 !important;
        font-weight: 600 !important;
    }
    .tsth-main-wrapper main h1 + p,
    .main-wrapper main h1 + p,
    #mainWrapper main h1 + p {
        font-size: 0.875rem !important;
        line-height: 1.45 !important;
    }
    .tsth-main-wrapper main h2:not(.text-xs):not(.text-sm):not(.text-base),
    .main-wrapper main h2:not(.text-xs):not(.text-sm):not(.text-base),
    #mainWrapper main h2:not(.text-xs):not(.text-sm):not(.text-base) {
        font-size: 1.0625rem !important;
        line-height: 1.35 !important;
    }
    .tsth-main-wrapper main h3:not(.text-3xl):not(.text-2xl):not(.text-xs):not(.text-sm),
    .main-wrapper main h3:not(.text-3xl):not(.text-2xl):not(.text-xs):not(.text-sm),
    #mainWrapper main h3:not(.text-3xl):not(.text-2xl):not(.text-xs):not(.text-sm) {
        font-size: 1rem !important;
        line-height: 1.35 !important;
    }
    .tsth-main-wrapper main .text-3xl:not(h1),
    .main-wrapper main .text-3xl:not(h1),
    #mainWrapper main .text-3xl:not(h1) {
        font-size: 1.5rem !important;
        line-height: 1.2 !important;
    }

    /* Normalisasi badge/label px ke rem agar ikut skala viewport */
    :where(aside#sidebar, .tsth-main-wrapper, .main-wrapper, #mainWrapper) [class*="text-[10px]"] {
        font-size: 0.65rem !important;
        line-height: 1.35 !important;
    }
    :where(aside#sidebar, .tsth-main-wrapper, .main-wrapper, #mainWrapper) [class*="text-[11px]"] {
        font-size: 0.7rem !important;
        line-height: 1.35 !important;
    }

    /* Pastikan ikon Material Symbols mengikuti kelas ukuran utilitasnya & tidak tumpang tindih */
    .material-symbols-rounded.text-xs { font-size: 0.875rem !important; line-height: 1 !important; }
    .material-symbols-rounded.text-sm { font-size: 1rem !important; line-height: 1 !important; }
    .material-symbols-rounded.text-base { font-size: 1.125rem !important; line-height: 1 !important; }
    .material-symbols-rounded.text-lg { font-size: 1.25rem !important; line-height: 1 !important; }
    .material-symbols-rounded.text-xl { font-size: 1.375rem !important; line-height: 1 !important; }
    .material-symbols-rounded.text-2xl { font-size: 1.5rem !important; line-height: 1 !important; }
    .material-symbols-rounded.text-3xl { font-size: 1.875rem !important; line-height: 1 !important; }
    .material-symbols-rounded[class*="text-[11px]"],
    .material-symbols-rounded[class*="text-[10px]"] { font-size: 0.78rem !important; line-height: 1 !important; }

    main > .max-w-7xl,
    main > .tsth-container {
        max-width: var(--tsth-container-max) !important;
        width: 100%;
        margin-left: auto;
        margin-right: auto;
    }

    /* ── 6. Portal Publik: Navbar & Kontainer Proporsional (Tidak Kekecilan) ── */
    @media (min-width: 641px) {
        .tsth2-navbar-wrapper .top-header-bar {
            height: 2.65rem !important;
            font-size: 0.85rem !important;
        }
        .tsth2-navbar-wrapper .main-header,
        .tsth2-navbar-wrapper .main-header.scrolled {
            padding: 0.85rem 0 !important;
        }
        .tsth2-navbar-wrapper .logo-container img,
        .tsth2-navbar-wrapper .logo-container:hover img {
            height: 3.1rem !important;
        }
        .tsth2-navbar-wrapper .logo-text {
            font-size: 1.38rem !important;
        }
        .tsth2-navbar-wrapper .logo-subtext {
            font-size: 0.78rem !important;
        }
        .tsth2-navbar-wrapper .nav-menu {
            gap: 1.55rem !important;
        }
        .tsth2-navbar-wrapper .nav-link,
        .tsth2-navbar-wrapper .nav-dropdown-btn-clean {
            font-size: 0.98rem !important;
            padding: 0.5rem 0.3rem !important;
        }
        .tsth2-navbar-wrapper .btn-register-pill {
            font-size: 0.94rem !important;
            padding: 0.62rem 1.45rem !important;
        }
    }
    .top-header-container,
    .header-container,
    .container {
        max-width: min(88rem, 94vw) !important;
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
<?php endif; ?><?php /**PATH D:\Semester 7\Magang\TSTH2_PART2\logbook\resources\views/partials/responsive-scale.blade.php ENDPATH**/ ?>