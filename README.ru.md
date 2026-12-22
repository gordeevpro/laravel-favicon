![Favicon Generator для Laravel от Gordeev.Pro](docs/cover.jpg)

# Favicon Generator для Laravel

Генератор полного набора иконок сайта из одного исходного файла: многоразмерный `favicon.ico`, `favicon.svg`, `apple-touch-icon.png` и PNG-иконки размером 96, 192 и 512 пикселей.

**Laravel 13** · PHP 8.4+ · Apache-2.0 · [English documentation](README.md)

![Пример интерфейса загрузки иконки поверх FaviconGenerator](docs/preview.png)

*Пример интерфейса настроек, использующего `FaviconGenerator`. Сама библиотека отвечает только за генерацию файлов и не навязывает разметку.*

## Требования

- PHP 8.4+ и Laravel 13
- `ext-gd` или `ext-imagick` для растровых исходников (`PNG`, `JPG`, `WebP`)
- **PHP-расширение ImageMagick (`ext-imagick`) с поддержкой SVG** — обязательная зависимость для генерации иконок из `SVG`-исходников

## Установка

Установите пакет через Composer:

```sh
composer require gordeevpro/laravel-favicon
```

Провайдер `FaviconServiceProvider` регистрируется в Laravel автоматически.

## Использование

Для растровых исходников (`PNG`, `JPG`, `WebP`) достаточно расширения GD или Imagick; для векторных исходников `SVG` требуется Imagick с поддержкой SVG. Передавайте доверенный файл и отдельную директорию с правами на запись — одноимённые файлы в ней будут перезаписаны.

```php
use GordeevPro\StarterKit\Favicon\FaviconGenerator;

$files = app(FaviconGenerator::class)->generate(
    storage_path('app/brand/logo.png'),
    public_path('brand/icons'),
    '#ffffff',
);
```

Третий аргумент задаёт цвет подложки. Передайте `null` (или опустите параметр), чтобы сохранить прозрачный фон.

## Проверка работы

После вызова `generate()` убедитесь, что в целевой папке создались `favicon.ico`, `favicon.svg`, `apple-touch-icon.png` и PNG-файлы размеров `96×96`, `192×192` и `512×512`. Подключите сгенерированные файлы в теге `<head>` вашего шаблона и в `site.webmanifest`.

## Совместимость

Пакет проверен автономно на Laravel 13 и PHP 8.4+. Он не требует Filament или установки Gordeev Starter Kit целиком и сохраняет пространство имён `GordeevPro\StarterKit` для совместимости с существующими проектами.

## Поддержка проекта

Пакет распространяется бесплатно под лицензией Apache 2.0. Если он экономит время вашей команде в продакшене, поддержать выпуск обновлений совместимости и развитие документации можно на Boosty:

[![Поддержать на Boosty](https://img.shields.io/badge/%D0%9F%D0%BE%D0%B4%D0%B4%D0%B5%D1%80%D0%B6%D0%B0%D1%82%D1%8C_%D0%BD%D0%B0-Boosty-F15F2C?style=for-the-badge&logo=boosty&logoColor=white)](https://boosty.to/gordeevpro)

[Лицензия Apache-2.0](LICENSE.md) · [Gordeev.Pro](https://gordeev.pro)
