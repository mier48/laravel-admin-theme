<?php

namespace Mier48\LaravelAdminTheme\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array generateMenu()
 * @method static array|null getResource(string $name)
 * @method static bool hasResource(string $name)
 * @method static \Illuminate\Support\Collection resources()
 *
 * @see \Mier48\LaravelAdminTheme\AdminThemeManager
 */
class AdminTheme extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'admin-theme';
    }
}
