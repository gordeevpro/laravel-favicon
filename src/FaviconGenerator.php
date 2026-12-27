<?php

declare(strict_types=1);

namespace GordeevPro\StarterKit\Favicon;

use Imagick;
use ImagickPixel;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Drivers\Imagick\Driver as ImagickDriver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;
use InvalidArgumentException;
use RuntimeException;

class FaviconGenerator
{
    protected ImageManager $manager;

    protected array $pngSizes = [
        'apple-touch-icon.png' => 180,
        'favicon-96x96.png' => 96,
        'web-app-manifest-192x192.png' => 192,
        'web-app-manifest-512x512.png' => 512,
    ];

    protected array $icoSizes = [16, 32, 48];

    public function __construct()
    {
        $driverClass = $this->isSvgSupported() ? ImagickDriver::class : GdDriver::class;

        $this->manager = method_exists(ImageManager::class, 'usingDriver')
            ? ImageManager::usingDriver($driverClass)
            : new ImageManager(new $driverClass());
    }

    public function generate(string $sourcePath, string $outputDir, string $backgroundColor = ''): array
    {
        if (! is_file($sourcePath)) {
            throw new InvalidArgumentException(__('gsk-favicon::errors.source_missing'));
        }

        if (! is_dir($outputDir) && ! @mkdir($outputDir, 0755, true) && ! is_dir($outputDir)) {
            throw new RuntimeException(__('gsk-favicon::errors.folder_failed'));
        }

        $outputDir = rtrim($outputDir, '/');
        $extension = strtolower((string) pathinfo($sourcePath, PATHINFO_EXTENSION));

        if ($extension === 'svg' && ! $this->isSvgSupported()) {
            throw new RuntimeException(__('gsk-favicon::errors.svg_needs_imagick'));
        }

        $generated = ['favicon.svg' => $this->generateSvg($sourcePath, $extension, $outputDir, $backgroundColor)];

        $image = $extension === 'svg'
            ? $this->decodeSvgWithTransparency($sourcePath)
            : $this->readImage($sourcePath);

        if ($backgroundColor !== '') {
            $this->applyBackgroundColor($image, $this->normalizeHexColor($backgroundColor));
        }

        foreach ($this->pngSizes as $filename => $size) {
            $path = "{$outputDir}/{$filename}";
            $this->resizeAndSave($image, $size, $path);
            $generated[$filename] = $path;
        }

        $generated['favicon.ico'] = "{$outputDir}/favicon.ico";
        $this->generateIco($image, $generated['favicon.ico']);

        return $generated;
    }

    protected function decodeSvgWithTransparency(string $sourcePath): ImageInterface
    {
        try {
            $imagick = new Imagick();
            $imagick->setBackgroundColor(new ImagickPixel('transparent'));
            $imagick->readImage($sourcePath);
            $imagick->setImageFormat('png');
        } catch (\ImagickException $exception) {
            throw new RuntimeException(__('gsk-favicon::errors.svg_unreadable'), previous: $exception);
        }

        return $this->readImage($imagick->getImageBlob());
    }

    protected function readImage(string $input): ImageInterface
    {
        return method_exists($this->manager, 'decode')
            ? $this->manager->decode($input)
            : $this->manager->read($input);
    }

    protected function applyBackgroundColor(ImageInterface $image, string $hexColor): void
    {
        if (method_exists($image, 'fillTransparentAreas')) {
            $image->fillTransparentAreas($hexColor);

            return;
        }

        $image->blendTransparency($hexColor);
    }

    protected function encodePng(ImageInterface $image): string
    {
        if (method_exists($image, 'encodeUsingFormat') && enum_exists(Format::class)) {
            return (string) $image->encodeUsingFormat(Format::PNG);
        }

        return (string) $image->toPng();
    }

    protected function generateSvg(string $sourcePath, string $extension, string $outputDir, string $backgroundColor): string
    {
        $targetPath = "{$outputDir}/favicon.svg";
        $background = $backgroundColor !== ''
            ? "<rect width='100%' height='100%' style='fill: {$this->normalizeHexColor($backgroundColor)}; stroke-width: 0;'></rect>"
            : '';

        if ($extension === 'svg') {
            $svg = (string) file_get_contents($sourcePath);

            if ($background === '') {
                file_put_contents($targetPath, $svg);

                return $targetPath;
            }

            $pattern = '/(<svg\b[^>]*?)(\/?)>/i';

            if (preg_match($pattern, $svg) !== 1) {
                throw new RuntimeException(__('gsk-favicon::errors.svg_no_root'));
            }

            file_put_contents($targetPath, (string) preg_replace($pattern, '${1}>' . $background, $svg, 1));

            return $targetPath;
        }

        $mime = $extension === 'png' ? 'image/png' : 'image/jpeg';
        $data = base64_encode((string) file_get_contents($sourcePath));

        file_put_contents($targetPath, <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" viewBox="0 0 512 512">
    {$background}
  <image xlink:href="data:{$mime};base64,{$data}" width="512" height="512"/>
</svg>
XML);

        return $targetPath;
    }

    protected function resizeAndSave(ImageInterface $image, int $size, string $path): void
    {
        $resized = clone $image;
        $resized->cover($size, $size);
        $resized->save($path);
    }

    protected function generateIco(ImageInterface $image, string $path): void
    {
        $entries = [];

        foreach ($this->icoSizes as $size) {
            $resized = clone $image;
            $resized->cover($size, $size);

            $entries[] = [
                'width' => $size,
                'height' => $size,
                'data' => $this->encodePng($resized),
            ];
        }

        file_put_contents($path, $this->buildIco($entries));
    }

    protected function buildIco(array $entries): string
    {
        $count = count($entries);
        $offset = 6 + ($count * 16);
        $header = pack('v3', 0, 1, $count);
        $directory = '';
        $images = '';

        foreach ($entries as $entry) {
            $size = strlen($entry['data']);

            $directory .= pack(
                'CCCCvvVV',
                $entry['width'] >= 256 ? 0 : $entry['width'],
                $entry['height'] >= 256 ? 0 : $entry['height'],
                0,
                0,
                1,
                32,
                $size,
                $offset
            );

            $images .= $entry['data'];
            $offset += $size;
        }

        return $header . $directory . $images;
    }

    protected function isSvgSupported(): bool
    {
        return extension_loaded('imagick') && in_array('SVG', Imagick::queryFormats('SVG'), true);
    }

    protected function normalizeHexColor(string $color): string
    {
        $hex = ltrim(trim($color), '#');

        if (! preg_match('/^[a-f\d]{6}$/i', $hex)) {
            throw new InvalidArgumentException(__('gsk-favicon::errors.background_format'));
        }

        return '#' . $hex;
    }
}
