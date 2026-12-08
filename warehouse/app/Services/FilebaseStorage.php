<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FilebaseStorage
{
    private const PREFIX = 'filebase:';

    /**
     * Ambil konfigurasi disk Filebase dari config/filesystems.php.
     */
    public static function config(): array
    {
        $cfg = config('filesystems.disks.filebase', []);

        return [
            'key' => trim((string) ($cfg['key'] ?? '')),
            'secret' => trim((string) ($cfg['secret'] ?? '')),
            'region' => trim((string) ($cfg['region'] ?: 'us-east-1')),
            'bucket' => trim((string) ($cfg['bucket'] ?? '')),
            'url' => trim((string) ($cfg['url'] ?? '')),
            'gateway_url' => trim((string) ($cfg['gateway_url'] ?: 'https://ipfs.filebase.io/ipfs')),
            'endpoint' => rtrim(trim((string) ($cfg['endpoint'] ?: 'https://s3.filebase.io')), '/'),
            'use_path_style_endpoint' => (bool) ($cfg['use_path_style_endpoint'] ?? true),
            'visibility' => strtolower(trim((string) ($cfg['visibility'] ?: 'private'))),
            'presigned_ttl' => max(60, min(604800, (int) ($cfg['presigned_ttl'] ?? 604800))),
        ];
    }

    /**
     * Cek apakah kredensial Filebase sudah dikonfigurasi.
     */
    public static function isConfigured(): bool
    {
        $cfg = self::config();

        return $cfg['key'] !== ''
            && $cfg['secret'] !== ''
            && $cfg['bucket'] !== ''
            && $cfg['endpoint'] !== '';
    }

    /**
     * Unggah UploadedFile langsung ke Filebase dan kembalikan referensi tersimpan.
     * Pada mode private (Free Tier), mengembalikan "filebase:<key>" agar URL akses
     * dapat dibuat sebagai presigned URL saat dirender.
     */
    public static function upload(UploadedFile $file, string $folder): string
    {
        if (!self::isConfigured()) {
            throw new \RuntimeException(
                'Konfigurasi Filebase belum lengkap. Pastikan FILEBASE_ACCESS_KEY_ID, FILEBASE_SECRET_ACCESS_KEY, dan FILEBASE_BUCKET sudah diisi di .env.'
            );
        }

        $realPath = $file->getRealPath();
        if (!$realPath || !is_readable($realPath)) {
            throw new \RuntimeException('File upload sementara tidak dapat dibaca.');
        }

        $cfg = self::config();
        $folder = trim($folder, '/');
        $key = ($folder !== '' ? $folder . '/' : '') . $file->hashName();
        $mimeType = $file->getMimeType() ?: $file->getClientMimeType() ?: 'application/octet-stream';
        $payloadHash = hash_file('sha256', $realPath);
        $fileSize = filesize($realPath);

        $signed = self::buildSignedRequest('PUT', $key, [
            'content-type' => $mimeType,
        ], $payloadHash);

        $handle = fopen($realPath, 'rb');
        if ($handle === false) {
            throw new \RuntimeException('Gagal membuka file untuk diunggah ke Filebase.');
        }

        try {
            $response = self::executeCurl(
                'PUT',
                $signed['url'],
                $signed['headers'],
                $handle,
                $fileSize !== false ? (int) $fileSize : null
            );
        } finally {
            if (is_resource($handle)) {
                fclose($handle);
            }
        }

        if ($response['status'] < 200 || $response['status'] >= 300) {
            throw new \RuntimeException(
                'Gagal mengunggah media ke Filebase (HTTP ' . $response['status'] . '): ' . trim($response['body'])
            );
        }

        $cid = trim((string) ($response['headers']['x-amz-meta-cid'] ?? ''));

        if ($cid !== '') {
            return self::buildPublicUrl($key, $cid, $cfg);
        }

        if ($cfg['visibility'] === 'public') {
            return self::buildPublicUrl($key, '', $cfg);
        }

        return self::PREFIX . $key;
    }

    /**
     * Hapus objek dari Filebase (atau disk public jika masih berupa path lokal lama).
     */
    public static function delete(?string $storedPath): bool
    {
        if (!$storedPath) {
            return false;
        }

        if (!self::isFilebaseReference($storedPath)) {
            if (Storage::disk('public')->exists($storedPath)) {
                return Storage::disk('public')->delete($storedPath);
            }
            return false;
        }

        if (!self::isConfigured()) {
            return false;
        }

        $key = self::extractKey($storedPath);
        if (!$key) {
            return false;
        }

        $signed = self::buildSignedRequest('DELETE', $key);
        $response = self::executeCurl('DELETE', $signed['url'], $signed['headers']);

        return $response['status'] >= 200 && $response['status'] < 300;
    }

    /**
     * Hasilkan URL media yang siap dirender di browser (presigned URL untuk bucket private).
     */
    public static function url(?string $storedPath, ?string $fallback = null): ?string
    {
        if (!$storedPath) {
            return $fallback;
        }

        $cfg = self::config();

        if (str_starts_with($storedPath, self::PREFIX)) {
            $key = ltrim(substr($storedPath, strlen(self::PREFIX)), '/');
            if ($key === '') {
                return $fallback;
            }

            if (!self::isConfigured()) {
                return $fallback ?? asset('storage/' . $key);
            }

            if ($cfg['visibility'] === 'public') {
                return self::buildPublicUrl($key, '', $cfg);
            }

            return self::buildPresignedGetUrl($key, $cfg['presigned_ttl'], null, $cfg);
        }

        if (self::isRemoteUrl($storedPath)) {
            if ($cfg['visibility'] !== 'public' && self::isConfigured()) {
                $key = self::extractKeyFromUrl($storedPath, $cfg);
                if ($key && !str_contains($storedPath, '/ipfs/')) {
                    return self::buildPresignedGetUrl($key, $cfg['presigned_ttl'], null, $cfg);
                }
            }

            return $storedPath;
        }

        return asset('storage/' . ltrim($storedPath, '/'));
    }

    /**
     * Konversi array path media menjadi array URL siap tampil.
     */
    public static function urls(array $paths): array
    {
        return array_values(array_map(fn ($p) => self::url($p), $paths));
    }

    /**
     * Cek apakah nilai path merupakan referensi Filebase (prefix filebase: atau URL http/https).
     */
    public static function isFilebaseReference(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        return str_starts_with($path, self::PREFIX) || self::isRemoteUrl($path);
    }

    /**
     * Cek apakah nilai path sudah berupa URL penuh (http/https).
     */
    public static function isRemoteUrl(?string $path): bool
    {
        if (!$path) {
            return false;
        }

        return str_starts_with($path, 'http://') || str_starts_with($path, 'https://');
    }

    /**
     * Bentuk URL publik untuk bucket public atau IPFS gateway.
     */
    public static function buildPublicUrl(string $key, string $cid = '', ?array $cfg = null): string
    {
        $cfg ??= self::config();
        $cleanKey = ltrim($key, '/');

        if ($cid !== '') {
            $gatewayBase = rtrim($cfg['gateway_url'] ?: 'https://ipfs.filebase.io/ipfs', '/');
            return $gatewayBase . '/' . $cid . '?filename=' . rawurlencode($cleanKey);
        }

        if ($cfg['url'] !== '') {
            return rtrim($cfg['url'], '/') . '/' . self::encodeKeyPath($cleanKey);
        }

        $parts = parse_url($cfg['endpoint']);
        $scheme = $parts['scheme'] ?? 'https';
        $host = $parts['host'] ?? 's3.filebase.io';
        $port = isset($parts['port']) ? ':' . $parts['port'] : '';

        return "{$scheme}://{$cfg['bucket']}.{$host}{$port}/" . self::encodeKeyPath($cleanKey);
    }

    /**
     * Bangun Presigned GET URL AWS SigV4 untuk membaca objek dari bucket private secara gratis.
     * Timestamp dibulatkan ke awal hari UTC agar browser dapat men-cache media seharian.
     */
    public static function buildPresignedGetUrl(
        string $key,
        ?int $expiresSeconds = null,
        ?string $amzDate = null,
        ?array $cfg = null
    ): string {
        $cfg ??= self::config();
        $cleanKey = ltrim($key, '/');
        $encodedKey = self::encodeKeyPath($cleanKey);

        $endpointParts = parse_url($cfg['endpoint']);
        $scheme = $endpointParts['scheme'] ?? 'https';
        $endpointHost = $endpointParts['host'] ?? 's3.filebase.io';
        $port = isset($endpointParts['port']) ? ':' . $endpointParts['port'] : '';
        $basePath = trim((string) ($endpointParts['path'] ?? ''), '/');

        if ($cfg['use_path_style_endpoint']) {
            $host = $endpointHost . $port;
            $canonicalUri = '/' . ($basePath !== '' ? $basePath . '/' : '') . rawurlencode($cfg['bucket']) . '/' . $encodedKey;
        } else {
            $host = $cfg['bucket'] . '.' . $endpointHost . $port;
            $canonicalUri = '/' . ($basePath !== '' ? $basePath . '/' : '') . $encodedKey;
        }

        $amzDate = $amzDate ?: gmdate('Ymd\T000000\Z');
        $dateStamp = substr($amzDate, 0, 8);
        $expires = max(60, min(604800, (int) ($expiresSeconds ?? $cfg['presigned_ttl'] ?? 604800)));
        $credentialScope = "{$dateStamp}/{$cfg['region']}/s3/aws4_request";

        $queryParams = [
            'X-Amz-Algorithm' => 'AWS4-HMAC-SHA256',
            'X-Amz-Credential' => "{$cfg['key']}/{$credentialScope}",
            'X-Amz-Date' => $amzDate,
            'X-Amz-Expires' => (string) $expires,
            'X-Amz-SignedHeaders' => 'host',
        ];
        ksort($queryParams);
        $canonicalQueryString = http_build_query($queryParams, '', '&', PHP_QUERY_RFC3986);

        $canonicalRequest = implode("\n", [
            'GET',
            $canonicalUri,
            $canonicalQueryString,
            "host:{$host}\n",
            'host',
            'UNSIGNED-PAYLOAD',
        ]);

        $stringToSign = implode("\n", [
            'AWS4-HMAC-SHA256',
            $amzDate,
            $credentialScope,
            hash('sha256', $canonicalRequest),
        ]);

        $kDate = hash_hmac('sha256', $dateStamp, 'AWS4' . $cfg['secret'], true);
        $kRegion = hash_hmac('sha256', $cfg['region'], $kDate, true);
        $kService = hash_hmac('sha256', 's3', $kRegion, true);
        $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);
        $signature = hash_hmac('sha256', $stringToSign, $kSigning);

        return "{$scheme}://{$host}{$canonicalUri}?{$canonicalQueryString}&X-Amz-Signature={$signature}";
    }

    /**
     * Ekstrak S3 object key dari prefix filebase: ataupun URL Filebase.
     */
    public static function extractKey(string $storedPath, ?array $cfg = null): ?string
    {
        if (str_starts_with($storedPath, self::PREFIX)) {
            $key = ltrim(substr($storedPath, strlen(self::PREFIX)), '/');
            return ($key !== '' && !str_contains($key, '..')) ? $key : null;
        }

        return self::extractKeyFromUrl($storedPath, $cfg);
    }

    /**
     * Ekstrak S3 object key dari URL Filebase untuk keperluan delete / presign.
     */
    public static function extractKeyFromUrl(string $url, ?array $cfg = null): ?string
    {
        $cfg ??= self::config();
        $parts = parse_url($url);
        if (!is_array($parts)) {
            return null;
        }

        if (!empty($parts['query'])) {
            parse_str($parts['query'], $queryParams);
            if (!empty($queryParams['filename']) && is_string($queryParams['filename'])) {
                $candidate = ltrim(rawurldecode($queryParams['filename']), '/');
                if ($candidate !== '' && !str_contains($candidate, '..')) {
                    return $candidate;
                }
            }
        }

        if ($cfg['url'] !== '') {
            $publicBase = rtrim($cfg['url'], '/') . '/';
            if (str_starts_with($url, $publicBase)) {
                $candidate = ltrim(rawurldecode(substr($url, strlen($publicBase))), '/');
                $candidate = explode('?', $candidate, 2)[0];
                return $candidate !== '' ? $candidate : null;
            }
        }

        $path = ltrim(rawurldecode((string) ($parts['path'] ?? '')), '/');
        if ($path === '') {
            return null;
        }

        $endpointHost = parse_url($cfg['endpoint'], PHP_URL_HOST) ?: '';
        $urlHost = (string) ($parts['host'] ?? '');
        $bucket = $cfg['bucket'];

        if ($bucket !== '' && $endpointHost !== '' && $urlHost === "{$bucket}.{$endpointHost}") {
            return $path;
        }

        if ($bucket !== '' && str_starts_with($path, $bucket . '/')) {
            $trimmed = substr($path, strlen($bucket) + 1);
            return $trimmed !== '' ? $trimmed : null;
        }

        return null;
    }

    /**
     * Bangun URL dan header bertanda tangan AWS Signature Version 4.
     */
    public static function buildSignedRequest(
        string $method,
        string $key,
        array $extraHeaders = [],
        ?string $payloadHash = null,
        ?string $amzDate = null,
        ?array $cfg = null
    ): array {
        $cfg ??= self::config();
        $method = strtoupper($method);
        $cleanKey = ltrim($key, '/');
        $encodedKey = self::encodeKeyPath($cleanKey);

        $endpointParts = parse_url($cfg['endpoint']);
        $scheme = $endpointParts['scheme'] ?? 'https';
        $endpointHost = $endpointParts['host'] ?? 's3.filebase.io';
        $port = isset($endpointParts['port']) ? ':' . $endpointParts['port'] : '';
        $basePath = trim((string) ($endpointParts['path'] ?? ''), '/');

        if ($cfg['use_path_style_endpoint']) {
            $host = $endpointHost . $port;
            $canonicalUri = '/' . ($basePath !== '' ? $basePath . '/' : '') . rawurlencode($cfg['bucket']) . '/' . $encodedKey;
        } else {
            $host = $cfg['bucket'] . '.' . $endpointHost . $port;
            $canonicalUri = '/' . ($basePath !== '' ? $basePath . '/' : '') . $encodedKey;
        }

        $url = "{$scheme}://{$host}{$canonicalUri}";
        $amzDate = $amzDate ?: gmdate('Ymd\THis\Z');
        $dateStamp = substr($amzDate, 0, 8);
        $payloadHash = $payloadHash ?: hash('sha256', '');

        $headersToSign = [
            'host' => $host,
            'x-amz-content-sha256' => $payloadHash,
            'x-amz-date' => $amzDate,
        ];

        foreach ($extraHeaders as $headerName => $headerValue) {
            $headersToSign[strtolower((string) $headerName)] = trim((string) $headerValue);
        }

        ksort($headersToSign);

        $canonicalHeaders = '';
        $signedHeaderNames = [];
        foreach ($headersToSign as $name => $value) {
            $canonicalHeaders .= $name . ':' . preg_replace('/\s+/', ' ', $value) . "\n";
            $signedHeaderNames[] = $name;
        }
        $signedHeaders = implode(';', $signedHeaderNames);

        $canonicalRequest = implode("\n", [
            $method,
            $canonicalUri,
            '',
            $canonicalHeaders,
            $signedHeaders,
            $payloadHash,
        ]);

        $credentialScope = "{$dateStamp}/{$cfg['region']}/s3/aws4_request";
        $stringToSign = implode("\n", [
            'AWS4-HMAC-SHA256',
            $amzDate,
            $credentialScope,
            hash('sha256', $canonicalRequest),
        ]);

        $kDate = hash_hmac('sha256', $dateStamp, 'AWS4' . $cfg['secret'], true);
        $kRegion = hash_hmac('sha256', $cfg['region'], $kDate, true);
        $kService = hash_hmac('sha256', 's3', $kRegion, true);
        $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);
        $signature = hash_hmac('sha256', $stringToSign, $kSigning);

        $headersToSign['authorization'] = "AWS4-HMAC-SHA256 Credential={$cfg['key']}/{$credentialScope}, SignedHeaders={$signedHeaders}, Signature={$signature}";

        $curlHeaders = [];
        foreach ($headersToSign as $name => $value) {
            $curlHeaders[] = $name . ': ' . $value;
        }

        return [
            'url' => $url,
            'headers' => $curlHeaders,
        ];
    }

    private static function encodeKeyPath(string $key): string
    {
        $segments = explode('/', ltrim($key, '/'));
        return implode('/', array_map('rawurlencode', $segments));
    }

    /**
     * Jalankan request HTTP via PHP cURL dengan streaming body opsional.
     */
    private static function executeCurl(
        string $method,
        string $url,
        array $headers,
        $streamHandle = null,
        ?int $fileSize = null
    ): array {
        $ch = curl_init($url);
        if ($ch === false) {
            throw new \RuntimeException('Gagal menginisialisasi koneksi cURL ke Filebase.');
        }

        $responseHeaders = [];
        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 120,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_HEADERFUNCTION => function ($curl, string $headerLine) use (&$responseHeaders) {
                $len = strlen($headerLine);
                $parts = explode(':', $headerLine, 2);
                if (count($parts) === 2) {
                    $responseHeaders[strtolower(trim($parts[0]))] = trim($parts[1]);
                }
                return $len;
            },
        ];

        if ($method === 'HEAD') {
            $options[CURLOPT_NOBODY] = true;
        }

        if ($method === 'PUT' && is_resource($streamHandle)) {
            $options[CURLOPT_UPLOAD] = true;
            $options[CURLOPT_INFILE] = $streamHandle;
            if ($fileSize !== null) {
                $options[CURLOPT_INFILESIZE] = $fileSize;
            }
        }

        curl_setopt_array($ch, $options);
        $body = curl_exec($ch);

        if ($body === false) {
            $err = curl_error($ch);
            curl_close($ch);
            throw new \RuntimeException('Koneksi ke Filebase gagal: ' . $err);
        }

        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'status' => $status,
            'headers' => $responseHeaders,
            'body' => is_string($body) ? $body : '',
        ];
    }
}
