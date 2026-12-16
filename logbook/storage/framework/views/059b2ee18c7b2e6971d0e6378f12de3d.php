<?php
    $photoUrl = $user->profile_photo_url;

    $initialTab = ($errors->has('email') || $errors->has('otp') || session('active_tab') === 'email')
        ? 'email'
        : (session('active_tab') === 'password' ? 'password' : 'biodata');
?>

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
        [x-cloak] { display: none !important; }

        .tsth-edit-hero {
            position: relative;
            background: linear-gradient(135deg, #054439 0%, #0a6353 60%, #02231d 100%);
            overflow: hidden;
        }
        .tsth-edit-hero::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 280px;
            height: 280px;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(52, 211, 153, 0.22) 0%, transparent 70%);
            pointer-events: none;
        }
        .tsth-tab-bar {
            position: relative;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.375rem;
            padding: 0.375rem;
        }
        .tsth-tab-indicator {
            position: absolute;
            top: 0.375rem;
            bottom: 0.375rem;
            left: 0.375rem;
            width: calc((100% - 0.75rem) / 3);
            border-radius: 0.75rem;
            background: #054439;
            box-shadow: 0 4px 12px -2px rgba(5, 68, 57, 0.35);
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }
        .tsth-tab-pill {
            position: relative;
            z-index: 1;
            transition: color 0.24s ease;
        }
        .tsth-tab-pill.is-active {
            color: #ffffff;
        }
        .tsth-panels-wrap {
            position: relative;
            overflow: hidden;
            transition: height 0.34s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .tsth-avatar-drop {
            position: relative;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .tsth-avatar-drop:hover {
            transform: scale(1.02);
            border-color: #10b981;
            box-shadow: 0 10px 20px -6px rgba(5, 68, 57, 0.22);
        }
        .tsth-avatar-cam {
            opacity: 0;
            transition: opacity 0.2s ease;
        }
        .tsth-avatar-drop:hover .tsth-avatar-cam {
            opacity: 1;
        }
        .tsth-field-input {
            width: 100%;
            padding: 0.65rem 0.95rem;
            border: 1px solid #d1d5db;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            background: #ffffff;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .tsth-field-input:focus {
            outline: none;
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.16);
        }
        .tsth-btn-green {
            background-color: #047857 !important;
            color: #ffffff !important;
        }
        .tsth-btn-green:hover:not(:disabled) {
            background-color: #065f46 !important;
            color: #ffffff !important;
        }
        .tsth-btn-green:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>

    <div
        x-data="{
            activeTab: <?php echo \Illuminate\Support\Js::from($initialTab)->toHtml() ?>,
            photoUrl: <?php echo \Illuminate\Support\Js::from($photoUrl)->toHtml() ?>,
            hasExistingPhoto: <?php echo \Illuminate\Support\Js::from((bool) $photoUrl)->toHtml() ?>,
            photoDataUrl: '',
            removePhoto: false,
            isDragging: false,
            isCompressingPhoto: false,
            isSavingProfile: false,
            isSendingEmailOtp: false,
            isSendingPasswordOtp: false,
            photoNote: '',
            copiedEmail: false,
            currentEmail: <?php echo \Illuminate\Support\Js::from($user->email ?? '')->toHtml() ?>,

            cameraModalOpen: false,
            cameraStream: null,
            cameraError: '',

            init() {
                const hash = window.location.hash.replace('#', '');
                if (['biodata', 'email', 'password'].includes(hash)) {
                    this.activeTab = hash;
                }
            },

            switchTab(tab) {
                if (this.activeTab === tab) return;

                const wrap = this.$refs.panelsWrap;
                const refMap = {
                    biodata: this.$refs.panelBiodata,
                    email: this.$refs.panelEmail,
                    password: this.$refs.panelPassword,
                };
                const currentEl = refMap[this.activeTab];
                const nextEl = refMap[tab];

                if (wrap && currentEl && nextEl) {
                    const startHeight = currentEl.offsetHeight;
                    wrap.style.height = startHeight + 'px';
                    wrap.offsetHeight; // force reflow
                }

                this.activeTab = tab;
                history.replaceState(null, '', '#' + tab);

                this.$nextTick(() => {
                    if (wrap && nextEl) {
                        const targetHeight = nextEl.offsetHeight;
                        wrap.style.height = targetHeight + 'px';
                        clearTimeout(this._panelHeightTimer);
                        this._panelHeightTimer = setTimeout(() => {
                            wrap.style.height = 'auto';
                        }, 350);
                    }
                });
            },

            copyCurrentEmail() {
                if (!this.currentEmail) return;
                navigator.clipboard?.writeText(this.currentEmail).then(() => {
                    this.copiedEmail = true;
                    setTimeout(() => this.copiedEmail = false, 1600);
                });
            },

            clearPhoto() {
                this.$refs.photoInput.value = '';
                if (this.$refs.cameraInput) this.$refs.cameraInput.value = '';
                this.photoUrl = null;
                this.photoDataUrl = '';
                this.removePhoto = this.hasExistingPhoto;
                this.photoNote = this.hasExistingPhoto ? 'Foto akan dihapus saat profil disimpan.' : '';
            },

            async handleFileInputChange(e, source) {
                const file = e.target.files?.[0];
                if (!file) return;
                if (source === 'gallery' && this.$refs.cameraInput) {
                    this.$refs.cameraInput.value = '';
                } else if (source === 'camera' && this.$refs.photoInput) {
                    this.$refs.photoInput.value = '';
                }
                await this.processPhoto(file);
            },

            handleDrop(e) {
                this.isDragging = false;
                if (e.dataTransfer?.files?.length) {
                    this.processPhoto(e.dataTransfer.files[0]);
                }
            },

            async handlePhotoChange(e) {
                const file = e.target.files?.[0];
                if (file) await this.processPhoto(file);
            },

            async openCamera() {
                this.cameraError = '';
                const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent || '');
                if (isMobile && this.$refs.cameraInput) {
                    this.$refs.cameraInput.click();
                    return;
                }
                if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                    try {
                        this.cameraStream = window.acquireRealDeviceCameraStream
                            ? await window.acquireRealDeviceCameraStream('user')
                            : await navigator.mediaDevices.getUserMedia({
                                video: { facingMode: 'user' },
                                audio: false
                            });
                        this.cameraModalOpen = true;
                        this.$nextTick(() => {
                            if (this.$refs.cameraVideo) {
                                this.$refs.cameraVideo.srcObject = this.cameraStream;
                                const p = this.$refs.cameraVideo.play?.();
                                if (p && typeof p.catch === 'function') p.catch(() => {});
                            }
                        });
                        return;
                    } catch (err) {
                        this.cameraError = 'Tidak dapat mengakses kamera secara langsung. Silakan izinkan akses kamera atau pilih lewat kamera perangkat.';
                        this.cameraModalOpen = true;
                    }
                } else if (this.$refs.cameraInput) {
                    this.$refs.cameraInput.click();
                }
            },

            closeCamera() {
                if (this.cameraStream) {
                    this.cameraStream.getTracks().forEach((t) => t.stop());
                    this.cameraStream = null;
                }
                if (this.$refs.cameraVideo) {
                    this.$refs.cameraVideo.srcObject = null;
                }
                this.cameraModalOpen = false;
            },

            captureFromCamera() {
                const video = this.$refs.cameraVideo;
                if (!video || !video.videoWidth || !video.videoHeight) {
                    this.photoNote = 'Kamera sedang bersiap, coba jepret sesaat lagi.';
                    return;
                }

                let w = video.videoWidth;
                let h = video.videoHeight;
                const maxDim = 1024;
                if (w > maxDim || h > maxDim) {
                    if (w >= h) {
                        h = Math.round((h * maxDim) / w);
                        w = maxDim;
                    } else {
                        w = Math.round((w * maxDim) / h);
                        h = maxDim;
                    }
                }

                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                if (!ctx) return;

                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
                this.photoDataUrl = dataUrl;
                this.photoUrl = dataUrl;
                this.removePhoto = false;
                this.photoNote = '';

                canvas.toBlob((blob) => {
                    this.closeCamera();
                    if (!blob) return;
                    const capturedFile = new File([blob], 'kamera-profil.jpg', {
                        type: 'image/jpeg',
                        lastModified: Date.now()
                    });
                    try {
                        const dt = new DataTransfer();
                        dt.items.add(capturedFile);
                        this.$refs.photoInput.files = dt.files;
                    } catch (err) {}
                }, 'image/jpeg', 0.85);
            },

            async processPhoto(file) {
                const isImageMime = file.type && file.type.toLowerCase().startsWith('image/');
                const extOk = /\.(jpe?g|png|webp|heic|heif)$/i.test(file.name || '');
                if (!isImageMime && !extOk) {
                    alert('Format foto harus berupa gambar (JPG, PNG, atau WebP).');
                    this.$refs.photoInput.value = '';
                    return;
                }
                if (file.size > 20 * 1024 * 1024) {
                    alert('Ukuran file foto terlalu besar (maksimal 20 MB).');
                    this.$refs.photoInput.value = '';
                    return;
                }

                this.isCompressingPhoto = true;
                this.photoNote = 'Memproses foto...';

                const result = await compressProfilePhotoWithDataUrl(file);
                const processed = result.file;
                if (processed.size > 5 * 1024 * 1024) {
                    alert('Ukuran foto setelah diproses melebihi 5 MB.');
                    this.$refs.photoInput.value = '';
                    this.isCompressingPhoto = false;
                    this.photoNote = '';
                    return;
                }

                try {
                    const dt = new DataTransfer();
                    dt.items.add(processed);
                    this.$refs.photoInput.files = dt.files;
                } catch (err) {}

                this.photoDataUrl = result.dataUrl || '';
                if (this.photoDataUrl && this.$refs.cameraInput) {
                    this.$refs.cameraInput.value = '';
                }
                this.photoUrl = result.dataUrl || URL.createObjectURL(processed);
                this.removePhoto = false;
                this.isCompressingPhoto = false;
                this.photoNote = '';
            }
        }"
        @keydown.escape.window="closeCamera()"
        class="min-h-screen bg-gray-50 py-6 sm:py-8"
    >
        <div class="max-w-3xl mx-auto px-4 sm:px-6 space-y-6">

            
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Edit Profil</h1>
                    <p class="text-sm text-gray-500 mt-0.5">
                        Perbarui foto, data pribadi, email, dan keamanan password akun Anda.
                    </p>
                </div>

                <a href="<?php echo e(route('profile.show')); ?>"
                   class="shrink-0 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-white border border-gray-200 hover:border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-xl transition shadow-xs">
                    <span class="material-symbols-rounded" style="font-size:18px;">visibility</span>
                    <span>Lihat Profil</span>
                </a>
            </div>

            
            <?php
                $statusMsg = match (session('status')) {
                    'profile-created', 'profile-updated' => 'Profil berhasil disimpan.',
                    'Email berhasil diverifikasi dan diperbarui.' => 'Email berhasil diverifikasi dan diperbarui.',
                    'Password berhasil diperbarui.' => 'Password berhasil diperbarui.',
                    default => null,
                };
            ?>
            <?php if($statusMsg): ?>
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 text-emerald-800 text-sm font-medium">
                        <span class="material-symbols-rounded text-emerald-600" style="font-size:20px;">check_circle</span>
                        <span><?php echo e($statusMsg); ?></span>
                    </div>
                    <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-800">
                        <span class="material-symbols-rounded" style="font-size:18px;">close</span>
                    </button>
                </div>
            <?php endif; ?>

            
            <?php if($errors->any()): ?>
                <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4">
                    <p class="text-sm font-semibold text-red-700 mb-1">Periksa kembali input Anda:</p>
                    <ul class="list-disc pl-5 text-xs text-red-600 space-y-0.5">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            
            <div class="tsth-tab-bar bg-white rounded-2xl border border-gray-200 shadow-xs">
                <span
                    class="tsth-tab-indicator"
                    :style="'transform: translateX(' + ({ biodata: 0, email: 100, password: 200 }[activeTab] ?? 0) + '%)'"
                ></span>
                <button
                    type="button"
                    @click="switchTab('biodata')"
                    :class="activeTab === 'biodata' ? 'is-active' : 'text-gray-600 hover:text-gray-900'"
                    class="tsth-tab-pill py-2.5 px-3 rounded-xl text-xs sm:text-sm font-semibold inline-flex items-center justify-center"
                >
                    Data Pribadi
                </button>
                <button
                    type="button"
                    @click="switchTab('email')"
                    :class="activeTab === 'email' ? 'is-active' : 'text-gray-600 hover:text-gray-900'"
                    class="tsth-tab-pill py-2.5 px-3 rounded-xl text-xs sm:text-sm font-semibold inline-flex items-center justify-center"
                >
                    Ubah Email
                </button>
                <button
                    type="button"
                    @click="switchTab('password')"
                    :class="activeTab === 'password' ? 'is-active' : 'text-gray-600 hover:text-gray-900'"
                    class="tsth-tab-pill py-2.5 px-3 rounded-xl text-xs sm:text-sm font-semibold inline-flex items-center justify-center"
                >
                    Ubah Password
                </button>
            </div>

            <div x-ref="panelsWrap" class="tsth-panels-wrap">
            
            <form
                x-ref="panelBiodata"
                x-show="activeTab === 'biodata'"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200 absolute inset-x-0 top-0 pointer-events-none"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-1"
                method="POST"
                action="<?php echo e(route('profile.update')); ?>"
                enctype="multipart/form-data"
                @submit="isSavingProfile = true"
                class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden"
            >
                <?php echo csrf_field(); ?>
                <input type="hidden" name="remove_profile_photo" :value="removePhoto ? '1' : '0'">
                <input type="hidden" name="profile_photo_data" :value="photoDataUrl">

                
                <div
                    class="tsth-edit-hero px-6 py-6 text-white transition"
                    @dragover.prevent="isDragging = true"
                    @dragleave.prevent="isDragging = false"
                    @drop.prevent="handleDrop($event)"
                >
                    <div class="relative z-10 flex flex-col sm:flex-row items-center gap-5">
                        <div
                            @click="$refs.photoInput.click()"
                            class="tsth-avatar-drop w-24 h-24 rounded-full overflow-hidden bg-white/10 border-4 cursor-pointer shrink-0 flex items-center justify-center"
                            :class="isDragging ? 'border-emerald-300 scale-105' : 'border-white/25'"
                            title="Klik atau seret foto ke sini"
                        >
                            <template x-if="photoUrl">
                                <img :src="photoUrl" alt="Foto Profil" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoUrl">
                                <span class="text-2xl font-bold text-white/90">
                                    <?php echo e(strtoupper(substr($user->name ?? 'U', 0, 1))); ?>

                                </span>
                            </template>
                            <span class="tsth-avatar-cam absolute inset-0 bg-black/45 flex items-center justify-center text-white">
                                <span class="material-symbols-rounded" style="font-size:24px;">photo_camera</span>
                            </span>
                        </div>

                        <div class="text-center sm:text-left flex-1">
                            <h2 class="text-base font-bold">Foto Profil</h2>
                            <p class="text-xs text-emerald-100/85 mt-0.5">
                                Pilih dari galeri, seret gambar, atau ambil langsung dari kamera (JPG, PNG, WebP, maks. 5 MB).
                            </p>

                            <div class="mt-3 flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                <label
                                    for="profile_photo"
                                    class="cursor-pointer inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-white text-emerald-900 hover:bg-emerald-50 text-xs font-semibold rounded-lg transition shadow-xs"
                                >
                                    <span class="material-symbols-rounded" style="font-size:16px;">photo_library</span>
                                    <span x-text="photoUrl ? 'Ganti Foto' : 'Pilih Foto'"></span>
                                </label>

                                <button
                                    type="button"
                                    @click="openCamera()"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-emerald-500/25 hover:bg-emerald-500/40 border border-emerald-300/35 text-white text-xs font-semibold rounded-lg transition"
                                >
                                    <span class="material-symbols-rounded" style="font-size:16px;">photo_camera</span>
                                    <span>Ambil Foto</span>
                                </button>

                                <button
                                    type="button"
                                    x-show="photoUrl"
                                    x-cloak
                                    @click="clearPhoto()"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-500/20 hover:bg-red-500/30 border border-red-300/30 text-white text-xs font-medium rounded-lg transition"
                                >
                                    <span class="material-symbols-rounded" style="font-size:15px;">delete</span>
                                    <span>Hapus Foto</span>
                                </button>
                            </div>

                            <input
                                x-ref="photoInput"
                                type="file"
                                id="profile_photo"
                                name="profile_photo"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="hidden"
                                @change="handleFileInputChange($event, 'gallery')"
                            >

                            <input
                                x-ref="cameraInput"
                                type="file"
                                id="profile_camera_input"
                                name="profile_photo_camera"
                                accept="image/*"
                                capture="user"
                                class="hidden"
                                @change="handleFileInputChange($event, 'camera')"
                            >

                            <p x-show="photoNote" x-cloak class="text-xs text-emerald-200 mt-2 font-medium" x-text="photoNote"></p>
                            <?php $__errorArgs = ['profile_photo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-200 mt-1.5 font-medium"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>

                
                <div class="px-6 py-6 space-y-5">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-gray-500">
                        Data Pribadi
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Nama Lengkap
                            </label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="<?php echo e(old('name', $user->name)); ?>"
                                class="tsth-field-input <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                required
                            >
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1.5">
                                No. Telepon
                            </label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="<?php echo e(old('phone', $user->phone)); ?>"
                                placeholder="Contoh: 08123456789"
                                class="tsth-field-input <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            >
                            <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Tanggal Lahir
                            </label>
                            <input
                                type="date"
                                id="birth_date"
                                name="birth_date"
                                value="<?php echo e(old('birth_date', $user->birth_date ? \Illuminate\Support\Carbon::parse($user->birth_date)->format('Y-m-d') : '')); ?>"
                                class="tsth-field-input <?php $__errorArgs = ['birth_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            >
                            <?php $__errorArgs = ['birth_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="join_date" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Tanggal Masuk
                            </label>
                            <input
                                type="date"
                                id="join_date"
                                name="join_date"
                                value="<?php echo e(old('join_date', $user->join_date ? \Illuminate\Support\Carbon::parse($user->join_date)->format('Y-m-d') : '')); ?>"
                                class="tsth-field-input <?php $__errorArgs = ['join_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            >
                            <?php $__errorArgs = ['join_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div>
                            <label for="asal" class="block text-sm font-medium text-gray-700 mb-1.5">
                                Alamat
                            </label>
                            <input
                                type="text"
                                id="asal"
                                name="asal"
                                value="<?php echo e(old('asal', $user->asal)); ?>"
                                placeholder="Contoh: Jl. Merpati No. 01"
                                class="tsth-field-input <?php $__errorArgs = ['asal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            >
                            <?php $__errorArgs = ['asal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </div>

                
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center justify-between gap-3">
                    <a href="<?php echo e(route('profile.show')); ?>"
                       class="inline-flex items-center justify-center px-4 py-2.5 bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 text-sm font-medium rounded-xl transition">
                        Kembali
                    </a>

                    <button
                        type="submit"
                        :disabled="isCompressingPhoto || isSavingProfile"
                        class="tsth-btn-green inline-flex items-center gap-2 px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 disabled:opacity-60 text-white text-sm font-semibold rounded-xl transition shadow-sm"
                    >
                        <span x-text="isCompressingPhoto ? 'Memproses Foto...' : (isSavingProfile ? 'Menyimpan...' : 'Simpan Profil')"></span>
                    </button>
                </div>
            </form>

            
            <div
                x-ref="panelEmail"
                x-show="activeTab === 'email'"
                x-cloak
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200 absolute inset-x-0 top-0 pointer-events-none"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-1"
                class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden"
            >
                <div class="px-6 py-6 space-y-5">
                    <div>
                        <h2 class="text-base font-bold text-gray-800">Pengaturan Email</h2>
                        <p class="text-sm text-gray-500 mt-0.5">
                            Ubah alamat email akun melalui verifikasi kode OTP.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Saat Ini</label>
                        <div class="flex items-center gap-2">
                            <input
                                type="email"
                                value="<?php echo e($user->email); ?>"
                                readonly
                                class="tsth-field-input bg-gray-100 text-gray-600 cursor-not-allowed"
                            >
                            <?php if($user->email): ?>
                                <button
                                    type="button"
                                    @click="copyCurrentEmail()"
                                    class="shrink-0 px-3.5 py-2.5 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-medium text-gray-700 inline-flex items-center transition"
                                >
                                    <span x-text="copiedEmail ? 'Tersalin' : 'Salin'"></span>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <form method="POST" action="<?php echo e(route('profile.email-otp.send')); ?>" @submit="isSendingEmailOtp = true" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        <div>
                            <label for="new_email" class="block text-sm font-medium text-gray-700 mb-1.5">Email Baru</label>
                            <input
                                type="email"
                                id="new_email"
                                name="email"
                                value="<?php echo e(old('email')); ?>"
                                placeholder="Masukkan alamat email baru"
                                maxlength="255"
                                required
                                class="tsth-field-input <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                            >
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="text-xs text-red-600 mt-1"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <button
                            type="submit"
                            :disabled="isSendingEmailOtp"
                            class="tsth-btn-green inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 disabled:opacity-60 text-white text-sm font-semibold rounded-xl transition shadow-sm"
                        >
                            <span x-text="isSendingEmailOtp ? 'Mengirim...' : 'Kirim Kode OTP'"></span>
                        </button>
                    </form>
                </div>
            </div>

            
            <div
                x-ref="panelPassword"
                x-show="activeTab === 'password'"
                x-cloak
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-200 absolute inset-x-0 top-0 pointer-events-none"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-1"
                class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden"
            >
                <div class="px-6 py-6 space-y-5">
                    <div>
                        <h2 class="text-base font-bold text-gray-800">Pengaturan Password</h2>
                        <p class="text-sm text-gray-500 mt-0.5">
                            Ubah password akun melalui verifikasi kode OTP yang dikirim ke email Anda.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Akun</label>
                        <input
                            type="email"
                            value="<?php echo e($user->email ?: 'Email belum terdaftar'); ?>"
                            readonly
                            class="tsth-field-input bg-gray-100 text-gray-600 cursor-not-allowed"
                        >
                    </div>

                    <form method="POST" action="<?php echo e(route('profile.password-otp.send')); ?>" @submit="isSendingPasswordOtp = true">
                        <?php echo csrf_field(); ?>
                        <?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-xs text-red-600 mb-3"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        <button
                            type="submit"
                            :disabled="isSendingPasswordOtp || <?php echo e(blank($user->email) ? 'true' : 'false'); ?>"
                            class="tsth-btn-green inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 disabled:opacity-60 text-white text-sm font-semibold rounded-xl transition shadow-sm"
                        >
                            <span x-text="isSendingPasswordOtp ? 'Mengirim...' : 'Kirim OTP untuk Ubah Password'"></span>
                        </button>
                    </form>
                </div>
            </div>
            </div>

        </div>

        
        <div
            x-show="cameraModalOpen"
            x-cloak
            x-transition.opacity
            @click.self="closeCamera()"
            class="fixed inset-0 z-50 bg-black/80 backdrop-blur-xs flex items-center justify-center p-4"
        >
            <div class="bg-white rounded-2xl overflow-hidden shadow-2xl max-w-md w-full">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-800">Ambil Foto Profil</h3>
                    <button type="button" @click="closeCamera()" class="p-1 text-gray-500 hover:text-gray-800 rounded-lg hover:bg-gray-100 transition">
                        <span class="material-symbols-rounded" style="font-size:20px;">close</span>
                    </button>
                </div>
                <div class="bg-black flex items-center justify-center">
                    <template x-if="!cameraError">
                        <video x-ref="cameraVideo" autoplay playsinline muted class="w-full max-h-[60vh] object-cover"></video>
                    </template>
                    <template x-if="cameraError">
                        <div class="p-6 text-center text-white text-sm space-y-3">
                            <p x-text="cameraError"></p>
                            <label
                                for="profile_camera_input"
                                @click="closeCamera()"
                                class="cursor-pointer inline-flex items-center gap-1.5 px-4 py-2 bg-white text-gray-800 font-semibold rounded-xl text-xs"
                            >
                                <span class="material-symbols-rounded" style="font-size:16px;">photo_camera</span>
                                <span>Buka Kamera Perangkat</span>
                            </label>
                        </div>
                    </template>
                </div>
                <div class="px-4 py-3.5 bg-gray-50 border-t border-gray-100 flex items-center justify-end gap-2">
                    <button
                        type="button"
                        @click="closeCamera()"
                        class="px-4 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-100 rounded-xl transition"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        @click="captureFromCamera()"
                        class="tsth-btn-green inline-flex items-center gap-1.5 px-4 py-2 text-xs sm:text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded-xl transition"
                    >
                        <span class="material-symbols-rounded" style="font-size:18px;">photo_camera</span>
                        <span>Jepret Foto</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    function compressProfilePhotoWithDataUrl(file) {
        const TARGET_BYTES = 1400 * 1024;
        const MAX_DIM = 1024;

        return new Promise((resolve) => {
            if (!file) {
                resolve({ file: file, dataUrl: '' });
                return;
            }

            const img = new Image();
            const objUrl = URL.createObjectURL(file);

            img.onload = function () {
                URL.revokeObjectURL(objUrl);

                let width = img.naturalWidth || img.width;
                let height = img.naturalHeight || img.height;
                if (width > MAX_DIM || height > MAX_DIM) {
                    if (width >= height) {
                        height = Math.round((height * MAX_DIM) / width);
                        width = MAX_DIM;
                    } else {
                        width = Math.round((width * MAX_DIM) / height);
                        height = MAX_DIM;
                    }
                }

                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');
                if (!ctx) {
                    resolve({ file: file, dataUrl: '' });
                    return;
                }

                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, width, height);
                ctx.drawImage(img, 0, 0, width, height);

                const qualities = [0.85, 0.72, 0.58];
                let idx = 0;

                function encodeStep() {
                    const q = qualities[idx];
                    canvas.toBlob(function (blob) {
                        if (!blob) {
                            resolve({ file: file, dataUrl: '' });
                            return;
                        }
                        if (blob.size <= TARGET_BYTES || idx >= qualities.length - 1) {
                            const base = (file.name || 'profile').replace(/\.[^.]+$/, '');
                            const nextFile = new File([blob], base + '.jpg', {
                                type: 'image/jpeg',
                                lastModified: Date.now(),
                            });
                            const dataUrl = canvas.toDataURL('image/jpeg', q);
                            const finalFile = (file.size <= TARGET_BYTES && file.type === 'image/jpeg') ? file : nextFile;
                            resolve({ file: finalFile, dataUrl: dataUrl });
                            return;
                        }
                        idx++;
                        encodeStep();
                    }, 'image/jpeg', q);
                }

                encodeStep();
            };

            img.onerror = function () {
                URL.revokeObjectURL(objUrl);
                resolve({ file: file, dataUrl: '' });
            };

            img.src = objUrl;
        });
    }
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
<?php /**PATH D:\Semester 7\Magang\TSTH2_PART2\logbook\resources\views/profile/edit.blade.php ENDPATH**/ ?>