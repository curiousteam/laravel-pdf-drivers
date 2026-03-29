# Laravel PDF Drivers — Guide

## 1) Install

```bash
composer require curiousteam/laravel-pdf-drivers
php artisan vendor:publish --provider="Curiousteam\LaravelPdfDrivers\PdfServiceProvider" --tag="config"
```

Optional:

```bash
composer require dompdf/dompdf
composer require spipu/html2pdf
```

## 2) Configure

```php
// config/pdf.php
return [
    'driver' => env('PDF_DRIVER', 'mpdf'),
    'fallback_driver' => env('PDF_FALLBACK_DRIVER', null),
    'throw_on_missing_driver_dependency' => true,
];
```

## 3) Basic usage

```php
use Curiousteam\LaravelPdfDrivers\Facades\Pdf;

$pdf = Pdf::loadView('pdf.invoice', ['invoice' => $invoice]);

return $pdf->download('invoice.pdf');
```

## 4) Runtime driver selection

```php
return Pdf::driver('dompdf')
    ->loadHtml('<h1>Invoice</h1>')
    ->stream('invoice.pdf');
```

## 5) Fallback strategy

If `PDF_DRIVER` points to an unknown/disabled driver, set a fallback:

```env
PDF_DRIVER=dompdf
PDF_FALLBACK_DRIVER=mpdf
```

The manager will automatically try `mpdf` before throwing an exception.

## 6) Register custom drivers

```php
// config/pdf.php
'custom_drivers' => [
    'my-driver' => App\Pdf\MyDriver::class,
],
```

Your class must implement `PdfDriverInterface`.

## 7) Production tips

- Pre-install only the engines you use.
- Keep `throw_on_missing_driver_dependency=true` in production.
- Use explicit `setPaper()` and `setOptions()` per use case.
- Store generated files on managed disks (S3, local, etc.) via app flows.

## 8) Common troubleshooting

### “Missing dependency for PDF driver [dompdf]”
Install the package:

```bash
composer require dompdf/dompdf
```

### Wrong default driver used
Clear config cache:

```bash
php artisan config:clear
```
