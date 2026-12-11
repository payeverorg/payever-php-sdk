<?php

/**
 * PHP version 7.1 and later
 *
 * @category  API
 * @package   Payever
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk;

// @codeCoverageIgnoreStart
// phpcs:disable PSR1.Files.SideEffects
define('PEI_CORE_VERSION', '1.0.0');
define('PEI_CORE_MAJOR_VERSION', 1);
define('PEI_CORE_MINOR_VERSION', 0);
define('PEI_CORE_RELEASE_VERSION', 0);

define('PEI_NAMESPACE', 'Payever\Sdk');

if (version_compare(PHP_VERSION, '7.1.0', '<')) {
    throw new \RuntimeException('payever SDK requires PHP version 7.1 or higher.');
}
// @codeCoverageIgnoreEnd
// phpcs:enable PSR1.Files.SideEffects

/**
 * Class for payever API Main Engine
 */
class Engine
{
    public const SDK_VERSION = PEI_CORE_VERSION;

    /** @var bool $registered */
    protected static $registered = false;

    /**
     * @return void
     */
    public static function registerAutoloader(): void
    {
        if (!self::$registered) {
            self::$registered = spl_autoload_register(
                function ($className) {
                    if (strncmp(PEI_NAMESPACE, $className, strlen(PEI_NAMESPACE)) !== 0) {
                        return;
                    }

                    $class = substr($className, strlen(PEI_NAMESPACE));

                    $filePath = sprintf(
                        '%s%s.php',
                        __DIR__,
                        str_replace('\\', DIRECTORY_SEPARATOR, $class)
                    );

                    if (file_exists($filePath)) {
                        require_once $filePath;
                    }
                },
                true,
                true
            );
        }
    }
}
