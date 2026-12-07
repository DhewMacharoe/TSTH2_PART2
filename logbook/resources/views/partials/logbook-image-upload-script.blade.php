<script>
(function () {
    const MAX_PHOTOS = 5;
    const MAX_RAW_BYTES = 10 * 1024 * 1024;       // 10 MB per foto sebelum dikompres
    const TARGET_UPLOAD_BYTES = 1400 * 1024;      // ~1.4 MB per foto agar aman di limit PHP 2M/8M
    const MAX_DIMENSION = 1920;

    let selectedDocFiles = [];
    let docPreviewUrls = [];
    let docCompressionPending = 0;

    function isSupportedImageFile(file) {
        if (!file) return false;
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/pjpeg', 'image/png', 'image/webp'];
        if (file.type && allowedTypes.includes(file.type.toLowerCase())) {
            return true;
        }
        return /\.(jpe?g|png|webp)$/i.test(file.name || '');
    }

    function compressImageIfNeeded(file) {
        return new Promise((resolve) => {
            if (file.size <= TARGET_UPLOAD_BYTES) {
                resolve(file);
                return;
            }

            const img = new Image();
            const objectUrl = URL.createObjectURL(file);

            img.onload = function () {
                URL.revokeObjectURL(objectUrl);

                let width = img.naturalWidth || img.width;
                let height = img.naturalHeight || img.height;

                if (width > MAX_DIMENSION || height > MAX_DIMENSION) {
                    if (width >= height) {
                        height = Math.round((height * MAX_DIMENSION) / width);
                        width = MAX_DIMENSION;
                    } else {
                        width = Math.round((width * MAX_DIMENSION) / height);
                        height = MAX_DIMENSION;
                    }
                }

                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');
                if (!ctx) {
                    resolve(file);
                    return;
                }

                // Isi background putih jika source PNG/WebP transparan lalu encode ke JPEG
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, width, height);
                ctx.drawImage(img, 0, 0, width, height);

                const qualities = [0.84, 0.70, 0.56, 0.44];
                let attempt = 0;

                function tryEncode() {
                    const q = qualities[attempt];
                    canvas.toBlob(function (blob) {
                        if (!blob) {
                            resolve(file);
                            return;
                        }
                        if (blob.size <= TARGET_UPLOAD_BYTES || attempt >= qualities.length - 1) {
                            const baseName = (file.name || 'dokumentasi').replace(/\.[^.]+$/, '');
                            const compressed = new File([blob], baseName + '.jpg', {
                                type: 'image/jpeg',
                                lastModified: Date.now(),
                            });
                            resolve(compressed.size < file.size ? compressed : file);
                            return;
                        }
                        attempt++;
                        tryEncode();
                    }, 'image/jpeg', q);
                }

                tryEncode();
            };

            img.onerror = function () {
                URL.revokeObjectURL(objectUrl);
                resolve(file);
            };

            img.src = objectUrl;
        });
    }

    function syncDocFileInput() {
        const input = document.getElementById('doc_image_input');
        if (!input) return;

        try {
            const dt = new DataTransfer();
            selectedDocFiles.forEach((file) => dt.items.add(file));
            input.files = dt.files;
        } catch (err) {
            console.warn('DataTransfer sync fallback:', err);
        }
    }

    function renderDocPreviews() {
        const grid = document.getElementById('doc_preview_grid');
        const placeholder = document.getElementById('doc_upload_placeholder');
        const fileName = document.getElementById('doc_file_name');
        const removeBtn = document.getElementById('doc_remove_btn');
        const removeInput = document.getElementById('remove_documentation_image');

        if (!grid) return;

        docPreviewUrls.forEach((url) => URL.revokeObjectURL(url));
        docPreviewUrls = [];
        grid.querySelectorAll('.new-doc-card').forEach((el) => el.remove());

        selectedDocFiles.forEach((file, index) => {
            const div = document.createElement('div');
            div.className = 'relative rounded-lg overflow-hidden border border-gray-200 bg-gray-50 h-28 sm:h-32 flex items-center justify-center doc-preview-card new-doc-card';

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
                window.removeSingleDocFile(index);
            });

            div.appendChild(img);
            div.appendChild(removeOneBtn);
            grid.appendChild(div);
        });

        const existingCount = grid.querySelectorAll('.existing-doc-card').length;
        const totalCount = existingCount + selectedDocFiles.length;

        if (totalCount > 0 || docCompressionPending > 0) {
            grid.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');

            if (fileName) {
                if (docCompressionPending > 0) {
                    fileName.textContent = '⏳ Memproses & mengompres ' + docCompressionPending + ' foto...';
                } else if (selectedDocFiles.length > 0 && existingCount > 0) {
                    fileName.textContent = '📎 ' + existingCount + ' tersimpan, ' + selectedDocFiles.length + ' baru dipilih';
                } else if (selectedDocFiles.length > 0) {
                    fileName.textContent = '📎 ' + selectedDocFiles.length + ' foto dipilih';
                } else {
                    fileName.textContent = '📎 ' + existingCount + ' foto tersimpan';
                }
                fileName.classList.remove('hidden');
            }
            if (removeBtn) removeBtn.classList.remove('hidden');
            if (removeInput) removeInput.value = '0';
        } else {
            grid.classList.add('hidden');
            if (placeholder) placeholder.classList.remove('hidden');
            if (fileName) fileName.classList.add('hidden');
            if (removeBtn) removeBtn.classList.add('hidden');
            if (removeInput) removeInput.value = '1';
        }
    }

    async function appendDocFiles(files) {
        if (!files || files.length === 0) return;

        const incoming = Array.from(files);
        let hasInvalid = false;
        let exceededMaxCount = false;

        const grid = document.getElementById('doc_preview_grid');
        const existingCount = grid ? grid.querySelectorAll('.existing-doc-card').length : 0;

        const acceptedRaw = [];
        for (const file of incoming) {
            if (!isSupportedImageFile(file) || file.size > MAX_RAW_BYTES) {
                hasInvalid = true;
                continue;
            }
            if (existingCount + selectedDocFiles.length + acceptedRaw.length >= MAX_PHOTOS) {
                exceededMaxCount = true;
                break;
            }
            acceptedRaw.push(file);
        }

        if (acceptedRaw.length > 0) {
            docCompressionPending += acceptedRaw.length;
            renderDocPreviews();

            for (const rawFile of acceptedRaw) {
                const processed = await compressImageIfNeeded(rawFile);
                const isDuplicate = selectedDocFiles.some(
                    (f) => f.name === processed.name && f.size === processed.size && f.lastModified === processed.lastModified
                );
                if (!isDuplicate) {
                    selectedDocFiles.push(processed);
                }
                docCompressionPending = Math.max(0, docCompressionPending - 1);
            }

            syncDocFileInput();
            renderDocPreviews();
        }

        if (hasInvalid) {
            alert('Pastikan file foto berupa JPG, PNG, atau WebP dan ukuran maks. 10 MB.');
        } else if (exceededMaxCount) {
            alert('Maksimal ' + MAX_PHOTOS + ' foto dokumentasi per logbook.');
        }
    }

    window.removeExistingDocPhoto = function (btn) {
        const card = btn ? btn.closest('.existing-doc-card') : null;
        if (card) {
            card.remove();
        }
        renderDocPreviews();
    };

    window.removeSingleDocFile = function (index) {
        selectedDocFiles.splice(index, 1);
        syncDocFileInput();
        renderDocPreviews();
    };

    window.removeDocPhotos = function () {
        selectedDocFiles = [];
        const imgInput = document.getElementById('doc_image_input');
        const camInput = document.getElementById('doc_camera_input');
        if (imgInput) imgInput.value = '';
        if (camInput) camInput.value = '';

        const grid = document.getElementById('doc_preview_grid');
        if (grid) {
            grid.querySelectorAll('.existing-doc-card').forEach((el) => el.remove());
        }

        renderDocPreviews();
    };

    const docImageInput = document.getElementById('doc_image_input');
    if (docImageInput) {
        docImageInput.addEventListener('change', function (e) {
            if (e.target.files && e.target.files.length > 0) {
                appendDocFiles(e.target.files);
            } else {
                syncDocFileInput();
            }
        });

        const form = docImageInput.closest('form');
        if (form) {
            form.addEventListener('submit', function (e) {
                if (docCompressionPending > 0) {
                    e.preventDefault();
                    const waitTimer = setInterval(function () {
                        if (docCompressionPending === 0) {
                            clearInterval(waitTimer);
                            syncDocFileInput();
                            form.submit();
                        }
                    }, 100);
                    return;
                }
                syncDocFileInput();
            });
        }
    }

    const docCameraInput = document.getElementById('doc_camera_input');
    if (docCameraInput) {
        docCameraInput.addEventListener('change', function (e) {
            if (e.target.files && e.target.files.length > 0) {
                appendDocFiles(e.target.files);
                e.target.value = '';
            }
        });
    }
})();
</script>
