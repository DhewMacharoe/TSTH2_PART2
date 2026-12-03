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
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">
                        Logbook Saya
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Daftar kegiatan dan laporan harian kerja yang telah dikirim.
                    </p>
                </div>

                <div class="flex items-center gap-2.5">
                    <a
                        href="<?php echo e(route('employee.logbooks.create')); ?>"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-[#054439] hover:bg-[#032e26] text-white text-sm font-semibold rounded-xl transition shadow-sm"
                    >
                        <span class="material-symbols-rounded" style="font-size:19px;">edit_note</span>
                        <span>Tambah Logbook</span>
                    </a>
                </div>
            </div>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-12 px-4 lg:px-8">
        <div class="max-w-7xl mx-auto">

            
            <?php if(session('success')): ?>
                <div class="mb-4 bg-green-100 text-green-700 p-4 rounded-lg">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            
            <?php if(session('error')): ?>
                <div class="mb-4 bg-red-100 text-red-700 p-4 rounded-lg">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <div class="bg-white shadow rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="w-full">


                    <thead>

                        <tr class="border-b bg-gray-50">

                            <th class="text-left p-3">
                                No
                            </th>

                            <th class="text-left p-3">
                                Tanggal
                            </th>

                            <th class="text-left p-3">
                                Kegiatan
                            </th>

                            <th class="text-left p-3">
                                Kendala
                            </th>

                            <th class="text-left p-3">
                                Status
                            </th>

                            <th class="text-center p-3">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $logbooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $logbook): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                            <tr class="border-b hover:bg-gray-50">


                                <td class="p-3">

                                    <?php echo e($loop->iteration); ?>


                                </td>


                                <td class="p-3">

                                    <?php echo e($logbook->date->format('d-m-Y H:i')); ?>


                                </td>


                                <td class="p-3">

                                    <?php echo e(Str::limit(
                                        $logbook->activity,
                                        60
                                    )); ?>


                                </td>


                                <td class="p-3">

                                    <?php if($logbook->obstacle): ?>

                                        <span class="text-red-600">

                                            Ada Kendala

                                        </span>

                                    <?php else: ?>

                                        <span class="text-green-600">

                                            Tidak Ada

                                        </span>

                                    <?php endif; ?>

                                </td>


                <td class="p-3">
                    <?php if($logbook->status === 'pending'): ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                            Menunggu Review
                        </span>

                    <?php elseif($logbook->status === 'revision'): ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                            Perlu Revisi
                        </span>

                    <?php elseif($logbook->status === 'approved'): ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                            Disetujui
                        </span>

                    <?php elseif($logbook->status === 'reviewed'): ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                            Sudah Direview
                        </span>

                    <?php else: ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                            <?php echo e(ucfirst($logbook->status)); ?>

                        </span>
                    <?php endif; ?>
                </td>

                                <td class="p-3 text-center">
                                    <div class="inline-flex flex-wrap items-center justify-center gap-2">
                                        
                                        <a
                                            href="<?php echo e(route(
                                                'employee.logbooks.show',
                                                $logbook
                                            )); ?>"
                                            class="inline-flex items-center justify-center w-20 h-8 px-3 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition"
                                        >
                                            Detail
                                        </a>

                                        
                                        <?php if(in_array($logbook->status, ['pending', 'revision'], true)): ?>
                                            <a
                                                href="<?php echo e(route(
                                                    'employee.logbooks.edit',
                                                    $logbook
                                                )); ?>"
                                                class="inline-flex items-center justify-center w-20 h-8 px-3 bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-semibold rounded-lg shadow-sm transition"
                                            >
                                                <?php echo e($logbook->status === 'revision' ? 'Perbaiki' : 'Edit'); ?>

                                            </a>

                                            <form
                                                id="delete-form-<?php echo e($logbook->id); ?>"
                                                action="<?php echo e(route(
                                                    'employee.logbooks.destroy',
                                                    $logbook
                                                )); ?>"
                                                method="POST"
                                                class="inline-flex m-0"
                                            >
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>

                                                <button
                                                    type="button"
                                                    onclick="openDeleteModal(<?php echo e($logbook->id); ?>)"
                                                    class="inline-flex items-center justify-center w-20 h-8 px-3 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition"
                                                >
                                                    Hapus
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>


                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                            <tr>

                                <td
                                    colspan="6"
                                    class="text-center py-12 px-6"
                                >
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="w-12 h-12 rounded-full bg-emerald-50 text-[#054439] flex items-center justify-center mb-3">
                                            <span class="material-symbols-rounded" style="font-size:26px;">assignment</span>
                                        </div>
                                        <p class="font-medium text-gray-700">Belum ada logbook.</p>
                                        <p class="text-xs text-gray-400 mt-1 max-w-sm">Anda belum mencatat kegiatan logbook hari ini. Mulai laporkan kegiatan kerja Anda sekarang.</p>
                                    </div>
                                </td>

                            </tr>

                        <?php endif; ?>

                    </tbody>


                </table>
                </div>


                <div class="mt-5">

                    <?php echo e($logbooks->links()); ?>


                </div>


            </div>


        </div>

    </div>
    
    
    

    <div
        id="deleteModal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm"
    >

        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 p-6">

            
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </div>
            </div>

            
            <h2 class="text-xl font-bold text-gray-800 text-center">
                Hapus Logbook?
            </h2>

            
            <p class="text-gray-500 text-center mt-2 leading-relaxed">
                Apakah kamu yakin ingin menghapus logbook ini?
                <br>
            </p>

            
            <div class="flex justify-center gap-3 mt-6">

                <button
                    type="button"
                    onclick="closeDeleteModal()"
                    class="px-5 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 transition"
                >
                    Batal
                </button>

                <button
                    type="button"
                    id="confirmDeleteBtn"
                    onclick="confirmDelete()"
                    class="px-5 py-2.5 rounded-lg bg-red-600 text-white hover:bg-red-700 transition"
                >
                    Ya, Hapus
                </button>

            </div>

        </div>

    </div>


    <script>

        let pendingDeleteFormId = null;

        function openDeleteModal(logbookId) {
            pendingDeleteFormId = 'delete-form-' + logbookId;
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            pendingDeleteFormId = null;
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function confirmDelete() {
            if (pendingDeleteFormId) {
                document.getElementById(pendingDeleteFormId).submit();
            }
        }

        // Tutup modal saat klik di luar
        document.addEventListener('click', function (event) {
            const modal = document.getElementById('deleteModal');
            if (event.target === modal && !modal.classList.contains('hidden')) {
                closeDeleteModal();
            }
        });

        // Tutup modal saat tekan Escape
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeDeleteModal();
            }
        });

    </script>


 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH D:\Semester 7\Magang\TSTH2_PART2\logbook\resources\views/employee/logbooks/index.blade.php ENDPATH**/ ?>