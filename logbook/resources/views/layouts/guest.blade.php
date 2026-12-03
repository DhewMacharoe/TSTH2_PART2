<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <title>
        Sistem Logbook Karyawan
    </title>


    {{-- FONT --}}
    <link
        rel="preconnect"
        href="https://fonts.bunny.net"
    >

    <link
        href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|outfit:600,700&display=swap"
        rel="stylesheet"
    />


    {{-- VITE --}}
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <style>
        .tsth-guest-bg {
            background:
                radial-gradient(circle at top left, rgba(5, 68, 57, 0.11), transparent 42%),
                radial-gradient(circle at bottom right, rgba(192, 158, 92, 0.14), transparent 44%),
                #eef3f2;
        }
        .tsth-auth-card {
            border-radius: 1.25rem;
            border: 1px solid rgba(5, 68, 57, 0.10);
            box-shadow: 0 20px 45px -16px rgba(5, 68, 57, 0.16), 0 4px 12px -2px rgba(15, 23, 42, 0.05);
        }
        .tsth-brand-badge {
            background: linear-gradient(135deg, #054439 0%, #0a6354 100%);
            box-shadow: 0 12px 24px -8px rgba(5, 68, 57, 0.42);
        }
        .tsth-brand-title {
            font-family: 'Outfit', 'Figtree', sans-serif;
        }
        .tsth-login-input {
            background-color: #ebf5f1 !important;
            border: 1.5px solid #7db5a5 !important;
            color: #111827 !important;
            border-radius: 0.75rem !important;
            padding: 0.72rem 1rem !important;
            font-size: 0.9375rem !important;
            line-height: 1.4 !important;
            box-shadow: 0 1px 2px rgba(5, 68, 57, 0.06) !important;
            transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease !important;
        }
        .tsth-login-input.tsth-has-left-icon {
            padding-left: 2.75rem !important;
        }
        .tsth-login-input.tsth-has-right-icon {
            padding-right: 2.85rem !important;
        }
        .tsth-login-input::placeholder {
            color: #5b746d !important;
            opacity: 1 !important;
        }
        .tsth-login-input:hover {
            border-color: #085d4e !important;
            background-color: #e3f1eb !important;
            box-shadow: 0 0 0 3px rgba(5, 68, 57, 0.10) !important;
        }
        .tsth-login-input:focus {
            background-color: #f6fbf9 !important;
            border-color: #054439 !important;
            --tw-ring-color: rgba(5, 68, 57, 0.16) !important;
            box-shadow: 0 0 0 4px rgba(5, 68, 57, 0.16) !important;
            outline: none !important;
        }
        input.tsth-login-input:-webkit-autofill,
        input.tsth-login-input:-webkit-autofill:hover {
            -webkit-box-shadow: 0 0 0 1000px #ebf5f1 inset !important;
            -webkit-text-fill-color: #111827 !important;
            caret-color: #111827 !important;
        }
        input.tsth-login-input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #f6fbf9 inset, 0 0 0 4px rgba(5, 68, 57, 0.16) !important;
            -webkit-text-fill-color: #111827 !important;
            caret-color: #111827 !important;
        }
        .tsth-input-icon {
            color: #4f736a;
            transition: color 0.2s ease;
        }
        .tsth-field-group:hover .tsth-input-icon,
        .tsth-field-group:focus-within .tsth-input-icon {
            color: #054439;
        }
        .tsth-link {
            color: #054439;
            transition: color 0.2s ease;
        }
        .tsth-link:hover {
            color: #0a6354;
            text-decoration: underline;
        }
        .tsth-eye-btn {
            color: #526b66;
            transition: color 0.2s ease;
        }
        .tsth-eye-btn:hover {
            color: #054439;
        }
        .tsth-btn-primary {
            background: linear-gradient(135deg, #054439 0%, #085d4e 100%);
            color: #ffffff;
            border-radius: 0.75rem;
            box-shadow: 0 8px 18px -6px rgba(5, 68, 57, 0.45);
            transition: background 0.2s ease, transform 0.18s ease, box-shadow 0.2s ease;
        }
        .tsth-btn-primary:hover {
            background: linear-gradient(135deg, #04382f 0%, #064b3f 100%);
            transform: translateY(-1px);
            box-shadow: 0 12px 24px -6px rgba(5, 68, 57, 0.5);
        }
        .tsth-btn-primary:active {
            transform: translateY(0);
        }
        .tsth-btn-primary:focus-visible {
            outline: none;
            box-shadow: 0 0 0 4px rgba(5, 68, 57, 0.24);
        }
    </style>

</head>


<body class="font-sans text-gray-900 antialiased">

    <div
        class="tsth-guest-bg min-h-screen flex items-center justify-center px-4 py-8 sm:px-6 sm:py-12"
    >


        {{-- CARD UTAMA --}}
        <div
            class="tsth-auth-card w-full max-w-md bg-white px-6 py-7 sm:px-8 sm:py-8"
        >


            {{-- IDENTITAS SISTEM --}}
            <div class="text-center mb-6">

                <a
                    href="/"
                    class="inline-flex flex-col items-center group"
                >

                    {{-- ICON / LOGO --}}
                    <div
                        class="tsth-brand-badge w-16 h-16 rounded-2xl overflow-hidden flex items-center justify-center transition-transform duration-200 group-hover:scale-105"
                        style="padding: 0;"
                    >

                        <img
                            src="{{ asset('assets/logo.png') }}"
                            alt="Logo TSTH2 Hub"
                            class="w-full h-full object-cover"
                            style="width: 100%; height: 100%; object-fit: cover; object-position: center 53%; transform: scale(1.20);"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';"
                        >
                        <span class="text-3xl hidden" aria-hidden="true">📋</span>

                    </div>


                    {{-- JUDUL --}}
                    <h1
                        class="tsth-brand-title mt-4 text-xl sm:text-2xl font-bold tracking-tight text-gray-900"
                    >

                        Sistem Logbook Karyawan

                    </h1>


                    {{-- SUBTITLE --}}
                    <p
                        class="mt-1.5 text-xs sm:text-sm text-gray-500"
                    >

                        Monitoring Aktivitas Karyawan Terintegrasi

                    </p>

                </a>

            </div>


            {{-- GARIS PEMISAH --}}
            <div class="border-t border-gray-100 mb-6"></div>


            {{-- FORM LOGIN / REGISTER --}}
            <div>

                {{ $slot }}

            </div>


            {{-- GARIS PEMISAH --}}
            <div class="border-t border-gray-100 mt-6 mb-4"></div>


            {{-- FOOTER --}}
            <div class="text-center">

                <p class="text-xs sm:text-sm text-gray-400">

                    © 2026 Sistem Logbook Karyawan &bull; TSTH2 Hub

                </p>

            </div>


        </div>

    </div>

</body>

</html>