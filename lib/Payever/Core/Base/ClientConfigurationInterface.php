<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Base
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Base;

use Payever\Sdk\Core\Exception\ConfigurationException;

/**
 * Interface describes functions of ClientConfiguration
 */
interface ClientConfigurationInterface
{
    public const API_MODE_LIVE = 'live';

    public const API_MODE_SANDBOX = 'sandbox';

    /**
     * @return string
     */
    public function getApiMode(): string;

    /**
     * Returns Client ID
     *
     * @return string|null
     */
    public function getClientId(): ?string;

    /**
     * Returns Client Secret
     *
     * @return string|null
     */
    public function getClientSecret(): ?string;

    /**
     * Returns Business UUID
     *
     * @return string|null
     */
    public function getBusinessUuid(): ?string;

    /**
     * Returns Channel Set
     *
     * @return string
     */
    public function getChannelSet(): string;

    /**
     * Returns custom sandbox API URL
     *
     * @internal
     *
     * @return string|null
     */
    public function getCustomSandboxUrl(): ?string;

    /**
     * Returns custom live API URL
     *
     * @internal
     *
     * @return string|null
     */
    public function getCustomLiveUrl(): ?string;

    /**
     * Returns the version of the plugin that uses the SDK, e.g. for APM metadata.
     *
     * @return string Empty if not set.
     */
    public function getPluginVersion(): string;

    /**
     * Returns Configuration Hash
     *
     * @return string
     */
    public function getHash(): string;

    /**
     * Returns if Configuration is loaded successfully
     *
     * @return bool
     */
    public function isLoaded(): bool;

    /**
     * Throws exception when not loaded
     *
     * @throws ConfigurationException
     *
     * @return void
     */
    public function assertLoaded(): void;
}
