<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <style>
        .tsth-btn-green {
            background-color: #047857 !important;
            color: #ffffff !important;
        }
        .tsth-btn-green:hover {
            background-color: #065f46 !important;
            color: #ffffff !important;
        }
    </style>

    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-md mx-auto px-4">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">
                <h2 class="text-xl font-semibold text-gray-800">
                    Verifikasi Email Baru
                </h2>

                <p class="text-sm text-gray-500 mt-2">
                    Kode OTP telah dikirim ke email baru kamu:
                </p>

                <p class="text-sm font-semibold text-gray-800 mt-1">
                    <?php echo e($email); ?>

                </p>

                <?php if(session('status')): ?>
                    <p class="text-sm text-green-600 mt-3">
                        <?php echo e(session('status')); ?>

                    </p>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('profile.email-otp.verify')); ?>" class="mt-6">
                    <?php echo csrf_field(); ?>

                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Kode OTP
                    </label>

                    <input
                        type="text"
                        name="otp"
                        maxlength="6"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        required
                        autofocus
                        placeholder="Masukkan 6 digit OTP"
                        class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >

                    <?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-sm text-red-600 mt-2"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <button type="submit"
                        class="tsth-btn-green w-full mt-5 py-2.5 px-5 rounded-xl text-sm font-semibold transition shadow-sm cursor-pointer">
                        Verifikasi Email
                    </button>
                </form>

                <a href="<?php echo e(route('profile.edit')); ?>#email"
                    class="block text-center text-sm text-gray-500 mt-4 hover:text-gray-700">
                    Kembali ke Profil
                </a>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH D:\Semester 7\Magang\TSTH2_PART2\logbook\resources\views/profile/verify-email-otp.blade.php ENDPATH**/ ?>