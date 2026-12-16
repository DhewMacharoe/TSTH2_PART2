<script>
(function () {
    const MAX_PHOTOS = 5;
    const MAX_RAW_BYTES = 20 * 1024 * 1024;       // Maks 20 MB mentah dari kamera sebelum dikompres
    const MAX_FINAL_BYTES = 10 * 1024 * 1024;     // Maks 10 MB setelah kompresi
    const TARGET_UPLOAD_BYTES = 700 * 1024;       // ~700 KB per foto agar 5 foto aman di batas PHP 2M/8M
    const MAX_DIMENSION = 1280;

    let selectedDocEntries = [];
    let docPreviewUrls = [];
    let docCompressionPending = 0;

    function isSupportedImageFile(file) {
        if (!file) return false;
        if (file.type && file.type.toLowerCase().startsWith('image/')) {
            return true;
        }
        return /\.(jpe?g|png|webp|heic|heif)$/i.test(file.name || '');
    }

    function compressImageWithDataUrl(file) {
        return new Promise((resolve) => {
            let settled = false;
            const img = new Image();
            const objectUrl = URL.createObjectURL(file);

            function finish(result) {
                if (settled) return;
                settled = true;
                clearTimeout(timeoutId);
                try {
                    URL.revokeObjectURL(objectUrl);
                } catch (e) {
                }
                resolve(result);
            }

            const timeoutId = setTimeout(function () {
                finish({ file: file, dataUrl: '' });
            }, 10000);

            img.onload = function () {
                try {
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
                        finish({ file: file, dataUrl: '' });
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
                                finish({ file: file, dataUrl: '' });
                                return;
                            }
                            if (blob.size <= TARGET_UPLOAD_BYTES || attempt >= qualities.length - 1) {
                                const baseName = (file.name || 'dokumentasi').replace(/\.[^.]+$/, '');
                                const compressed = new File([blob], baseName + '.jpg', {
                                    type: 'image/jpeg',
                                    lastModified: Date.now(),
                                });
                                let dataUrl = '';
                                try {
                                    dataUrl = canvas.toDataURL('image/jpeg', q);
                                } catch (e) {
                                }
                                const finalFile = (file.size <= TARGET_UPLOAD_BYTES && file.type === 'image/jpeg') ? file : compressed;
                                finish({ file: finalFile, dataUrl: dataUrl });
                                return;
                            }
                            attempt++;
                            tryEncode();
                        }, 'image/jpeg', q);
                    }

                    tryEncode();
                } catch (err) {
                    finish({ file: file, dataUrl: '' });
                }
            };

            img.onerror = function () {
                finish({ file: file, dataUrl: '' });
            };

            img.src = objectUrl;
        });
    }

    function ensureDataUrlContainer(form) {
        if (!form) return null;
        let container = document.getElementById('doc_images_data_container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'doc_images_data_container';
            form.appendChild(container);
        }
        return container;
    }

    function syncDocFileInput() {
        const input = document.getElementById('doc_image_input');
        if (!input) return;

        let dtApplied = false;
        try {
            const dt = new DataTransfer();
            selectedDocEntries.forEach((entry) => dt.items.add(entry.file));
            input.files = dt.files;
            dtApplied = Boolean(input.files && input.files.length === selectedDocEntries.length);
        } catch (err) {
            console.warn('DataTransfer sync fallback:', err);
        }

        const form = input.closest('form');
        const container = ensureDataUrlContainer(form);
        if (container) {
            container.innerHTML = '';
            // Gunakan fallback base64 hanya jika DataTransfer gagal mengisi input file
            // agar payload POST tidak membengkak dua kali lipat.
            if (!dtApplied && selectedDocEntries.length > 0) {
                try {
                    input.value = '';
                } catch (err) {
                }
                selectedDocEntries.forEach((entry) => {
                    if (!entry.dataUrl) return;
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'documentation_images_data[]';
                    hidden.value = entry.dataUrl;
                    container.appendChild(hidden);
                });
            }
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

        selectedDocEntries.forEach((entry, index) => {
            const file = entry.file;
            const div = document.createElement('div');
            div.className = 'relative rounded-lg overflow-hidden border border-gray-200 bg-gray-50 h-28 sm:h-32 flex items-center justify-center doc-preview-card new-doc-card';

            const imgUrl = entry.dataUrl || URL.createObjectURL(file);
            if (!entry.dataUrl) docPreviewUrls.push(imgUrl);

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
        const totalCount = existingCount + selectedDocEntries.length;

        if (totalCount > 0 || docCompressionPending > 0) {
            grid.classList.remove('hidden');
            if (placeholder) placeholder.classList.add('hidden');

            if (fileName) {
                if (docCompressionPending > 0) {
                    fileName.textContent = '⏳ Memproses & mengompres ' + docCompressionPending + ' foto...';
                } else if (selectedDocEntries.length > 0 && existingCount > 0) {
                    fileName.textContent = '📎 ' + existingCount + ' tersimpan, ' + selectedDocEntries.length + ' baru dipilih';
                } else if (selectedDocEntries.length > 0) {
                    fileName.textContent = '📎 ' + selectedDocEntries.length + ' foto dipilih';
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
            if (existingCount + selectedDocEntries.length + acceptedRaw.length >= MAX_PHOTOS) {
                exceededMaxCount = true;
                break;
            }
            acceptedRaw.push(file);
        }

        if (acceptedRaw.length > 0) {
            docCompressionPending += acceptedRaw.length;
            renderDocPreviews();

            for (const rawFile of acceptedRaw) {
                try {
                    const entry = await compressImageWithDataUrl(rawFile);
                    if (entry.file.size > MAX_FINAL_BYTES) {
                        hasInvalid = true;
                    } else {
                        const isDuplicate = selectedDocEntries.some(
                            (item) => item.file.name === entry.file.name && item.file.size === entry.file.size && item.file.lastModified === entry.file.lastModified
                        );
                        if (!isDuplicate) {
                            selectedDocEntries.push(entry);
                        }
                    }
                } catch (err) {
                    hasInvalid = true;
                } finally {
                    docCompressionPending = Math.max(0, docCompressionPending - 1);
                }
            }

            syncDocFileInput();
            renderDocPreviews();
        }

        if (hasInvalid) {
            alert('Pastikan file foto berupa gambar valid (JPG, PNG, WebP) dengan ukuran aman.');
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
        selectedDocEntries.splice(index, 1);
        syncDocFileInput();
        renderDocPreviews();
    };

    window.removeDocPhotos = function () {
        selectedDocEntries = [];
        const imgInput = document.getElementById('doc_image_input');
        const camInput = document.getElementById('doc_camera_input');
        if (imgInput) imgInput.value = '';
        if (camInput) camInput.value = '';
        const dataContainer = document.getElementById('doc_images_data_container');
        if (dataContainer) dataContainer.innerHTML = '';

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
                    let elapsedMs = 0;
                    const waitTimer = setInterval(function () {
                        elapsedMs += 100;
                        if (docCompressionPending === 0 || elapsedMs >= 15000) {
                            clearInterval(waitTimer);
                            docCompressionPending = 0;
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

    let docCameraStream = null;
    let docCameraModal = null;
    let docCameraVideo = null;

    function ensureDocCameraModal() {
        if (docCameraModal) return;

        docCameraModal = document.createElement('div');
        docCameraModal.id = 'docCameraModal';
        docCameraModal.style.cssText = 'position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,0.8);display:none;align-items:center;justify-content:center;padding:1rem;';
        docCameraModal.innerHTML =
            '<div style="background:#ffffff;border-radius:1rem;overflow:hidden;max-width:28rem;width:100%;box-shadow:0 25px 50px -12px rgba(0,0,0,0.4);">' +
                '<div style="display:flex;align-items:center;justify-content:space-between;padding:0.75rem 1rem;border-bottom:1px solid #f3f4f6;">' +
                    '<h3 style="font-size:0.875rem;font-weight:600;color:#1f2937;margin:0;">Ambil Foto Dokumentasi</h3>' +
                    '<button type="button" id="docCamCloseBtn" style="padding:0.25rem 0.5rem;color:#6b7280;background:transparent;border:none;font-size:1.25rem;line-height:1;cursor:pointer;">&times;</button>' +
                '</div>' +
                '<div style="background:#000000;display:flex;align-items:center;justify-content:center;">' +
                    '<video id="docCamVideo" autoplay playsinline style="width:100%;max-height:60vh;object-fit:cover;display:block;"></video>' +
                '</div>' +
                '<div style="padding:0.875rem 1rem;background:#f9fafb;border-top:1px solid #f3f4f6;display:flex;justify-content:flex-end;gap:0.5rem;">' +
                    '<button type="button" id="docCamCancelBtn" style="padding:0.5rem 1rem;font-size:0.875rem;font-weight:500;color:#374151;background:#ffffff;border:1px solid #d1d5db;border-radius:0.75rem;cursor:pointer;">Batal</button>' +
                    '<button type="button" id="docCamCaptureBtn" style="padding:0.5rem 1rem;font-size:0.875rem;font-weight:600;color:#ffffff;background:#047857;border:none;border-radius:0.75rem;cursor:pointer;">Jepret Foto</button>' +
                '</div>' +
            '</div>';

        document.body.appendChild(docCameraModal);
        docCameraVideo = docCameraModal.querySelector('#docCamVideo');

        docCameraModal.addEventListener('click', function (e) {
            if (e.target === docCameraModal) closeDocCamera();
        });
        docCameraModal.querySelector('#docCamCloseBtn').addEventListener('click', closeDocCamera);
        docCameraModal.querySelector('#docCamCancelBtn').addEventListener('click', closeDocCamera);
        docCameraModal.querySelector('#docCamCaptureBtn').addEventListener('click', captureDocPhoto);
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && docCameraModal && docCameraModal.style.display === 'flex') {
                closeDocCamera();
            }
        });
    }

    function closeDocCamera() {
        if (docCameraStream) {
            docCameraStream.getTracks().forEach(function (t) { t.stop(); });
            docCameraStream = null;
        }
        if (docCameraVideo) {
            docCameraVideo.srcObject = null;
        }
        if (docCameraModal) {
            docCameraModal.style.display = 'none';
        }
    }

    function captureDocPhoto() {
        if (!docCameraVideo || !docCameraVideo.videoWidth || !docCameraVideo.videoHeight) return;

        const canvas = document.createElement('canvas');
        canvas.width = docCameraVideo.videoWidth;
        canvas.height = docCameraVideo.videoHeight;
        const ctx = canvas.getContext('2d');
        if (!ctx) return;

        ctx.drawImage(docCameraVideo, 0, 0, canvas.width, canvas.height);
        canvas.toBlob(function (blob) {
            if (!blob) return;
            const file = new File([blob], 'kamera-dokumentasi-' + Date.now() + '.jpg', {
                type: 'image/jpeg',
                lastModified: Date.now()
            });
            closeDocCamera();
            appendDocFiles([file]);
        }, 'image/jpeg', 0.9);
    }

    window.openDocCamera = async function () {
        const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent || '');
        if (isMobile && docCameraInput) {
            docCameraInput.click();
            return;
        }
        if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
            try {
                const stream = window.acquireRealDeviceCameraStream
                    ? await window.acquireRealDeviceCameraStream('environment')
                    : await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false });
                ensureDocCameraModal();
                docCameraStream = stream;
                docCameraModal.style.display = 'flex';
                if (docCameraVideo) {
                    docCameraVideo.srcObject = docCameraStream;
                }
                return;
            } catch (err) {
                if (docCameraInput) {
                    docCameraInput.click();
                    return;
                }
            }
        } else if (docCameraInput) {
            docCameraInput.click();
        }
    };

    document.querySelectorAll('button[onclick*="doc_camera_input"]').forEach(function (btn) {
        btn.setAttribute('onclick', 'openDocCamera()');
    });
})();
</script>
<?php /**PATH D:\Semester 7\Magang\TSTH2_PART2\logbook\resources\views/partials/logbook-image-upload-script.blade.php ENDPATH**/ ?>