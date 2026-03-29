<?php

namespace Curiousteam\LaravelPdfDrivers\Tests;

use Curiousteam\LaravelPdfDrivers\Contracts\PdfDriverInterface;
use Curiousteam\LaravelPdfDrivers\Facades\Pdf;
use Curiousteam\LaravelPdfDrivers\PdfDriver;
use Curiousteam\LaravelPdfDrivers\PdfServiceProvider;
use Orchestra\Testbench\TestCase;
use RuntimeException;

class PdfDriverTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [PdfServiceProvider::class];
    }

    protected function getPackageAliases($app)
    {
        return ['Pdf' => Pdf::class];
    }

    public function test_resolves_default_driver(): void
    {
        $this->app['config']->set('pdf.driver', 'mpdf');

        $driver = Pdf::driver();

        $this->assertNotNull($driver);
    }

    public function test_uses_fallback_driver_when_default_is_unknown(): void
    {
        $this->app['config']->set('pdf.driver', 'unknown-driver');
        $this->app['config']->set('pdf.fallback_driver', 'mpdf');

        $driver = Pdf::driver();

        $this->assertInstanceOf(PdfDriverInterface::class, $driver);
    }

    public function test_throws_when_dependency_is_missing_for_enabled_driver(): void
    {
        $this->app['config']->set('pdf.driver', 'dompdf');
        $this->app['config']->set('pdf.throw_on_missing_driver_dependency', true);

        if (class_exists('Dompdf\\Dompdf')) {
            $this->markTestSkipped('dompdf/dompdf is installed in this environment.');
        }

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Missing dependency for PDF driver [dompdf]');

        Pdf::driver();
    }

    public function test_registers_custom_driver_from_config(): void
    {
        $this->app['config']->set('pdf.driver', 'memory');
        $this->app['config']->set('pdf.custom_drivers', [
            'memory' => TestMemoryDriver::class,
        ]);

        /** @var PdfDriver $manager */
        $manager = $this->app->make('curiousteam.laravelpdfdrivers');
        $manager->forgetDrivers();

        $driver = $manager->driver('memory');

        $this->assertInstanceOf(TestMemoryDriver::class, $driver);
    }

    public function test_exposes_available_driver_names(): void
    {
        /** @var PdfDriver $manager */
        $manager = $this->app->make('curiousteam.laravelpdfdrivers');

        $available = $manager->availableDrivers();

        $this->assertContains('mpdf', $available);
    }
}

class TestMemoryDriver implements PdfDriverInterface
{
    public function loadHtml(string $html): static
    {
        return $this;
    }

    public function loadView(string $view, array $data = [], array $mergeData = []): static
    {
        return $this;
    }

    public function setPaper(string|array $size, string $orientation = 'portrait'): static
    {
        return $this;
    }

    public function setOptions(array $options = []): static
    {
        return $this;
    }

    public function download(string $filename)
    {
        return $filename;
    }

    public function stream(string $filename)
    {
        return $filename;
    }

    public function save(string $path): string
    {
        return $path;
    }
}
