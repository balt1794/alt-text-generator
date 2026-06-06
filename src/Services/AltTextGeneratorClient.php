<?php

namespace Balt1794\AltTextGenerator\Services;

use Balt1794\AltTextGenerator\Support\Settings;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Statamic\Assets\Asset;

class AltTextGeneratorClient
{
    public function generate(Asset $asset): string
    {
        $wpkey = Settings::get('wpkey');

        if (empty($wpkey)) {
            throw new RuntimeException('API key is not configured. Add it under Addons → Alt Text Generator → Settings.');
        }

        $image = $this->imagePayload($asset);

        $response = Http::timeout(60)
            ->accept('text/plain')
            ->asJson()
            ->post(Settings::get('api_url', 'https://alttextgeneratorai.com/api/wp'), [
                'image' => $image,
                'wpkey' => $wpkey,
                'language' => Settings::get('language', 'english'),
            ]);

        if ($response->status() === 401) {
            throw new RuntimeException('Verify API key for credits left.');
        }

        if (! $response->successful()) {
            $message = trim($response->body());

            throw new RuntimeException($message !== '' ? $message : 'Alt text generation failed.');
        }

        $altText = trim($response->body());

        if ($altText === '') {
            throw new RuntimeException('API returned empty alt text.');
        }

        return $altText;
    }

    protected function imagePayload(Asset $asset): string
    {
        $url = $asset->absoluteUrl();

        if ($url && $this->isPubliclyAccessibleUrl($url)) {
            return $url;
        }

        return $this->toDataUrl($asset);
    }

    protected function isPubliclyAccessibleUrl(string $url): bool
    {
        $host = parse_url($url, PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            return false;
        }

        if (in_array($host, ['localhost', '127.0.0.1', '[::1]'], true)) {
            return false;
        }

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return (bool) filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
        }

        return true;
    }

    protected function toDataUrl(Asset $asset): string
    {
        $path = $asset->resolvedPath();

        if (! is_readable($path)) {
            throw new RuntimeException('Could not read the asset file.');
        }

        $mime = $asset->mimeType() ?: 'image/jpeg';
        $contents = $this->resizeImageContents($path, $mime);

        return 'data:'.$mime.';base64,'.base64_encode($contents);
    }

    protected function resizeImageContents(string $path, string &$mime): string
    {
        if (! function_exists('imagecreatefromstring')) {
            return file_get_contents($path);
        }

        $image = @imagecreatefromstring(file_get_contents($path));

        if ($image === false) {
            return file_get_contents($path);
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $max = 1200;

        if ($width > $max || $height > $max) {
            if ($width > $height) {
                $newWidth = $max;
                $newHeight = (int) round($height * ($max / $width));
            } else {
                $newHeight = $max;
                $newWidth = (int) round($width * ($max / $height));
            }

            $resized = imagescale($image, $newWidth, $newHeight);

            if ($resized !== false) {
                imagedestroy($image);
                $image = $resized;
            }
        }

        ob_start();

        if (str_contains($mime, 'png')) {
            imagepng($image, null, 8);
        } elseif (str_contains($mime, 'webp') && function_exists('imagewebp')) {
            imagewebp($image, null, 80);
            $mime = 'image/webp';
        } else {
            imagejpeg($image, null, 80);
            $mime = 'image/jpeg';
        }

        imagedestroy($image);

        return ob_get_clean();
    }
}
