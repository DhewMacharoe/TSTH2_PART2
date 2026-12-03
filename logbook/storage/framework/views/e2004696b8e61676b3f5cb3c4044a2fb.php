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

    <div class="flex justify-between items-center">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Logbook
        </h2>

        <a
            href="<?php echo e(route('employee.logbooks.index')); ?>"
            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition"
        >
            Kembali
        </a>

    </div>

 <?php $__env->endSlot(); ?>


<div class="py-12">

    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">


        

        <?php if(session('success')): ?>

            <div class="mb-6 bg-green-100 border border-green-300 text-green-700 p-4 rounded-lg">
                <?php echo e(session('success')); ?>

            </div>

        <?php endif; ?>


        

        <div class="bg-white shadow-sm rounded-lg p-6 mb-6">

            <h3 class="text-lg font-semibold text-gray-800 mb-5">
                Informasi Logbook
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                
                <div>
                    <p class="text-sm text-gray-500 mb-1">
                        Tanggal
                    </p>
                    <p class="font-semibold text-gray-800">
                        <?php echo e($logbook->date?->format('d-m-Y H:i') ?? $logbook->date); ?>

                    </p>
                </div>

                
                <div>
                    <p class="text-sm text-gray-500 mb-1">
                        Tipe Logbook
                    </p>
                    <?php if($logbook->logbook_type === 'independent'): ?>
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-blue-50 text-blue-700 border border-blue-200">
                            Pekerjaan Mandiri
                        </span>
                    <?php else: ?>
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700">
                            Pekerjaan Ditugaskan
                        </span>
                    <?php endif; ?>
                </div>

                
                <div>
                    <p class="text-sm text-gray-500 mb-1">
                        Status
                    </p>

                    <?php if($logbook->status === 'pending'): ?>
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-700">
                            Menunggu Review
                        </span>
                    <?php elseif($logbook->status === 'revision'): ?>
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-700">
                            Perlu Revisi
                        </span>
                    <?php elseif($logbook->status === 'approved'): ?>
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">
                            Disetujui
                        </span>
                    <?php elseif($logbook->status === 'reviewed'): ?>
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">
                            Sudah Direview
                        </span>
                    <?php else: ?>
                        <span class="inline-flex px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-700">
                            <?php echo e(ucfirst($logbook->status)); ?>

                        </span>
                    <?php endif; ?>
                </div>

            </div>

            <?php if($logbook->task): ?>
                <div class="mt-6 pt-5 border-t border-gray-100 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500">Pekerjaan</p>
                        <p class="font-medium text-gray-800 mt-1">
                            <?php echo e($logbook->task->title); ?>

                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Target Progres</p>
                        <p class="font-medium text-gray-800 mt-1">
                            <?php echo e($logbook->task->target_progress); ?>%
                        </p>
                    </div>
                </div>
            <?php endif; ?>

        </div>

        
        <?php if(($logbook->logbook_type ?? 'assigned') === 'assigned' && $logbook->progress !== null): ?>
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Progress Pekerjaan
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Progress yang dilaporkan pada logbook ini.
                        </p>
                    </div>
                    <span class="text-2xl font-bold text-blue-600">
                        <?php echo e($logbook->progress); ?>%
                    </span>
                </div>

                <div class="w-full h-3 bg-gray-100 rounded-full overflow-hidden">
                    <div
                        class="h-full bg-blue-600 rounded-full transition-all"
                        style="width: <?php echo e(min(max((float) $logbook->progress, 0), 100)); ?>%"
                    ></div>
                </div>

                <?php if($logbook->task): ?>
                    <div class="flex justify-between mt-2 text-xs text-gray-500">
                        <span>
                            Progress dilaporkan: <?php echo e($logbook->progress); ?>%
                        </span>
                        <span>
                            Target: <?php echo e($logbook->task->target_progress); ?>%
                        </span>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>


        

        <div class="bg-white shadow-sm rounded-lg p-6 mb-6">

            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                Kegiatan yang Dilakukan
            </h3>

            <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                <?php echo e($logbook->activity); ?>

            </div>

        </div>


        

        <div class="bg-white shadow-sm rounded-lg p-6 mb-6">

            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                Kendala
            </h3>

            <?php if($logbook->obstacle): ?>

                <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                    <?php echo e($logbook->obstacle); ?>

                </div>

            <?php else: ?>

                <p class="text-gray-500">
                    Tidak ada kendala.
                </p>

            <?php endif; ?>

        </div>


        
        <?php
            $docImages = $logbook->documentation_images;
            $docLinks = $logbook->documentation_links;
        ?>

        <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                Dokumentasi Pekerjaan
            </h3>

            <?php if(!empty($docImages) || !empty($docLinks)): ?>
                <div class="space-y-4">
                    
                    <?php if(!empty($docLinks)): ?>
                        <?php $__currentLoopData = $docLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $linkItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex items-center justify-between p-4 rounded-xl border border-blue-200 bg-blue-50/70 hover:bg-blue-50 transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-lg bg-blue-600 flex items-center justify-center text-white shrink-0 shadow-sm">
                                        
                                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold uppercase tracking-wider text-blue-900">
                                            Tautan Dokumen Pendukung <?php echo e(count($docLinks) > 1 ? '#' . $loop->iteration : ''); ?>

                                        </p>
                                        <p class="text-sm text-blue-700 truncate font-mono mt-0.5">
                                            <?php echo e($linkItem); ?>

                                        </p>
                                    </div>
                                </div>

                                <a
                                    href="<?php echo e($linkItem); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition shrink-0 ml-4"
                                >
                                    <span>Buka Tautan</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>

                    
                    <?php if(!empty($docImages)): ?>
                        <?php
                            $docImageUrls = array_map(
                                fn ($imgItem) => file_exists(public_path('storage/' . $imgItem))
                                    ? asset('storage/' . $imgItem)
                                    : route('storage.public', ['path' => $imgItem]),
                                $docImages
                            );
                        ?>

                        <div class="<?php if(count($docImages) === 1): ?> max-w-2xl <?php else: ?> grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 <?php endif; ?>">
                            <?php $__currentLoopData = $docImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imgItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $imageUrl = $docImageUrls[$loop->index];
                                ?>

                                <div
                                    class="relative group rounded-xl overflow-hidden border border-gray-200 bg-white cursor-pointer"
                                    onclick="openImageModal(<?php echo e($loop->index); ?>)"
                                >
                                    <img
                                        src="<?php echo e($imageUrl); ?>"
                                        alt="Dokumentasi Pekerjaan <?php echo e($loop->iteration); ?>"
                                        class="block w-full <?php echo e(count($docImages) === 1 ? 'max-h-[550px]' : 'h-40 sm:h-48'); ?> object-contain sm:object-cover mx-auto group-hover:opacity-95 transition"
                                    >
                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition flex items-end justify-end p-2 pointer-events-none">
                                        <span class="opacity-0 group-hover:opacity-100 transition inline-flex items-center gap-1 px-2 py-1 rounded-md bg-black/70 text-white text-[11px] font-medium">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                                            </svg>
                                            <span>Lihat Penuh</span>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        
                        <div
                            id="imageModal"
                            class="fixed inset-0 hidden items-center justify-center p-4"
                            style="z-index: 9999; background-color: rgba(0, 0, 0, 0.92);"
                            onclick="closeImageModal()"
                        >
                            <button
                                type="button"
                                onclick="closeImageModal()"
                                class="fixed top-4 right-4 w-10 h-10 rounded-full text-white flex items-center justify-center text-2xl transition cursor-pointer"
                                style="z-index: 10000; background-color: rgba(255, 255, 255, 0.2);"
                                aria-label="Tutup"
                            >
                                &times;
                            </button>

                            <?php if(count($docImageUrls) > 1): ?>
                                <button
                                    type="button"
                                    onclick="event.stopPropagation(); changeModalImage(-1)"
                                    class="fixed left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full text-white flex items-center justify-center text-2xl transition cursor-pointer"
                                    style="z-index: 10000; background-color: rgba(255, 255, 255, 0.2);"
                                    aria-label="Foto sebelumnya"
                                >
                                    &#8249;
                                </button>
                                <button
                                    type="button"
                                    onclick="event.stopPropagation(); changeModalImage(1)"
                                    class="fixed right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full text-white flex items-center justify-center text-2xl transition cursor-pointer"
                                    style="z-index: 10000; background-color: rgba(255, 255, 255, 0.2);"
                                    aria-label="Foto berikutnya"
                                >
                                    &#8250;
                                </button>
                                <div
                                    id="modalImageCounter"
                                    class="fixed bottom-4 left-1/2 -translate-x-1/2 px-3 py-1 rounded-full text-xs font-semibold text-white"
                                    style="z-index: 10000; background-color: rgba(0, 0, 0, 0.65);"
                                ></div>
                            <?php endif; ?>

                            <img
                                id="modalImage"
                                src=""
                                alt="Dokumentasi Pekerjaan"
                                class="rounded-lg shadow-2xl"
                                style="max-width: 95vw; max-height: 90vh; object-fit: contain;"
                                onclick="event.stopPropagation()"
                            >
                        </div>

                        <script>
                            const docImageUrls = <?php echo json_encode($docImageUrls, 15, 512) ?>;
                            let currentModalImageIndex = 0;

                            function openImageModal(indexOrSrc) {
                                if (typeof indexOrSrc === 'number' && docImageUrls[indexOrSrc]) {
                                    currentModalImageIndex = indexOrSrc;
                                    document.getElementById('modalImage').src = docImageUrls[indexOrSrc];
                                } else {
                                    document.getElementById('modalImage').src = indexOrSrc;
                                }

                                updateModalCounter();
                                const modal = document.getElementById('imageModal');
                                modal.classList.remove('hidden');
                                modal.classList.add('flex');
                                document.body.style.overflow = 'hidden';
                            }

                            function changeModalImage(step) {
                                if (!docImageUrls.length) return;
                                currentModalImageIndex = (currentModalImageIndex + step + docImageUrls.length) % docImageUrls.length;
                                document.getElementById('modalImage').src = docImageUrls[currentModalImageIndex];
                                updateModalCounter();
                            }

                            function updateModalCounter() {
                                const counter = document.getElementById('modalImageCounter');
                                if (counter && docImageUrls.length > 1) {
                                    counter.textContent = (currentModalImageIndex + 1) + ' / ' + docImageUrls.length;
                                }
                            }

                            function closeImageModal() {
                                const modal = document.getElementById('imageModal');
                                modal.classList.add('hidden');
                                modal.classList.remove('flex');
                                document.getElementById('modalImage').src = '';
                                document.body.style.overflow = '';
                            }

                            document.addEventListener('keydown', function (event) {
                                const modal = document.getElementById('imageModal');
                                if (modal.classList.contains('hidden')) return;

                                if (event.key === 'Escape') {
                                    closeImageModal();
                                } else if (event.key === 'ArrowLeft') {
                                    changeModalImage(-1);
                                } else if (event.key === 'ArrowRight') {
                                    changeModalImage(1);
                                }
                            });
                        </script>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="rounded-lg border border-dashed border-gray-300 bg-gray-50 p-6 text-center">
                    <p class="text-sm text-gray-500">
                        Belum ada dokumentasi (foto atau link tautan) pada logbook ini.
                    </p>
                </div>
            <?php endif; ?>
        </div>

        

        <div class="bg-white shadow-sm rounded-lg p-6 mb-6">

            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                Rencana Selanjutnya
            </h3>

            <?php if($logbook->next_plan): ?>

                <div class="text-gray-700 leading-relaxed whitespace-pre-line">
                    <?php echo e($logbook->next_plan); ?>

                </div>

            <?php else: ?>

                <p class="text-gray-500">
                    Belum ada rencana selanjutnya.
                </p>

            <?php endif; ?>

        </div>


        

        <?php if($logbook->status === 'revision' || $logbook->status === 'approved'): ?>

            <div class="bg-white shadow-sm rounded-lg p-6">

                <h3 class="text-lg font-semibold text-gray-800 mb-5">
                    Hasil Review Kepala Divisi
                </h3>

                

                <?php if($logbook->reviewer): ?>

                    <div class="mb-5">

                        <p class="text-sm text-gray-500 mb-1">
                            Direview oleh
                        </p>

                        <p class="font-semibold text-gray-800">
                            <?php echo e($logbook->reviewer->name); ?>

                        </p>

                        <?php if($logbook->reviewed_at): ?>

                            <p class="text-sm text-gray-500 mt-1">
                                <?php echo e($logbook->reviewed_at->format('d-m-Y H:i')); ?>

                            </p>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>


                

                <?php if($logbook->review_note): ?>

                    <div
                        class="border border-red-200 bg-red-50 rounded-lg p-4"
                    >

                        <p class="font-semibold text-red-800 mb-2">
                            Catatan Revisi
                        </p>

                        <p class="text-red-700 whitespace-pre-line leading-relaxed">
                            <?php echo e($logbook->review_note); ?>

                        </p>

                    </div>

                <?php else: ?>

                    <div
                        class="border border-green-200 bg-green-50 rounded-lg p-4"
                    >

                        <p class="font-semibold text-green-800">
                            Logbook telah disetujui oleh Kepala Divisi.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        <?php endif; ?>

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
<?php endif; ?>
<?php /**PATH D:\Semester 7\Magang\TSTH2_PART2\logbook\resources\views/employee/logbooks/show.blade.php ENDPATH**/ ?>