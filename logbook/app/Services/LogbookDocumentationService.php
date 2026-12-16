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
            'documentation_images_data.max' => 'Maksimal 5 foto dokumentasi per logbook.',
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
     * Pastikan kolom dokumentasi, nullable progress/task_id, dan kompatibilitas
     * lintas-database (mysql vs mysql_auth) tersedia pada tabel logbooks.
     */
    public function ensureLogbookSchemaReady(): void
    {
        try {
            $schema = \Illuminate\Support\Facades\Schema::connection('mysql');
            $db = \Illuminate\Support\Facades\DB::connection('mysql');
            if (!$schema->hasTable('logbooks')) {
                return;
            }

            $mainDb = (string) config('database.connections.mysql.database');
            $authDb = (string) config('database.connections.mysql_auth.database');
            $isSplitAuthDb = ($mainDb !== '' && $authDb !== '' && $mainDb !== $authDb) || !$schema->hasTable('users');

            // Jika users dipindahkan ke DB terpusat (tsthid_auth), hapus FK user lama di logbooks
            // agar INSERT logbook untuk user dari mysql_auth tidak gagal (SQL error 1452).
            if ($isSplitAuthDb && $db->getDriverName() !== 'sqlite') {
                foreach (['logbooks_user_id_foreign', 'logbooks_reviewed_by_foreign'] as $fkName) {
                    try {
                        $exists = $db->selectOne(
                            'SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_TYPE = ? AND CONSTRAINT_NAME = ?',
                            [$mainDb, 'logbooks', 'FOREIGN KEY', $fkName]
                        );
                        if ($exists) {
                            $db->statement("ALTER TABLE `logbooks` DROP FOREIGN KEY `{$fkName}`");
                        }
                    } catch (\Throwable $e) {
                    }
                }
            }

            $schema->table('logbooks', function (\Illuminate\Database\Schema\Blueprint $table) use ($schema) {
                if (!$schema->hasColumn('logbooks', 'logbook_type')) {
                    $table->string('logbook_type')->default('assigned');
                }
                if (!$schema->hasColumn('logbooks', 'documentation')) {
                    $table->text('documentation')->nullable();
                }
                if (!$schema->hasColumn('logbooks', 'documentation_image')) {
                    $table->string('documentation_image')->nullable();
                }
                if (!$schema->hasColumn('logbooks', 'documentation_link')) {
                    $table->string('documentation_link', 2048)->nullable();
                }
                if (!$schema->hasColumn('logbooks', 'documentation_images')) {
                    $table->json('documentation_images')->nullable();
                }
                if (!$schema->hasColumn('logbooks', 'documentation_links')) {
                    $table->json('documentation_links')->nullable();
                }
                if (!$schema->hasColumn('logbooks', 'next_plan')) {
                    $table->text('next_plan')->nullable();
                }
                if (!$schema->hasColumn('logbooks', 'reviewed_by')) {
                    $table->unsignedBigInteger('reviewed_by')->nullable();
                }
                if (!$schema->hasColumn('logbooks', 'reviewed_at')) {
                    $table->timestamp('reviewed_at')->nullable();
                }
                if (!$schema->hasColumn('logbooks', 'review_note')) {
                    $table->text('review_note')->nullable();
                }
            });

            try {
                $schema->table('logbooks', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->unsignedTinyInteger('progress')->nullable()->default(null)->change();
                    $table->unsignedBigInteger('task_id')->nullable()->change();
                });
            } catch (\Throwable $e) {
            }

            if ($db->getDriverName() !== 'sqlite') {
                try {
                    $dateCol = $db->selectOne("SHOW COLUMNS FROM `logbooks` LIKE 'date'");
                    if ($dateCol && stripos((string) ($dateCol->Type ?? ''), 'datetime') === false) {
                        $db->statement("ALTER TABLE `logbooks` MODIFY `date` DATETIME NOT NULL");
                    }
                } catch (\Throwable $e) {
                }

                try {
                    $statusCol = $db->selectOne("SHOW COLUMNS FROM `logbooks` LIKE 'status'");
                    $statusType = strtolower((string) ($statusCol->Type ?? ''));
                    if ($statusType !== '' && !str_contains($statusType, "'revision'")) {
                        $db->statement("ALTER TABLE `logbooks` MODIFY `status` ENUM('pending','revision','approved','reviewed') NOT NULL DEFAULT 'pending'");
                    }
                } catch (\Throwable $e) {
                }
            }
        } catch (\Throwable $e) {
        }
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
        $dataUrls = $request->input('documentation_images_data', []);
        if (!is_array($dataUrls)) {
            $dataUrls = [];
        }
        $dataUrls = array_values(array_filter($dataUrls, fn ($v) => is_string($v) && trim($v) !== ''));

        if (empty($files) && empty($dataUrls)) {
            return [];
        }

        Storage::disk('public')->makeDirectory('logbook-documentation');

        $storedPaths = [];

        if (!empty($files)) {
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

        foreach (array_slice($dataUrls, 0, 5) as $index => $dataUrl) {
            if (!preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,(.+)$/i', trim($dataUrl), $matches)) {
                continue;
            }

            $ext = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
            $binary = base64_decode(str_replace(' ', '+', $matches[2]), true);

            if ($binary === false || $binary === '') {
                continue;
            }

            if (strlen($binary) > 10 * 1024 * 1024) {
                throw ValidationException::withMessages([
                    "documentation_images.{$index}" => ['Ukuran foto ke-' . ($index + 1) . ' maksimal 10 MB.'],
                ]);
            }

            if (@getimagesizefromstring($binary) === false) {
                throw ValidationException::withMessages([
                    "documentation_images.{$index}" => ['Foto ke-' . ($index + 1) . ' harus berupa gambar yang valid.'],
                ]);
            }

            $path = 'logbook-documentation/' . \Illuminate\Support\Str::random(40) . '.' . $ext;
            $saved = Storage::disk('public')->put($path, $binary);
            if (!$saved) {
                throw ValidationException::withMessages([
                    "documentation_images.{$index}" => ['Foto ke-' . ($index + 1) . ' gagal disimpan ke folder storage server.'],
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
