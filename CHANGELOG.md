# Changelog

All notable changes to `laravel-pdf-drivers` will be documented in this file.

## Unreleased

### Added
- Support for Laravel 13 dependencies (`illuminate/* ^13.0`) and Testbench 11.
- New robust configuration options: `fallback_driver`, `throw_on_missing_driver_dependency`, and `custom_drivers`.
- Driver manager method `availableDrivers()` for discoverability.
- Extended test coverage for fallback and custom drivers.
- New project documentation under `docs/`.

### Changed
- Refactored driver manager for stronger runtime validation and dependency checks.
- Updated README with clearer modernized setup and usage examples.
