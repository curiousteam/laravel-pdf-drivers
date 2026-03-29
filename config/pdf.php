<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Driver
    |--------------------------------------------------------------------------
    |
    | Supported: "mpdf", "dompdf", "html2pdf", and any key from
    | "custom_drivers".
    |
    */
    'driver' => env('PDF_DRIVER', 'mpdf'),

    /*
    |--------------------------------------------------------------------------
    | Fallback Driver
    |--------------------------------------------------------------------------
    |
    | When the requested/default driver is unavailable, the manager will try
    | this driver before throwing an exception. Set to null to disable.
    |
    */
    'fallback_driver' => env('PDF_FALLBACK_DRIVER'),

    /*
    |--------------------------------------------------------------------------
    | Dependency Handling
    |--------------------------------------------------------------------------
    |
    | Throw a RuntimeException if a selected driver's vendor package is not
    | installed (for example using dompdf without dompdf/dompdf installed).
    |
    */
    'throw_on_missing_driver_dependency' => env('PDF_THROW_ON_MISSING_DRIVER_DEPENDENCY', true),

    /*
    |--------------------------------------------------------------------------
    | Built-in Driver Configuration
    |--------------------------------------------------------------------------
    */
    'drivers' => [

        'dompdf' => [
            'options' => [
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'DejaVu Sans',
            ],
            'paper' => ['size' => 'A4', 'orientation' => 'portrait'],
        ],

        'mpdf' => [
            'options' => [
                'mode' => 'utf-8',
                'format' => 'A4',
                'tempDir' => storage_path('app/mpdf-temp'),
                'default_font' => 'dejavusans',
            ],
            'paper' => ['size' => 'A4', 'orientation' => 'portrait'],
        ],

        'html2pdf' => [
            'options' => [
                'format' => 'A4',
                'orientation' => 'P',
                'language' => 'en',
                'unicode' => true,
                'encoding' => 'UTF-8',
                'margins' => [10, 10, 10, 10],
            ],
            'paper' => ['size' => 'A4', 'orientation' => 'portrait'],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Drivers
    |--------------------------------------------------------------------------
    |
    | Register your own driver classes implementing:
    | Curiousteam\LaravelPdfDrivers\Contracts\PdfDriverInterface
    |
    */
    'custom_drivers' => [
        // 'snappy' => App\Pdf\SnappyDriver::class,
    ],

];
