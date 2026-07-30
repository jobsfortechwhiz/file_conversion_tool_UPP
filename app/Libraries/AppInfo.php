<?php

declare(strict_types=1);

namespace App\Libraries;

use CodeIgniter\CodeIgniter;

final class AppInfo
{
    /**
     * ---------------------------------------------------------
     * Application Information
     * ---------------------------------------------------------
     */

    public const NAME = 'TextToolkit';

    public const ENGINE = 'Universal Processing Platform';

    public const SHORT_NAME = 'UPP';

    public const VERSION = '0.1.0';

    public const API_VERSION = 'v1';

    public const AUTHOR = 'Priya Nigam';

    public const WEBSITE = 'https://localhost';

    /**
     * Application Name
     */
    public static function name(): string
    {
        return self::NAME;
    }

    /**
     * Engine Name
     */
    public static function engine(): string
    {
        return self::ENGINE;
    }

    /**
     * Short Name
     */
    public static function shortName(): string
    {
        return self::SHORT_NAME;
    }

    /**
     * Version
     */
    public static function version(): string
    {
        return self::VERSION;
    }

    /**
     * API Version
     */
    public static function apiVersion(): string
    {
        return self::API_VERSION;
    }

    /**
     * Author
     */
    public static function author(): string
    {
        return self::AUTHOR;
    }

    /**
     * Website
     */
    public static function website(): string
    {
        return self::WEBSITE;
    }

    /**
     * PHP Version
     */
    public static function phpVersion(): string
    {
        return PHP_VERSION;
    }

    /**
     * CodeIgniter Version
     */
    public static function ciVersion(): string
    {
        return CodeIgniter::CI_VERSION;
    }

    /**
     * Environment
     */
    public static function environment(): string
    {
        return ENVIRONMENT;
    }
}