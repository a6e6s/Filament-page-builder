<?php

declare(strict_types=1);

namespace A6e6s\FilamentPageBuilder;

use Filament\Contracts\Plugin;
use Filament\Panel;

class FilamentPageBuilderPlugin implements Plugin
{
    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        return filament(app(static::class)->getId());
    }

    public function getId(): string
    {
        return 'filament-page-builder';
    }

    public function register(Panel $panel): void
    {
        //
    }

    public function boot(Panel $panel): void
    {
        // Assets are registered in the service provider
    }
}
