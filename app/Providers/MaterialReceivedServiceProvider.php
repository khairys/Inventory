<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\MaterialReceived\ReceivedDocumentService;
use App\Services\MaterialReceived\ReceivedApprovalService;
use App\Services\MaterialReceived\ReceivedExportService;
use App\Services\MaterialReceived\ReceivedLookupService;
use App\Services\MaterialReceived\DocumentSeriesService;
use App\Services\MaterialReceived\Contracts\ReceivedDocumentServiceInterface;
use App\Services\MaterialReceived\Contracts\ReceivedApprovalServiceInterface;
use App\Services\MaterialReceived\Contracts\ReceivedExportServiceInterface;
use App\Services\MaterialReceived\Contracts\DocumentSeriesServiceInterface;
use App\Repositories\MaterialReceived\ReceivedRepository;
use App\Repositories\MaterialReceived\ReceivedDetailRepository;

/**
 * Material Received Service Provider
 * 
 * Registers all services, repositories, and bindings for the Material Received module.
 */
class MaterialReceivedServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register Repositories as singletons
        $this->app->singleton(ReceivedRepository::class, function ($app) {
            return new ReceivedRepository();
        });

        $this->app->singleton(ReceivedDetailRepository::class, function ($app) {
            return new ReceivedDetailRepository();
        });

        // Register Document Series Service
        $this->app->singleton(DocumentSeriesServiceInterface::class, DocumentSeriesService::class);
        $this->app->singleton(DocumentSeriesService::class, function ($app) {
            return new DocumentSeriesService();
        });

        // Register Document Service with dependencies
        $this->app->singleton(ReceivedDocumentServiceInterface::class, ReceivedDocumentService::class);
        $this->app->singleton(ReceivedDocumentService::class, function ($app) {
            return new ReceivedDocumentService(
                $app->make(ReceivedRepository::class),
                $app->make(ReceivedDetailRepository::class),
                $app->make(DocumentSeriesService::class)
            );
        });

        // Register Approval Service
        $this->app->singleton(ReceivedApprovalServiceInterface::class, ReceivedApprovalService::class);
        $this->app->singleton(ReceivedApprovalService::class, function ($app) {
            return new ReceivedApprovalService();
        });

        // Register Export Service
        $this->app->singleton(ReceivedExportServiceInterface::class, ReceivedExportService::class);
        $this->app->singleton(ReceivedExportService::class, function ($app) {
            return new ReceivedExportService();
        });

        // Register Lookup Service
        $this->app->singleton(ReceivedLookupService::class, function ($app) {
            return new ReceivedLookupService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides(): array
    {
        return [
            ReceivedRepository::class,
            ReceivedDetailRepository::class,
            DocumentSeriesService::class,
            DocumentSeriesServiceInterface::class,
            ReceivedDocumentService::class,
            ReceivedDocumentServiceInterface::class,
            ReceivedApprovalService::class,
            ReceivedApprovalServiceInterface::class,
            ReceivedExportService::class,
            ReceivedExportServiceInterface::class,
            ReceivedLookupService::class,
        ];
    }
}
