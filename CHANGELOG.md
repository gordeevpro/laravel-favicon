# Changelog

All notable changes to `gordeevpro/laravel-favicon` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.1.0] - 2026-12-27

### Added

- Added full support for `intervention/image` v4 alongside v3 (`"intervention/image": "^3 || ^4"`), adapting `FaviconGenerator` to use `ImageManager::usingDriver()`, `decode()`, `fillTransparentAreas()`, and `encodeUsingFormat(Format::PNG)` on v4 while keeping v3 compatibility.
- Added `CHANGELOG.md` and `.github/release.yml` changelog categories.

### Changed

- Updated `.github/workflows/release.yml` to extract release notes from `CHANGELOG.md` with automatic fallback to GitHub generated notes.

## [1.0.1] - 2026-12-22

### Added

- Added `ext-imagick` suggestion to `composer.json` and documented Imagick/GD behavior for SVG favicon generation in `README.md` and `README.ru.md`.

### Changed

- Updated repository cover image, hardened workflows, added `SECURITY.md` and Dependabot configuration, and bumped `actions/checkout` to `v7.0.1`.

## [1.0.0] - 2026-12-17

### Added

- Initial standalone Laravel favicon and web manifest generator (`gordeevpro/laravel-favicon`).
- Bilingual documentation (`README.md`, `README.ru.md`), cover image, preview screenshot, Apache-2.0 license, and Boosty funding metadata.

[Unreleased]: https://github.com/gordeevpro/laravel-favicon/compare/v1.1.0...HEAD
[1.1.0]: https://github.com/gordeevpro/laravel-favicon/compare/v1.0.1...v1.1.0
[1.0.1]: https://github.com/gordeevpro/laravel-favicon/compare/v1.0.0...v1.0.1
[1.0.0]: https://github.com/gordeevpro/laravel-favicon/releases/tag/v1.0.0
