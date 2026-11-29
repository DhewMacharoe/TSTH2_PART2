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

     <?php $__env->slot('header', null, []); ?> 

        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard Karyawan
        </h2>

     <?php $__env->endSlot(); ?>


    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">


            

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">


                

                <div class="bg-white shadow rounded-lg p-6">

                    <p class="text-gray-500">
                        Total Logbook Saya
                    </p>

                    <h3 class="text-3xl font-bold mt-2">

                        <?php echo e($totalLogbooks); ?>


                    </h3>

                </div>


                

                <div class="bg-white shadow rounded-lg p-6">

                    <p class="text-gray-500">
                        Menunggu Review
                    </p>

                    <h3 class="text-3xl font-bold mt-2">

                        <?php echo e($pendingLogbooks); ?>


                    </h3>

                </div>


            

            <div class="bg-white shadow rounded-lg p-6">

                <p class="text-gray-500">
                    Sudah Disetujui
                </p>

                <h3 class="text-3xl font-bold mt-2">

                    <?php echo e($approvedLogbooks); ?>


                </h3>

            </div>

            </div>


            

            <div class="bg-white shadow rounded-lg p-6 mt-6">


                <div class="flex justify-between items-center mb-4">

                    <h3 class="text-lg font-semibold text-gray-800">
                        Logbook Terbaru
                    </h3>

                    <a
                        href="<?php echo e(route('employee.logbooks.index')); ?>"
                        class="text-xs font-semibold text-[#054439] hover:text-[#032e26] hover:underline transition"
                    >
                        Lihat Semua
                    </a>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full">


                        <thead>

                            <tr class="border-b">

                                <th class="text-left p-3">

                                    Tanggal

                                </th>

                                <th class="text-left p-3">

                                    Kegiatan

                                </th>

                                <th class="text-left p-3">

                                    Status

                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php $__empty_1 = true; $__currentLoopData = $latestLogbooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $logbook): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                                <tr class="border-b">

                                    <td class="p-3">

                                        <?php echo e($logbook->date); ?>


                                    </td>


                                    <td class="p-3">

                                        <?php echo e(Str::limit(
                                            $logbook->activity,
                                            80
                                        )); ?>


                                    </td>


                                    <td class="p-3">

            <?php if($logbook->status === 'pending'): ?>

                <span class="text-yellow-600">
                    Menunggu Review
                </span>

            <?php elseif($logbook->status === 'revision'): ?>

                <span class="text-red-600">
                    Perlu Revisi
                </span>

            <?php elseif($logbook->status === 'approved'): ?>

                <span class="text-green-600">
                    Disetujui
                </span>

            <?php else: ?>

                <span class="text-gray-600">
                    <?php echo e(ucfirst($logbook->status)); ?>

                </span>

            <?php endif; ?>
                                    </td>

                                </tr>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                                <tr>

                                    <td
                                        colspan="3"
                                        class="text-center p-5 text-gray-500"
                                    >

                                        Belum ada logbook.

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>


                    </table>

                </div>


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
<?php endif; ?><?php /**PATH D:\Semester 7\Magang\TSTH2_PART2\logbook\resources\views/employee/dashboard.blade.php ENDPATH**/ ?>