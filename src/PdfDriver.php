<?php

namespace Curiousteam\LaravelPdfDrivers;

use Curiousteam\LaravelPdfDrivers\Contracts\PdfDriverInterface;
use Curiousteam\LaravelPdfDrivers\Drivers\DompdfDriver;
use Curiousteam\LaravelPdfDrivers\Drivers\Html2PdfDriver;
use Curiousteam\LaravelPdfDrivers\Drivers\MpdfDriver;
use Illuminate\Contracts\Container\Container;
use Illuminate\Support\Manager;
use InvalidArgumentException;
use RuntimeException;

class PdfDriver extends Manager
{
    /**
     * @var array<string, class-string<PdfDriverInterface>>
     */
    protected array $driverMap;

    public function __construct(Container $container)
    {
        parent::__construct($container);

        $this->driverMap = [
            'dompdf' => DompdfDriver::class,
            'mpdf' => MpdfDriver::class,
            'html2pdf' => Html2PdfDriver::class,
        ];

        $this->registerConfiguredCustomDrivers();
    }

    public function getDefaultDriver(): string
    {
        return (string) $this->config->get('pdf.driver', 'mpdf');
    }

    public function driver($driver = null): PdfDriverInterface
    {
        $requestedDriver = (string) ($driver ?: $this->getDefaultDriver());

        try {
            return parent::driver($requestedDriver);
        } catch (InvalidArgumentException $exception) {
            $fallbackDriver = $this->config->get('pdf.fallback_driver');

            if (!is_string($fallbackDriver) || $fallbackDriver === '' || $fallbackDriver === $requestedDriver) {
                throw $exception;
            }

            return parent::driver($fallbackDriver);
        }
    }

    public function extend(string $driver, \Closure $callback): static
    {
        parent::extend($driver, $callback);

        return $this;
    }

    public function availableDrivers(): array
    {
        return array_keys($this->driverMap + $this->customCreators);
    }

    protected function createDompdfDriver(): PdfDriverInterface
    {
        return $this->buildKnownDriver('dompdf');
    }

    protected function createMpdfDriver(): PdfDriverInterface
    {
        return $this->buildKnownDriver('mpdf');
    }

    protected function createHtml2pdfDriver(): PdfDriverInterface
    {
        return $this->buildKnownDriver('html2pdf');
    }

    protected function buildKnownDriver(string $driver): PdfDriverInterface
    {
        $driverClass = $this->driverMap[$driver] ?? null;

        if (!is_string($driverClass)) {
            throw new InvalidArgumentException(sprintf('PDF driver [%s] is not supported.', $driver));
        }

        if (!class_exists($driverClass)) {
            throw new RuntimeException(sprintf(
                'PDF driver class [%s] for driver [%s] was not found.',
                $driverClass,
                $driver
            ));
        }

        $this->assertDriverDependenciesAreInstalled($driver);

        $instance = new $driverClass($this->getDriverConfig($driver));

        if (!$instance instanceof PdfDriverInterface) {
            throw new RuntimeException(sprintf('Driver [%s] must implement [%s].', $driverClass, PdfDriverInterface::class));
        }

        return $instance;
    }

    protected function getDriverConfig(string $driver): array
    {
        return (array) $this->config->get(sprintf('pdf.drivers.%s', $driver), []);
    }

    protected function registerConfiguredCustomDrivers(): void
    {
        $customDrivers = (array) $this->config->get('pdf.custom_drivers', []);

        foreach ($customDrivers as $name => $driverClass) {
            if (!is_string($name) || !is_string($driverClass) || $driverClass === '') {
                continue;
            }

            $this->extend($name, function () use ($name, $driverClass) {
                if (!class_exists($driverClass)) {
                    throw new RuntimeException(sprintf('Configured custom PDF driver class [%s] for [%s] was not found.', $driverClass, $name));
                }

                $instance = new $driverClass($this->getDriverConfig($name));

                if (!$instance instanceof PdfDriverInterface) {
                    throw new RuntimeException(sprintf('Custom driver [%s] must implement [%s].', $driverClass, PdfDriverInterface::class));
                }

                return $instance;
            });
        }
    }

    protected function assertDriverDependenciesAreInstalled(string $driver): void
    {
        $dependencyMap = [
            'dompdf' => 'Dompdf\\Dompdf',
            'html2pdf' => 'Spipu\\Html2Pdf\\Html2Pdf',
            'mpdf' => 'Mpdf\\Mpdf',
        ];

        $requiredClass = $dependencyMap[$driver] ?? null;

        if (!is_string($requiredClass) || class_exists($requiredClass)) {
            return;
        }

        if (!(bool) $this->config->get('pdf.throw_on_missing_driver_dependency', true)) {
            return;
        }

        throw new RuntimeException(sprintf(
            'Missing dependency for PDF driver [%s]. Install a package that provides [%s].',
            $driver,
            $requiredClass
        ));
    }

    public function __call($method, $parameters)
    {
        return $this->driver()->$method(...$parameters);
    }
}
