![Favicon Generator for Laravel by Gordeev.Pro](docs/cover.jpg)

# Favicon Generator for Laravel

Generate a complete favicon bundle — multi-size `favicon.ico`, `favicon.svg`, `apple-touch-icon.png`, and PNG icons at 96, 192, and 512 pixels — from a single source image.

**Laravel 13** · PHP 8.4+ · Apache-2.0 · [Русская инструкция](README.ru.md)

![Example upload interface powered by FaviconGenerator](docs/preview.png)

*Example admin interface powered by `FaviconGenerator`. The package itself is framework-focused and generates the files without prescribing UI markup.*

## Requirements

- PHP 8.4+ and Laravel 13
- `ext-gd` or `ext-imagick` for raster source images (`PNG`, `JPG`, `WebP`)
- **PHP ImageMagick extension (`ext-imagick`) compiled with SVG support** — required when generating favicons from `SVG` source files

## Installation

Install the package via Composer:

```sh
composer require gordeevpro/laravel-favicon
```

Laravel discovers `FaviconServiceProvider` automatically.

## Usage

Use PHP GD or Imagick for raster source images (`PNG`, `JPG`, `WebP`). Passing an `SVG` source requires Imagick compiled with SVG support. Always pass a trusted source file and a dedicated writable output directory — existing files with the same names are overwritten.

```php
use GordeevPro\StarterKit\Favicon\FaviconGenerator;

$files = app(FaviconGenerator::class)->generate(
    storage_path('app/brand/logo.png'),
    public_path('brand/icons'),
    '#ffffff',
);
```

Pass `null` (or omit the third argument) to keep a transparent background instead of filling with a solid color.

## Verification

Check the target directory after running `generate()` to confirm that `favicon.ico`, `favicon.svg`, `apple-touch-icon.png`, and the three PNG sizes (`96×96`, `192×192`, `512×512`) are present, then reference them in your layout `<head>` and web manifest.

## Compatibility

Tested standalone with Laravel 13 and PHP 8.4+. The package does not require Filament or the full Gordeev Starter Kit application and keeps the `GordeevPro\StarterKit` namespace for backward compatibility.

## Support

This package is open source and free to use under the Apache 2.0 license. If it saves your team time in production, you can support ongoing maintenance and compatibility releases on Boosty:

[![Support on Boosty](https://img.shields.io/badge/Support_on-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

[Apache-2.0 license](LICENSE.md) · [Gordeev.Pro](https://gordeev.pro)
