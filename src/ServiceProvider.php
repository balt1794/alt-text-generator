<?php

namespace Balt1794\AltTextGenerator;

use Balt1794\AltTextGenerator\Actions\GenerateAltText;
use Statamic\Providers\AddonServiceProvider;

class ServiceProvider extends AddonServiceProvider
{
    protected $actions = [
        GenerateAltText::class,
    ];

    protected $scripts = [
        __DIR__.'/../resources/js/cp.js',
    ];

    public function bootAddon()
    {
        $this->publishes([
            __DIR__.'/../config/alt-text-generator.php' => config_path('alt-text-generator.php'),
        ], 'alt-text-generator-config');
    }

    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/alt-text-generator.php', 'alt-text-generator');
    }
}
