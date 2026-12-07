<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LogbookDocumentationService
{
    /**
     * Pesan validasi berbahasa Indonesia untuk dokumentasi logbook.
     */
    public function validationMessages(): array
    {
        $phpLimit = ini_get('upload_max_filesize') ?: '2M';

        return [
            'documentation_images.max' => 'Maksimal 5 foto dokumentasi per logbook.',
            'documentation_images.*.uploaded' => "Foto dokumentasi gagal diunggah ke server (kemungkinan ukuran file melebihi batas PHP server {$phpLimit} atau unggahan terputus).",
            'documentation_images.*.image' => 'File dokumentasi harus berupa gambar yang valid.',
            'documentation_images.*.mimes' => 'Format foto dokumentasi harus JPG, JPEG, PNG, atau WebP.',
            'documentation_images.*.max' => 'Ukuran setiap foto dokumentasi maksimal 10 MB.',
            'documentation_image.uploaded' => "Foto dokumentasi gagal diunggah ke server (batas PHP {$phpLimit}).",
            'documentation_image.image' => 'File dokumentasi harus berupa gambar yang valid.',
            'documentation_image.mimes' => 'Format foto dokumentasi harus JPG, JPEG, PNG, atau WebP.',
            'documentation_image.max' => 'Ukuran foto dokumentasi maksimal 10 MB.',
        ];
    }

    /**
     * Periksa error upload PHP mentah sebelum Laravel Validator berjalan
     * agar pengguna mendapat pesan yang jelas bila upload gagal di level PHP/server.
     */
    public function assertNoRawUploadErrors(Request $request): void
    {
        $maxFiles = ini_get('upload_max_filesize') ?: '2M';
        $postMax = ini_get('post_max_size') ?: '8M';

        $contentLength = (int) $request->server('CONTENT_LENGTH', 0);
        $postMaxBytes = $this->parseIniSize($postMax);
        if ($contentLength > 0 && $postMaxBytes > 0 && $contentLength > $postMaxBytes && empty($request->allFiles()) && empty($request->post())) {
            throw ValidationException::withMessages([
                'documentation_images' => ["Total ukuran unggahan melebihi batas server ({$postMax}). Kurangi jumlah atau ukuran foto."],
            ]);
        }

        foreach (['documentation_images', 'documentation_image'] as $field) {
            if (!isset($_FILES[$field]['error'])) {
                continue;
            }

            $rawErrors = $_FILES[$field]['error'];
            if (!is_array($rawErrors)) {
                $rawErrors = [$rawErrors];
            }

            foreach ($rawErrors as $idx => $errCode) {
                $code = (int) $errCode;
                if ($code === UPLOAD_ERR_OK || $code === UPLOAD_ERR_NO_FILE) {
                    continue;
                }

                $num = ((int) $idx) + 1;
                $message = match ($code) {
                    UPLOAD_ERR_INI_SIZE => "Foto ke-{$num} melebihi batas upload PHP server ({$maxFiles}). Gunakan foto lebih kecil atau tunggu proses kompresi selesai sebelum mengirim.",
                    UPLOAD_ERR_FORM_SIZE => "Foto ke-{$num} melebihi batas ukuran form.",
                    UPLOAD_ERR_PARTIAL => "Foto ke-{$num} hanya terunggah sebagian. Silakan pilih ulang foto dan coba lagi.",
                    UPLOAD_ERR_NO_TMP_DIR => 'Direktori sementara (tmp) di server tidak ditemukan untuk menyimpan unggahan.',
                    UPLOAD_ERR_CANT_WRITE => 'Server gagal menulis file unggahan sementara ke disk (periksa izin upload_tmp_dir).',
                    UPLOAD_ERR_EXTENSION => 'Unggahan foto dihentikan oleh ekstensi PHP di server.',
                    default => "Foto ke-{$num} gagal diunggah (kode error PHP: {$code}).",
                };

                $targetKey = $field === 'documentation_images' ? "documentation_images.{$idx}" : 'documentation_image';

                throw ValidationException::withMessages([
                    $targetKey => [$message],
                ]);
            }
        }
    }

    /**
     * Kumpulkan dan simpan seluruh file gambar dokumentasi yang diunggah ke disk public.
     */
    public function storeUploadedImages(Request $request): array
    {
        $files = $this->extractUploadedFiles($request);
        if (empty($files)) {
            return [];
        }

        Storage::disk('public')->makeDirectory('logbook-documentation');

        $storedPaths = [];

        foreach ($files as $index => $file) {
            if (!$file instanceof UploadedFile) {
                continue;
            }

            if (!$file->isValid()) {
                throw ValidationException::withMessages([
                    "documentation_images.{$index}" => [
                        'Foto ke-' . ($index + 1) . ' gagal diunggah (kode error: ' . $file->getError() . ').',
                    ],
                ]);
            }

            try {
                $path = $file->store('logbook-documentation', 'public');
            } catch (\Throwable $e) {
                throw ValidationException::withMessages([
                    "documentation_images.{$index}" => [
                        'Foto ke-' . ($index + 1) . ' gagal disimpan ke storage server: ' . $e->getMessage(),
                    ],
                ]);
            }

            if (!$path) {
                throw ValidationException::withMessages([
                    "documentation_images.{$index}" => [
                        'Foto ke-' . ($index + 1) . ' gagal disimpan ke storage.',
                    ],
                ]);
            }

            $storedPaths[] = $path;
        }

        return $storedPaths;
    }

    /**
     * Normalisasi dan validasi daftar tautan dokumentasi.
     */
    public function normalizeAndValidateLinks(Request $request): array
    {
        $rawLinks = $request->input('documentation_links');
        if (!is_array($rawLinks) && $request->filled('documentation_link')) {
            $rawLinks = [$request->input('documentation_link')];
        }

        if (!is_array($rawLinks)) {
            return [];
        }

        $normalizedLinks = [];
        foreach ($rawLinks as $rawLink) {
            if (blank($rawLink)) {
                continue;
            }

            $norm = trim((string) $rawLink);
            if (!preg_match('~^(?:f|ht)tps?://~i', $norm)) {
                $norm = 'https://' . $norm;
            }

            if (!filter_var($norm, FILTER_VALIDATE_URL)) {
                throw ValidationException::withMessages([
                    'documentation_links' => ["Format tautan '{$rawLink}' tidak valid."],
                ]);
            }

            $normalizedLinks[] = $norm;
        }

        return array_values(array_unique($normalizedLinks));
    }

    /**
     * Ambil daftar UploadedFile dari field documentation_images[] atau documentation_image.
     */
    private function extractUploadedFiles(Request $request): array
    {
        $files = $request->file('documentation_images', []);
        if (!is_array($files)) {
            $files = $files ? [$files] : [];
        }

        $files = array_values(array_filter($files));

        if (empty($files) && $request->hasFile('documentation_image')) {
            $single = $request->file('documentation_image');
            if ($single) {
                $files = [$single];
            }
        }

        return $files;
    }

    private function parseIniSize(string $size): int
    {
        $size = trim($size);
        if ($size === '' || $size === '0') {
            return 0;
        }

        $unit = strtolower(substr($size, -1));
        $bytes = (int) $size;

        return match ($unit) {
            'g' => $bytes * 1024 * 1024 * 1024,
            'm' => $bytes * 1024 * 1024,
            'k' => $bytes * 1024,
            default => $bytes,
        };
    }
}
