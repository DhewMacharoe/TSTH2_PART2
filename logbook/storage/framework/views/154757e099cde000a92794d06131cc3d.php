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
    <div>
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Logbook
        </h2>
        <p class="text-sm text-gray-500 mt-1">
            Laporkan kegiatan berdasarkan pekerjaan yang diberikan.
        </p>
    </div>
 <?php $__env->endSlot(); ?>

<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-lg p-6">

            <form
                action="<?php echo e(route('employee.logbooks.store')); ?>"
                method="POST"
                enctype="multipart/form-data"
            >
                <?php echo csrf_field(); ?>

                
                <div class="mb-6 bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">
                        Informasi Karyawan
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Nama Karyawan</p>
                            <p class="font-semibold text-gray-800">
                                <?php echo e(auth()->user()->name); ?>

                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Divisi</p>
                            <p class="font-semibold text-gray-800">
                                <?php echo e(auth()->user()->divisionRelation?->name ?? '-'); ?>

                            </p>
                        </div>
                    </div>
                </div>

                
                <div class="mb-6 bg-white border border-gray-200 rounded-lg p-4">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">
                        Tipe Logbook
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <label class="flex items-start gap-3 p-3 border rounded-lg cursor-pointer hover:bg-blue-50">
                            <input
                                type="radio"
                                name="logbook_type"
                                value="assigned"
                                class="mt-1 text-blue-600"
                                <?php echo e(old('logbook_type', 'assigned') === 'assigned' ? 'checked' : ''); ?>

                                onchange="toggleLogbookType()"
                            >

                            <div>
                                <p class="font-medium text-gray-800">Pekerjaan Ditugaskan</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Pekerjaan yang diberikan oleh Kepala Divisi.
                                </p>
                            </div>
                        </label>

                        <label class="flex items-start gap-3 p-3 border rounded-lg cursor-pointer hover:bg-blue-50">
                            <input
                                type="radio"
                                name="logbook_type"
                                value="independent"
                                class="mt-1 text-blue-600"
                                <?php echo e(old('logbook_type') === 'independent' ? 'checked' : ''); ?>

                                onchange="toggleLogbookType()"
                            >

                            <div>
                                <p class="font-medium text-gray-800">Pekerjaan Mandiri</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Pekerjaan di luar penugasan yang diberikan.
                                </p>
                            </div>
                        </label>
                    </div>

                    <?php $__errorArgs = ['logbook_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-2"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div id="assigned_task_section">
                <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="mb-4">
                        <h3 class="text-sm font-semibold text-blue-700">
                            Pilih Pekerjaan
                        </h3>
                        <p class="text-xs text-gray-600 mt-1">
                            Pilih pekerjaan yang diberikan oleh Kepala Divisi dan ingin Anda laporkan.
                        </p>
                    </div>

                    <label for="task_id" class="block mb-2 font-medium text-gray-700">
                        Pekerjaan 
                    </label>

                    <select
                        name="task_id"
                        id="task_id"
                        required
                        class="w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">-- Pilih Pekerjaan --</option>

                        <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option
                                value="<?php echo e($item->id); ?>"
                                data-title="<?php echo e($item->title); ?>"
                                data-description="<?php echo e($item->description); ?>"
                                data-target="<?php echo e($item->target?->title ?? '-'); ?>"
                                data-sub-target="<?php echo e($item->subTarget?->title ?? '-'); ?>"
                                data-weight="<?php echo e($item->subTarget?->percentage ?? 0); ?>"
                                data-status="<?php echo e($item->status); ?>"
                                <?php if((string) old('task_id', $task?->id) === (string) $item->id): echo 'selected'; endif; ?>
                            >
                                <?php echo e($item->title); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                    <?php $__errorArgs = ['task_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <?php if($tasks->isEmpty()): ?>
                        <div class="mt-3 bg-yellow-100 border border-yellow-200 rounded-lg p-3">
                            <p class="text-sm text-yellow-800">
                                Belum ada pekerjaan yang ditugaskan kepada Anda.
                            </p>
                        </div>
                    <?php endif; ?>

                    
                    <div id="task_detail"
                         class="hidden mt-5 bg-white border border-blue-100 rounded-lg p-4">

                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div>
                                <p class="text-xs text-gray-500">Pekerjaan Terpilih</p>
                                <p id="detail_title"
                                   class="font-semibold text-gray-800 mt-1"></p>
                            </div>

                            <span id="detail_status"
                                  class="shrink-0 px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-medium">
                            </span>
                        </div>

                        <p id="detail_description"
                           class="text-sm text-gray-600"></p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <p class="text-xs text-gray-500">Target</p>
                                <p id="detail_target"
                                   class="text-sm font-medium text-gray-800 mt-1"></p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Sub Target</p>
                                <p id="detail_sub_target"
                                   class="text-sm font-medium text-gray-800 mt-1"></p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Bobot Sub Target</p>
                                <p id="detail_weight"
                                   class="text-sm font-semibold text-blue-600 mt-1"></p>
                            </div>
                        </div>
                    </div>
                </div>
                </div>

                
                <div class="mb-4">
                    <label for="date" class="block mb-2 font-medium">
                        Tanggal 
                    </label>

                    <input
                        type="datetime-local"
                        name="date"
                        id="date"
                        value="<?php echo e(old('date', now()->format('Y-m-d\TH:i'))); ?>"
                        required
                        class="w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500"
                    >

                    <?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="mb-4">
                    <label for="activity" class="block mb-2 font-medium">
                        Kegiatan yang Dilakukan 
                    </label>

                    <textarea
                        name="activity"
                        id="activity"
                        rows="5"
                        required
                        class="w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Tuliskan kegiatan yang telah dilakukan..."
                    ><?php echo e(old('activity')); ?></textarea>

                    <?php $__errorArgs = ['activity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div id="progress_section" class="mb-6">
                    <label for="progress" class="block mb-2 font-medium">
                        Progress Pekerjaan 
                    </label>

                    <div class="flex items-center gap-4">
                        <input
                            type="range"
                            name="progress"
                            id="progress"
                            min="0"
                            max="100"
                            value="<?php echo e(old('progress', 0)); ?>"
                            required
                            class="w-full"
                            oninput="document.getElementById('progress_value').textContent = this.value + '%'"
                        >

                        <span id="progress_value"
                              class="w-14 text-center font-semibold text-blue-600">
                            <?php echo e(old('progress', 0)); ?>%
                        </span>
                    </div>

                    <div class="flex justify-between mt-2">
                        <p class="text-xs text-gray-400">
                            Progress yang telah dicapai.
                        </p>
                    </div>

                    <?php $__errorArgs = ['progress'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="mb-4">
                    <label for="obstacle" class="block mb-2 font-medium">
                        Kendala
                    </label>

                    <textarea
                        name="obstacle"
                        id="obstacle"
                        rows="4"
                        class="w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Tuliskan kendala jika ada..."
                    ><?php echo e(old('obstacle')); ?></textarea>

                    <?php $__errorArgs = ['obstacle'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="mb-6 bg-gray-50 border border-gray-200 rounded-xl p-5">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <label class="block font-semibold text-gray-800 text-sm">
                                Dokumentasi Pekerjaan
                                <span class="text-sm font-normal text-gray-500">(Opsional)</span>
                            </label>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Unggah foto/gambar langsung dan/atau sertakan tautan Google Drive / dokumen online pendukung.
                            </p>
                        </div>
                    </div>

                    
                    <div class="mb-5">
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-2">
                            1. Foto / Gambar Langsung
                        </label>

                        
                        <input
                            type="file"
                            id="doc_image_input"
                            name="documentation_images[]"
                            accept="image/jpeg,image/png,image/webp"
                            multiple
                            class="hidden"
                        >

                        <input
                            type="file"
                            id="doc_camera_input"
                            accept="image/jpeg,image/png,image/webp"
                            capture="environment"
                            class="hidden"
                        >

                        
                        <div
                            id="doc_upload_area"
                            onclick="if (!event.target.closest('.doc-preview-card')) document.getElementById('doc_image_input').click()"
                            class="relative border-2 border-dashed border-gray-300 rounded-xl p-5 text-center cursor-pointer hover:border-blue-400 hover:bg-blue-50/50 bg-white transition group"
                        >
                            
                            <div
                                id="doc_preview_grid"
                                class="hidden grid grid-cols-2 sm:grid-cols-3 gap-3 mb-3"
                            ></div>

                            <div id="doc_upload_placeholder">
                                <svg
                                    class="w-10 h-10 mx-auto text-gray-300 group-hover:text-blue-500 transition mb-2"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.5"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                    />
                                </svg>

                                <p class="text-sm font-medium text-gray-600 group-hover:text-blue-600 transition">
                                    Klik untuk memilih foto dari galeri atau berkas
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    Format: JPG, PNG, WebP (maks. 5 MB per foto)
                                </p>
                            </div>

                            <p
                                id="doc_file_name"
                                class="hidden text-xs text-gray-600 mt-2 font-medium"
                            ></p>
                        </div>

                        
                        <div class="flex gap-2 mt-2.5">
                            <button
                                type="button"
                                onclick="document.getElementById('doc_image_input').click()"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-xs font-medium rounded-lg transition"
                            >
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Galeri</span>
                            </button>

                            <button
                                type="button"
                                onclick="document.getElementById('doc_camera_input').click()"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition shadow-sm"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Kamera</span>
                            </button>

                            <button
                                type="button"
                                id="doc_remove_btn"
                                onclick="removeDocPhotos()"
                                class="hidden px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-medium rounded-lg border border-red-200 transition"
                                title="Hapus foto"
                            >
                                Hapus
                            </button>
                        </div>

                        <?php $__errorArgs = ['documentation_images'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-xs mt-1.5"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <?php $__errorArgs = ['documentation_images.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-xs mt-1.5"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="relative my-4">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center text-xs uppercase">
                            <span class="bg-gray-50 px-2 text-gray-400 font-semibold">DAN / ATAU</span>
                        </div>
                    </div>

                    
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                2. Tautan Google Drive / Dokumen Pendukung
                            </label>
                        </div>

                        <p class="text-xs text-gray-500 mb-2">
                            Sertakan tautan Google Drive / dokumen pendukung (dapat lebih dari 1 tautan, masing-masing tautan pada 1 baris).
                        </p>

                        <?php
                            $initialLinks = old('documentation_links');
                            if (!is_array($initialLinks) || empty($initialLinks)) {
                                $initialLinks = old('documentation_link') ? [old('documentation_link')] : [''];
                            }
                        ?>

                        <div id="doc_links_container" class="space-y-2">
                            <?php $__currentLoopData = $initialLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $linkVal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center gap-2 doc-link-row">
                                    <div class="relative flex-1 rounded-lg shadow-sm">
                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                            <svg class="h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                            </svg>
                                        </div>
                                        <input
                                            type="url"
                                            name="documentation_links[]"
                                            value="<?php echo e($linkVal); ?>"
                                            class="block w-full rounded-lg border-gray-300 pl-9 text-sm focus:border-blue-500 focus:ring-blue-500 bg-white"
                                            placeholder="https://drive.google.com/... atau tautan file/folder"
                                        >
                                    </div>

                                    <button
                                        type="button"
                                        onclick="removeDocLinkRow(this)"
                                        class="shrink-0 p-2 text-gray-400 hover:text-red-600 rounded-lg border border-gray-200 hover:bg-red-50 transition"
                                        title="Hapus baris tautan ini"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <div class="mt-2.5">
                            <button
                                type="button"
                                onclick="addDocLinkRow()"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold rounded-lg border border-blue-200 transition"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>Tambah Baris Tautan</span>
                            </button>
                        </div>

                        <?php $__errorArgs = ['documentation_links'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-xs mt-1.5"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <?php $__errorArgs = ['documentation_links.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-red-500 text-xs mt-1.5"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>

                
                <div class="mb-6">
                    <label for="next_plan" class="block mb-2 font-medium">
                        Rencana Selanjutnya
                    <span class="text-sm font-normal text-gray-400">(Opsional)</span>
                    </label>

                    <textarea
                        name="next_plan"
                        id="next_plan"
                        rows="4"
                        class="w-full border-gray-300 rounded-lg focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Tuliskan rencana kegiatan selanjutnya..."
                    ><?php echo e(old('next_plan')); ?></textarea>

                    <?php $__errorArgs = ['next_plan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-500 text-sm mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                
                <div class="flex gap-3">
                    <a
                        href="<?php echo e(route('employee.logbooks.index')); ?>"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg"
                    >
                        Kembali
                    </a>

                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg"
                    >
                        Simpan Logbook
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

        
        <script>
        let selectedDocFiles = [];
        let docPreviewUrls = [];

        function syncDocFileInput() {
            const dt = new DataTransfer();
            selectedDocFiles.forEach((file) => dt.items.add(file));
            document.getElementById('doc_image_input').files = dt.files;
        }

        function renderDocPreviews() {
            const grid = document.getElementById('doc_preview_grid');
            const placeholder = document.getElementById('doc_upload_placeholder');
            const fileName = document.getElementById('doc_file_name');
            const removeBtn = document.getElementById('doc_remove_btn');

            docPreviewUrls.forEach((url) => URL.revokeObjectURL(url));
            docPreviewUrls = [];
            grid.innerHTML = '';

            selectedDocFiles.forEach((file, index) => {
                const div = document.createElement('div');
                div.className = 'relative rounded-lg overflow-hidden border border-gray-200 bg-gray-50 h-28 sm:h-32 flex items-center justify-center doc-preview-card';

                const imgUrl = URL.createObjectURL(file);
                docPreviewUrls.push(imgUrl);

                const img = document.createElement('img');
                img.src = imgUrl;
                img.alt = file.name;
                img.className = 'w-full h-full object-cover';

                const removeOneBtn = document.createElement('button');
                removeOneBtn.type = 'button';
                removeOneBtn.className = 'absolute top-1.5 right-1.5 z-10 w-6 h-6 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center shadow-md transition';
                removeOneBtn.title = 'Hapus foto ini';
                removeOneBtn.setAttribute('aria-label', 'Hapus foto ini');
                removeOneBtn.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>';
                removeOneBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    removeSingleDocFile(index);
                });

                div.appendChild(img);
                div.appendChild(removeOneBtn);
                grid.appendChild(div);
            });

            if (selectedDocFiles.length > 0) {
                grid.classList.remove('hidden');
                placeholder.classList.add('hidden');
                fileName.textContent = '📎 ' + selectedDocFiles.length + ' foto dipilih';
                fileName.classList.remove('hidden');
                removeBtn.classList.remove('hidden');
            } else {
                grid.classList.add('hidden');
                placeholder.classList.remove('hidden');
                fileName.classList.add('hidden');
                removeBtn.classList.add('hidden');
            }
        }

        function appendDocFiles(files) {
            if (!files || files.length === 0) return;

            const incoming = Array.from(files);
            let hasInvalid = false;

            incoming.forEach((file) => {
                if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) {
                    hasInvalid = true;
                    return;
                }

                const isDuplicate = selectedDocFiles.some(
                    (f) => f.name === file.name && f.size === file.size && f.lastModified === file.lastModified
                );
                if (!isDuplicate) {
                    selectedDocFiles.push(file);
                }
            });

            syncDocFileInput();
            renderDocPreviews();

            if (hasInvalid) {
                alert('Pastikan file foto berupa JPG, PNG, atau WebP dan ukuran maks. 5 MB.');
            }
        }

        function removeSingleDocFile(index) {
            selectedDocFiles.splice(index, 1);
            syncDocFileInput();
            renderDocPreviews();
        }

        function removeDocPhotos() {
            selectedDocFiles = [];
            document.getElementById('doc_image_input').value = '';
            document.getElementById('doc_camera_input').value = '';
            renderDocPreviews();
        }

        // Input galeri (bisa pilih lebih dari 1 file gambar dan tambah bertahap)
        document.getElementById('doc_image_input')
            .addEventListener('change', function(e) {
                if (e.target.files && e.target.files.length > 0) {
                    appendDocFiles(e.target.files);
                } else {
                    syncDocFileInput();
                }
            });

        // Input kamera (ditambahkan ke daftar foto yang sudah dipilih)
        document.getElementById('doc_camera_input')
            .addEventListener('change', function(e) {
                if (e.target.files && e.target.files.length > 0) {
                    appendDocFiles(e.target.files);
                    e.target.value = '';
                }
            });

        // =====================================================================
        // PENGELOLAAN BARIS TAUTAN GOOGLE DRIVE (BISA LEBIH DARI 1 BARIS)
        // =====================================================================
        function addDocLinkRow(val = '') {
            const container = document.getElementById('doc_links_container');
            const row = document.createElement('div');
            row.className = 'flex items-center gap-2 doc-link-row';
            row.innerHTML = `
                <div class="relative flex-1 rounded-lg shadow-sm">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                        </svg>
                    </div>
                    <input
                        type="url"
                        name="documentation_links[]"
                        value="${val}"
                        class="block w-full rounded-lg border-gray-300 pl-9 text-sm focus:border-blue-500 focus:ring-blue-500 bg-white"
                        placeholder="https://drive.google.com/... atau tautan file/folder"
                    >
                </div>
                <button
                    type="button"
                    onclick="removeDocLinkRow(this)"
                    class="shrink-0 p-2 text-gray-400 hover:text-red-600 rounded-lg border border-gray-200 hover:bg-red-50 transition"
                    title="Hapus baris tautan ini"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            `;
            container.appendChild(row);
            const input = row.querySelector('input');
            if (input) input.focus();
        }

        function removeDocLinkRow(btn) {
            const container = document.getElementById('doc_links_container');
            const rows = container.querySelectorAll('.doc-link-row');
            if (rows.length <= 1) {
                const input = rows[0].querySelector('input');
                if (input) input.value = '';
                return;
            }
            btn.closest('.doc-link-row').remove();
        }

    // Detail pekerjaan berdasarkan dropdown
    const taskSelect = document.getElementById('task_id');
    const taskDetail = document.getElementById('task_detail');

    function updateTaskDetail() {
        const option = taskSelect.options[taskSelect.selectedIndex];

        if (!option || !option.value) {
            taskDetail.classList.add('hidden');
            return;
        }

        document.getElementById('detail_title').textContent =
            option.dataset.title || '-';

        document.getElementById('detail_description').textContent =
            option.dataset.description || 'Tidak ada deskripsi pekerjaan.';

        document.getElementById('detail_target').textContent =
            option.dataset.target || '-';

        document.getElementById('detail_sub_target').textContent =
            option.dataset.subTarget || '-';

        document.getElementById('detail_weight').textContent =
            (option.dataset.weight || '0') + '%';

        document.getElementById('detail_status').textContent =
            (option.dataset.status || '-').replaceAll('_', ' ');

        taskDetail.classList.remove('hidden');
    }

    // Tampilkan atau sembunyikan menu Pilih Pekerjaan dan Progress
    function toggleLogbookType() {
        const selectedType = document.querySelector(
            'input[name="logbook_type"]:checked'
        )?.value || 'assigned';

        const assignedSection = document.getElementById(
            'assigned_task_section'
        );
        const progressSection = document.getElementById(
            'progress_section'
        );

        const taskSelect = document.getElementById('task_id');
        const progressInput = document.getElementById('progress');

        const isAssigned = selectedType === 'assigned';

        if (assignedSection) {
            assignedSection.classList.toggle('hidden', !isAssigned);
        }
        if (progressSection) {
            progressSection.classList.toggle('hidden', !isAssigned);
        }

        // Pekerjaan dan progres wajib diisi hanya jika tipe ditugaskan
        if (taskSelect) {
            taskSelect.required = isAssigned;
        }
        if (progressInput) {
            progressInput.required = isAssigned;
            progressInput.disabled = !isAssigned;
        }
    }

    // Jalankan ketika pilihan tipe berubah
    document.querySelectorAll('input[name="logbook_type"]').forEach(input => {
        input.addEventListener('change', toggleLogbookType);
    });

    // Jalankan ketika halaman pertama kali dibuka
    toggleLogbookType();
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
<?php endif; ?>
<?php /**PATH D:\Semester 7\Magang\TSTH2_PART2\logbook\resources\views/employee/logbooks/create.blade.php ENDPATH**/ ?>