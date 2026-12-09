<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Layanan unggah, ganti, hapus, dan resolusi URL gambar publik secara terpusat.
 * Menggunakan nama file UUID unik + cache busting agar perubahan foto langsung terlihat di halaman publik.
 */
class ImageUploadService
{
    public const VALIDATION_MIMES = 'jpg,jpeg,png,webp';

    public static function imageRules(bool $required = false, int $maxKb = 2048): array
    {
        return array_filter([
            $required ? 'required' : 'nullable',
            'image',
            'mimes:' . self::VALIDATION_MIMES,
            'max:' . $maxKb,
        ]);
    }

    public static function validationMessages(string $field = 'gambar', int $maxMb = 2): array
    {
        return [
            "{$field}.image" => 'Berkas yang diunggah harus berupa gambar.',
            "{$field}.mimes" => 'Format gambar yang didukung hanya JPG, PNG, atau WEBP.',
            "{$field}.max" => "Ukuran gambar maksimal {$maxMb} MB.",
        ];
    }

    /**
     * Unggah gambar baru dengan nama UUID unik ke disk public.
     */
    public static function upload(UploadedFile $file, string $folder): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $ext = 'jpg';
        }
        $filename = Str::uuid()->toString() . '.' . $ext;
        $cleanFolder = trim($folder, '/');

        return $file->storeAs($cleanFolder, $filename, 'public');
    }

    /**
     * Ganti foto lama dengan foto baru (otomatis hapus file lama di disk public).
     */
    public static function replace(?string $oldPath, UploadedFile $newFile, string $folder): string
    {
        $newPath = self::upload($newFile, $folder);
        self::delete($oldPath);
        self::flushPublicCaches();

        return $newPath;
    }

    /**
     * Hapus file gambar lama di disk public (tidak menghapus aset bawaan di public/img/).
     */
    public static function delete(?string $rawPath): void
    {
        if (! $rawPath) {
            return;
        }
        $normalized = self::normalizeDiskPath($rawPath);
        if ($normalized === null) {
            return;
        }
        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
        self::flushPublicCaches();
    }

    /**
     * Mengembalikan URL gambar publik yang valid dengan query cache-buster (?v=timestamp),
     * atau null jika gambar kosong / tidak ditemukan.
     */
    public static function resolveUrl(?string $rawPath, $versionTimestamp = null): ?string
    {
        if (! $rawPath || trim($rawPath) === '') {
            return null;
        }

        $clean = ltrim(str_replace('\\', '/', trim($rawPath)), '/');
        if (str_starts_with($clean, 'http://') || str_starts_with($clean, 'https://')) {
            return $clean;
        }

        $ver = $versionTimestamp ? '?v=' . (is_object($versionTimestamp) && method_exists($versionTimestamp, 'timestamp') ? $versionTimestamp->timestamp : (int) $versionTimestamp) : '';

        $diskPath = self::normalizeDiskPath($clean);
        if ($diskPath !== null && Storage::disk('public')->exists($diskPath)) {
            return route('media.public', ['path' => $diskPath]) . $ver;
        }

        if (file_exists(public_path($clean))) {
            return asset($clean) . $ver;
        }

        return null;
    }

    public static function normalizeDiskPath(?string $rawPath): ?string
    {
        if (! $rawPath) {
            return null;
        }
        $clean = ltrim(str_replace('\\', '/', trim($rawPath)), '/');
        if ($clean === '' || str_starts_with($clean, 'img/') || str_starts_with($clean, 'assets/') || str_starts_with($clean, 'http://') || str_starts_with($clean, 'https://')) {
            return null;
        }
        return str_starts_with($clean, 'storage/') ? substr($clean, 8) : $clean;
    }

    public static function flushPublicCaches(): void
    {
        Cache::forget('himasti_public_home_data');
        Cache::forget('himasti_site_settings_map');
    }
}
