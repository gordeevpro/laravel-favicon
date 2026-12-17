<?php

namespace GordeevPro\StarterKit\Favicon;

use Illuminate\Support\ServiceProvider;

class FaviconServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $root = dirname(__DIR__, 1);
        $this->loadTranslationsFrom($root.'/resources/lang', 'gsk-favicon');
    }
}
