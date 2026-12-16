<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="csrf-token"
        content="<?php echo e(csrf_token()); ?>"
    >

    <title>
        Sistem Logbook Karyawan
    </title>
    <link rel="icon" type="image/png" sizes="512x512" href="<?php echo e(asset('assets/favicon.png')); ?>?v=2">
    <link rel="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>?v=2">
    <link rel="apple-touch-icon" href="<?php echo e(asset('assets/favicon.png')); ?>?v=2">


    
    <link
        rel="preconnect"
        href="https://fonts.bunny.net"
    >

    <link
        href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|outfit:600,700&display=swap"
        rel="stylesheet"
    />


    
    <?php echo app('Illuminate\Foundation\Vite')([
        'resources/css/app.css',
        'resources/js/app.js'
    ]); ?>
    <?php echo $__env->make('partials.responsive-scale', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        .tsth-guest-bg {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            background:
                radial-gradient(circle at top left, rgba(5, 68, 57, 0.11), transparent 42%),
                radial-gradient(circle at bottom right, rgba(192, 158, 92, 0.14), transparent 44%),
                #eef3f2;
        }
        .tsth-auth-card {
            width: 100%;
            max-width: 424px;
            background-color: #ffffff;
            padding: 1.75rem 1.5rem;
            border-radius: 1.25rem;
            border: 1px solid rgba(5, 68, 57, 0.10);
            box-shadow: 0 20px 45px -16px rgba(5, 68, 57, 0.16), 0 4px 12px -2px rgba(15, 23, 42, 0.05);
        }
        @media (min-width: 640px) {
            .tsth-guest-bg {
                padding: 2.5rem 1.5rem;
            }
            .tsth-auth-card {
                padding: 2rem 2.125rem;
            }
        }
        .tsth-brand-badge {
            width: 60px;
            height: 60px;
            border-radius: 1rem;
            overflow: hidden;
            margin: 0 auto;
            background: linear-gradient(135deg, #054439 0%, #0a6354 100%);
            box-shadow: 0 10px 22px -8px rgba(5, 68, 57, 0.42);
        }
        .tsth-brand-badge img {
            width: 100%;
            height: 100%;
            display: block;
        }
        .tsth-brand-badge .hidden {
            display: none !important;
        }
        .tsth-brand-title {
            font-family: 'Outfit', 'Figtree', sans-serif;
            margin-top: 0.875rem;
            margin-bottom: 0;
            font-size: 1.375rem;
            line-height: 1.25;
            font-weight: 700;
            color: #111827;
        }
        .tsth-brand-subtitle {
            margin-top: 0.35rem;
            margin-bottom: 0;
            font-size: 0.875rem;
            color: #6b7280;
        }
        .tsth-divider {
            border-top: 1px solid #f1f5f9;
        }
        .tsth-login-form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .tsth-row-between {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }
        .tsth-remember-label {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            user-select: none;
        }
        .tsth-input-wrap {
            position: relative;
            margin-top: 0.45rem;
            width: 100%;
        }
        .tsth-login-input {
            width: 100% !important;
            box-sizing: border-box !important;
            background-color: #ebf5f1 !important;
            border: 1.5px solid #7db5a5 !important;
            color: #111827 !important;
            border-radius: 0.75rem !important;
            padding: 0.68rem 1rem !important;
            font-size: 0.9rem !important;
            line-height: 1.4 !important;
            box-shadow: 0 1px 2px rgba(5, 68, 57, 0.06) !important;
            transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease !important;
        }
        .tsth-login-input.tsth-has-left-icon {
            padding-left: 2.65rem !important;
        }
        .tsth-login-input.tsth-has-right-icon {
            padding-right: 2.75rem !important;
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
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            display: flex;
            align-items: center;
            padding-left: 0.85rem;
            pointer-events: none;
            color: #4f736a;
            transition: color 0.2s ease;
        }
        .tsth-input-icon svg,
        .tsth-eye-btn svg {
            width: 1.25rem;
            height: 1.25rem;
            flex-shrink: 0;
        }
        .tsth-eye-btn svg.hidden {
            display: none !important;
        }
        .tsth-field-group:hover .tsth-input-icon,
        .tsth-field-group:focus-within .tsth-input-icon {
            color: #054439;
        }
        .tsth-link {
            color: #054439;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .tsth-link:hover {
            color: #0a6354;
            text-decoration: underline;
        }
        .tsth-eye-btn {
            position: absolute;
            top: 0;
            bottom: 0;
            right: 0;
            display: flex;
            align-items: center;
            padding-right: 0.85rem;
            background: transparent;
            border: none;
            cursor: pointer;
            color: #526b66;
            transition: color 0.2s ease;
        }
        .tsth-eye-btn:hover {
            color: #054439;
        }
        .tsth-btn-primary {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            border: none;
            background: linear-gradient(135deg, #054439 0%, #085d4e 100%);
            color: #ffffff;
            font-size: 0.9375rem;
            font-weight: 600;
            border-radius: 0.75rem;
            cursor: pointer;
            box-shadow: 0 8px 18px -6px rgba(5, 68, 57, 0.45);
            transition: background 0.2s ease, transform 0.18s ease, box-shadow 0.2s ease;
        }
        .tsth-btn-primary svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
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
        class="tsth-guest-bg"
    >


        
        <div
            class="tsth-auth-card"
        >


            
            <div class="text-center mb-5">

                <a
                    href="/"
                    class="inline-flex flex-col items-center group"
                >

                    
                    <div
                        class="tsth-brand-badge flex items-center justify-center transition-transform duration-200 group-hover:scale-105"
                        style="padding: 0;"
                    >

                        <img
                            src="<?php echo e(asset('assets/logo.png')); ?>"
                            alt="Logo TSTH2 Hub"
                            class="w-full h-full object-cover"
                            style="width: 100%; height: 100%; object-fit: cover; object-position: center 53%; transform: scale(1.20);"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';"
                        >
                        <span class="text-3xl hidden" aria-hidden="true">📋</span>

                    </div>


                    
                    <h1
                        class="tsth-brand-title text-xl sm:text-[22px] font-bold tracking-tight text-gray-900"
                    >

                        Sistem Logbook Karyawan

                    </h1>


                    
                    <p
                        class="tsth-brand-subtitle text-xs sm:text-sm text-gray-500"
                    >

                        Monitoring Aktivitas Karyawan Terintegrasi

                    </p>

                </a>

            </div>


            
            <div class="tsth-divider mb-5"></div>


            
            <div>

                <?php echo e($slot); ?>


            </div>


            
            <div class="tsth-divider mt-5 mb-3.5"></div>


            
            <div class="text-center">

                <p class="text-xs text-gray-400">

                    © 2026 Sistem Logbook Karyawan &bull; TSTH2 Hub

                </p>

            </div>


        </div>

    </div>

</body>

</html><?php /**PATH D:\Semester 7\Magang\TSTH2_PART2\logbook\resources\views/layouts/guest.blade.php ENDPATH**/ ?>