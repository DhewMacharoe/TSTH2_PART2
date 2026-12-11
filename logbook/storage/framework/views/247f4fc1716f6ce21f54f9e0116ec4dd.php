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
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6" x-data="{ showPassword: false, showConfirmation: false }">
                <h2 class="text-xl font-semibold text-gray-800">
                    Ubah Password
                </h2>

                <p class="text-sm text-gray-500 mt-2">
                    Verifikasi OTP berhasil. Silakan masukkan password baru.
                </p>

                <form method="POST" action="<?php echo e(route('profile.password.change')); ?>" class="mt-6">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div>
                        <label for="new_password_input" class="block text-sm font-medium text-gray-700 mb-2">
                            Password Baru
                        </label>

                        <div class="relative">
                            <input
                                id="new_password_input"
                                :type="showPassword ? 'text' : 'password'"
                                type="password"
                                name="password"
                                required
                                minlength="8"
                                autocomplete="new-password"
                                placeholder="Minimal 8 karakter"
                                style="padding-right: 2.75rem;"
                                class="w-full rounded-lg border-gray-300 focus:border-emerald-600 focus:ring-emerald-600"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                aria-label="Tampilkan atau sembunyikan password baru"
                                title="Tampilkan / Sembunyikan Password"
                                style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); background: transparent; border: none; color: #6b7280; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 0.25rem;"
                            >
                                <span class="material-symbols-rounded" style="font-size: 20px;" x-text="showPassword ? 'visibility' : 'visibility_off'">visibility_off</span>
                            </button>
                        </div>

                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-sm text-red-600 mt-2"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="mt-4">
                        <label for="new_password_confirmation_input" class="block text-sm font-medium text-gray-700 mb-2">
                            Konfirmasi Password Baru
                        </label>

                        <div class="relative">
                            <input
                                id="new_password_confirmation_input"
                                :type="showConfirmation ? 'text' : 'password'"
                                type="password"
                                name="password_confirmation"
                                required
                                minlength="8"
                                autocomplete="new-password"
                                placeholder="Ulangi password baru"
                                style="padding-right: 2.75rem;"
                                class="w-full rounded-lg border-gray-300 focus:border-emerald-600 focus:ring-emerald-600"
                            >
                            <button
                                type="button"
                                @click="showConfirmation = !showConfirmation"
                                aria-label="Tampilkan atau sembunyikan konfirmasi password baru"
                                title="Tampilkan / Sembunyikan Password"
                                style="position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); background: transparent; border: none; color: #6b7280; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; padding: 0.25rem;"
                            >
                                <span class="material-symbols-rounded" style="font-size: 20px;" x-text="showConfirmation ? 'visibility' : 'visibility_off'">visibility_off</span>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                        class="tsth-btn-green w-full mt-6 py-2.5 px-5 rounded-xl text-sm font-semibold transition shadow-sm cursor-pointer">
                        Simpan Password Baru
                    </button>
                </form>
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
<?php endif; ?><?php /**PATH D:\Semester 7\Magang\TSTH2_PART2\logbook\resources\views/profile/change-password-otp.blade.php ENDPATH**/ ?>