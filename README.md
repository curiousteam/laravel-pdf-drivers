# Laravel PDF Drivers

A robust, configurable, **driver-based PDF manager** for Laravel applications.

This package provides a unified API over multiple PDF engines:

- **mPDF** (default, required dependency)
- **Dompdf** (optional)
- **Html2Pdf** (optional)
- **Custom drivers** (your own classes)

---

## Why this package?

- ✅ One API for multiple PDF engines
- ✅ Runtime driver switching (`Pdf::driver('...')`)
- ✅ Fallback driver support
- ✅ Config-driven custom driver registration
- ✅ Better dependency guards with clear exceptions
- ✅ Laravel **11, 12, and 13** compatibility

---

## Installation

```bash
composer require curiousteam/laravel-pdf-drivers
```

Publish config:

```bash
php artisan vendor:publish --provider="Curiousteam\LaravelPdfDrivers\PdfServiceProvider" --tag="config"
```

Optional engines:

```bash
composer require dompdf/dompdf
composer require spipu/html2pdf
```

---

## Quick Start

```php
use Curiousteam\LaravelPdfDrivers\Facades\Pdf;

Route::get('/report.pdf', function () {
    $html = view('pdf.report', ['title' => 'Monthly Report'])->render();

    return Pdf::loadHtml($html)->download('report.pdf');
});
```

### Stream in browser

```php
return Pdf::loadView('pdf.invoice', ['invoice' => $invoice])
    ->stream('invoice.pdf');
```

### Save to disk

```php
Pdf::loadHtml('<h1>Hello</h1>')->save(storage_path('app/reports/hello.pdf'));
```

---

## Configuration

`config/pdf.php`

- `driver` → default active driver
- `fallback_driver` → used if the requested/default driver is unavailable
- `throw_on_missing_driver_dependency` → strict dependency checks
- `drivers` → per-driver options and paper defaults
- `custom_drivers` → map of `name => DriverClass`

Example:

```php
return [
    'driver' => env('PDF_DRIVER', 'mpdf'),
    'fallback_driver' => env('PDF_FALLBACK_DRIVER', 'mpdf'),
    'throw_on_missing_driver_dependency' => true,

    'custom_drivers' => [
        // 'snappy' => App\Pdf\SnappyDriver::class,
    ],
];
```

---

## Driver Switching

```php
return Pdf::driver('dompdf')
    ->loadView('pdf.invoice', compact('invoice'))
    ->download('invoice.pdf');
```

Or with environment:

```env
PDF_DRIVER=html2pdf
PDF_FALLBACK_DRIVER=mpdf
```

---

## Custom Driver

Any custom class must implement:

`Curiousteam\LaravelPdfDrivers\Contracts\PdfDriverInterface`

Then register it:

```php
'custom_drivers' => [
    'memory' => App\Pdf\MemoryDriver::class,
],
```

Use it:

```php
Pdf::driver('memory')->loadHtml('<h1>Hi</h1>')->save('/tmp/test.pdf');
```

---

## Documentation

For full setup guides and examples, see:

- [Documentation Index](docs/README.md)
- [Modern Usage Guide](docs/guide.md)

---

## Testing

```bash
composer test
```

---

## Changelog

See [CHANGELOG.md](CHANGELOG.md).

## License

MIT. See [LICENSE.md](LICENSE.md).
