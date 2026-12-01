<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class ErrorSuppressionServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        if (PHP_VERSION_ID < 80400) {
            return;
        }

        error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        if (PHP_VERSION_ID < 80400) {
            return;
        }

        // Belt-and-suspenders if something restores E_DEPRECATED later
        set_error_handler(static function ($errno, $message, $file, $line) {
            if ($errno === E_DEPRECATED || $errno === E_USER_DEPRECATED) {
                return true;
            }

            return false;
        }, E_DEPRECATED | E_USER_DEPRECATED);
    }
}
