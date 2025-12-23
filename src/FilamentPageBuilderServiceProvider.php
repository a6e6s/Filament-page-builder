<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder;

use A6e6s\FilamentPageBuilder\Rendering\PageBuilderRenderer;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentPageBuilderServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-page-builder';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasViews()
            ->hasConfigFile()
            ->hasMigrations([
                'create_page_builder_templates_table',
            ]);
    }

    public function packageRegistered(): void
    {
        parent::packageRegistered();

        // Register the renderer as a singleton
        $this->app->singleton(PageBuilderRenderer::class, function ($app) {
            return new PageBuilderRenderer();
        });
    }

    public function packageBooted(): void
    {
        // Publish assets to public/vendor/filament-page-builder
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../resources/dist' => public_path('vendor/filament-page-builder'),
            ], "{$this->package->shortName()}-assets");

            // Publish seeders
            $this->publishes([
                __DIR__ . '/../src/Database/Seeders/DefaultTemplatesSeeder.php' => database_path('seeders/DefaultTemplatesSeeder.php'),
            ], "{$this->package->shortName()}-seeders");

            // Publish section views for customization
            $this->publishes([
                __DIR__ . '/../resources/views/sections' => resource_path('views/vendor/filament-page-builder/sections'),
            ], "{$this->package->shortName()}-views");
        }

        // Register assets with Filament - use asset() helper which loads from public/vendor
        FilamentAsset::register([
            Css::make('filament-page-builder-styles', asset('vendor/filament-page-builder/filament-page-builder.css')),
            Js::make('filament-page-builder-scripts', asset('vendor/filament-page-builder/filament-page-builder.js')),
        ], 'a6e6s/filament-page-builder');
    }
}
