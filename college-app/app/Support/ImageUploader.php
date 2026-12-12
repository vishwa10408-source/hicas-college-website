<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Saves images uploaded in the admin panel.
 *
 * Security: every upload is decoded and re-encoded with PHP's GD library into a
 * fresh WebP file with a random name. Anything hidden inside the original file
 * (scripts, metadata, a second file type) is not copied, and the visitor-facing
 * file name can never be chosen by the uploader.
 *
 * Files go to storage/app/public/uploads/<folder>/ and are served from
 * public/storage (php artisan storage:link). The value saved in the database is
 * the public path, e.g. 'storage/uploads/faculty/9b1f....webp', used with asset().
 *
 * Only files under 'storage/uploads/' are ever deleted, so the website's
 * original images in public/assets/ are never removed by the admin panel.
 */
class ImageUploader
{
    public const PREFIX = 'storage/uploads/';

    /** Most memory one upload may use while it is resized (big phone photos need ~250 MB). */
    private const MEMORY_CAP = 512 * 1024 * 1024;

    /** Validation rules for an image upload field (jpg, png, webp, max 5 MB). */
    public static function rules(): array
    {
        return ['image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:5120', 'dimensions:min_width=80,min_height=80,max_width=8000,max_height=8000'];
    }

    /** One image, at most $maxWidth pixels wide. Returns its public path. */
    public function store(UploadedFile $file, string $folder, int $maxWidth = 1600): string
    {
        $image = $this->decode($file);
        $path = $this->save($this->resize($image, $maxWidth), $folder);
        unset($image);   // frees the decoded image (imagedestroy() is a no-op since PHP 8 and deprecated in 8.5)

        return $path;
    }

    /**
     * A photo in the website's two sizes: small (760 px wide, for cards) and
     * large (up to 1600 px, for the full-size viewer).
     *
     * @return array{sm: string, lg: string, w: int, h: int} w/h = size of the small copy
     */
    public function storePair(UploadedFile $file, string $folder): array
    {
        $image = $this->decode($file);
        $small = $this->resize($image, 760);
        $result = [
            'sm' => $this->save($small, $folder, '-sm'),
            'lg' => $this->save($this->resize($image, 1600), $folder, '-lg'),
            'w' => imagesx($small),
            'h' => imagesy($small),
        ];
        unset($image);   // frees the decoded image (imagedestroy() is a no-op since PHP 8 and deprecated in 8.5)

        return $result;
    }

    /** A document (PDF / Word) for a download link, saved under a random name. */
    public function storeDocument(UploadedFile $file): string
    {
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        $extension = in_array($extension, ['pdf', 'doc', 'docx'], true) ? $extension : 'pdf';
        $relative = $file->storeAs('uploads/files', Str::uuid().'.'.$extension, 'public');

        if ($relative === false) {
            throw new RuntimeException('The document could not be saved.');
        }

        return 'storage/'.$relative;
    }

    /** Deletes an uploaded file. Paths outside storage/uploads/ are left alone. */
    public function delete(?string $path): void
    {
        if (! self::isUpload($path)) {
            return;
        }

        Storage::disk('public')->delete(Str::after($path, 'storage/'));
    }

    public static function isUpload(?string $path): bool
    {
        return is_string($path) && str_starts_with($path, self::PREFIX) && ! str_contains($path, '..');
    }

    private function decode(UploadedFile $file): \GdImage
    {
        $this->ensureMemoryFor($file);
        $data = file_get_contents($file->getRealPath());
        $image = $data === false ? false : @imagecreatefromstring($data);

        if (! $image instanceof \GdImage) {
            throw new RuntimeException('The file is not a readable image.');
        }

        // keep transparency (logos)
        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        return $image;
    }

    /**
     * GD needs about 5 bytes of memory per pixel, so a 24-megapixel phone photo needs
     * well over PHP's usual 128 MB limit and would stop with a fatal error (a blank
     * error page). Raise the limit for this request when needed (up to MEMORY_CAP),
     * otherwise explain the problem instead of crashing.
     */
    private function ensureMemoryFor(UploadedFile $file): void
    {
        $size = @getimagesize($file->getRealPath());
        if (! is_array($size) || $size[0] < 1 || $size[1] < 1) {
            return;   // decode() reports files that are not readable images
        }

        [$width, $height] = $size;
        // the decoded original plus one full-size copy, on top of what is already in use
        $needed = $width * $height * 5 * 2 + memory_get_usage(true) + 32 * 1024 * 1024;
        $limit = self::bytes((string) ini_get('memory_limit'));

        if ($limit < 0 || $needed <= $limit) {
            return;
        }
        if ($needed <= self::MEMORY_CAP && ini_set('memory_limit', (string) $needed) !== false) {
            return;
        }

        throw new RuntimeException("This photo is {$width} × {$height} pixels, which is too large to process (resize it to at most 4000 pixels wide).");
    }

    /** "128M" / "1G" / "-1" (no limit) as bytes. */
    private static function bytes(string $value): int
    {
        $value = trim($value);
        if ($value === '' || $value === '-1') {
            return -1;
        }
        $number = (int) $value;

        return match (strtolower(substr($value, -1))) {
            'g' => $number * 1024 ** 3,
            'm' => $number * 1024 ** 2,
            'k' => $number * 1024,
            default => $number,
        };
    }

    private function resize(\GdImage $image, int $maxWidth): \GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);

        if ($width <= $maxWidth) {
            $copy = imagecreatetruecolor($width, $height);
            imagealphablending($copy, false);
            imagesavealpha($copy, true);
            imagecopy($copy, $image, 0, 0, 0, 0, $width, $height);

            return $copy;
        }

        $newHeight = (int) round($height * $maxWidth / $width);
        $copy = imagecreatetruecolor($maxWidth, $newHeight);
        imagealphablending($copy, false);
        imagesavealpha($copy, true);
        imagecopyresampled($copy, $image, 0, 0, 0, 0, $maxWidth, $newHeight, $width, $height);

        return $copy;
    }

    private function save(\GdImage $image, string $folder, string $suffix = ''): string
    {
        $folder = trim(preg_replace('/[^a-z0-9-]/', '', strtolower($folder)), '-') ?: 'images';
        $relative = 'uploads/'.$folder.'/'.Str::uuid().$suffix.'.webp';

        ob_start();
        $ok = imagewebp($image, null, 85);
        $bytes = ob_get_clean();
        unset($image);   // frees the decoded image (imagedestroy() is a no-op since PHP 8 and deprecated in 8.5)

        if (! $ok || $bytes === '' || $bytes === false) {
            throw new RuntimeException('The image could not be converted.');
        }

        Storage::disk('public')->put($relative, $bytes);

        return 'storage/'.$relative;
    }
}
