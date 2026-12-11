<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Core
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core;

use Exception;
use Payever\Sdk\Core\Base\ClientConfigurationInterface;
use Payever\Sdk\Core\Enum\ChannelSet;
use Payever\Sdk\Core\Exception\ConfigurationException;

/**
 * This class represents ClientConfiguration
 * The ClientConfiguration class manages API connection settings
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class ClientConfiguration implements ClientConfigurationInterface
{
    /** @var string $apiMode */
    protected $apiMode = self::API_MODE_LIVE;

    /** @var string $clientId */
    protected $clientId;

    /** @var string $clientSecret */
    protected $clientSecret;

    /** @var string $businessUuid */
    protected $businessUuid;

    /** @var string $channelSet */
    protected $channelSet = ChannelSet::CHANNEL_OTHER_SHOPSYSTEM;

    /** @var string $customSandboxUrl */
    protected $customSandboxUrl;

    /** @var string $customLiveUrl */
    protected $customLiveUrl;

    /** @var string $pluginVersion */
    protected $pluginVersion = '';

    /**
     * @param string|null $clientId
     * @param string|null $clientSecret
     * @param string|null $businessUuid
     */
    public function __construct(?string $clientId = null, ?string $clientSecret = null, ?string $businessUuid = null)
    {
        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
        $this->businessUuid = $businessUuid;
    }

    /**
     * {@inheritdoc}
     */
    public function getApiMode(): string
    {
        return $this->apiMode;
    }

    /**
     * @param string $apiMode
     *
     * @return $this
     *
     * @throws ConfigurationException If the mode is neither "live" nor "sandbox".
     */
    public function setApiMode(string $apiMode): self
    {
        $normalized = strtolower(trim($apiMode));

        if (!in_array($normalized, [self::API_MODE_LIVE, self::API_MODE_SANDBOX], true)) {
            throw new ConfigurationException(sprintf('API mode `%s` is not valid', $apiMode));
        }
        $this->apiMode = $normalized;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getClientId(): ?string
    {
        return $this->clientId;
    }

    /**
     * Sets Client ID
     *
     * @param string|null $clientId
     *
     * @return $this
     */
    public function setClientId(?string $clientId): self
    {
        $this->clientId = $clientId;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getClientSecret(): ?string
    {
        return $this->clientSecret;
    }

    /**
     * Sets Client Secret
     *
     * @param string|null $clientSecret
     *
     * @return $this
     */
    public function setClientSecret(?string $clientSecret): self
    {
        $this->clientSecret = $clientSecret;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getBusinessUuid(): ?string
    {
        return $this->businessUuid;
    }

    /**
     * Sets Business UUID
     *
     * @param string|null $businessUuid
     *
     * @return $this
     */
    public function setBusinessUuid(?string $businessUuid): self
    {
        $this->businessUuid = $businessUuid;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getChannelSet(): string
    {
        return $this->channelSet;
    }

    /**
     * Sets Channel set
     *
     * @param string|null $channelSet
     *
     * @return $this
     *
     * @throws Exception
     */
    public function setChannelSet(?string $channelSet = null): self
    {
        if (!in_array($channelSet, ChannelSet::enum(), true)) {
            throw new ConfigurationException(sprintf('Channel Set `%s` is not valid', $channelSet));
        }
        $this->channelSet = $channelSet;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getCustomSandboxUrl(): ?string
    {
        return $this->customSandboxUrl;
    }

    /**
     * @internal
     *
     * Sets Custom sandbox API URL for all packages at once
     *
     * @param string|null $customSandboxUrl
     *
     * @return $this
     */
    public function setCustomSandboxUrl(?string $customSandboxUrl): self
    {
        $this->customSandboxUrl = $customSandboxUrl;

        return $this;
    }

    /**
     * @inheritdoc
     */
    public function getCustomLiveUrl(): ?string
    {
        return $this->customLiveUrl;
    }

    /**
     * @internal
     *
     * Sets Custom live API URL for all packages at once
     *
     * @param string|null $customLiveUrl
     *
     * @return $this
     */
    public function setCustomLiveUrl(?string $customLiveUrl): self
    {
        $this->customLiveUrl = $customLiveUrl;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getPluginVersion(): string
    {
        return $this->pluginVersion;
    }

    /**
     * Sets the version of the plugin that uses the SDK.
     *
     * @param string $pluginVersion
     *
     * @return $this
     */
    public function setPluginVersion(string $pluginVersion): self
    {
        $this->pluginVersion = $pluginVersion;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getHash(): string
    {
        return md5($this->getClientId() . $this->getClientSecret());
    }

    /**
     * @inheritdoc
     */
    public function isLoaded(): bool
    {
        return
            $this->getClientId() &&
            $this->getClientSecret() &&
            $this->getBusinessUuid()
        ;
    }

    /**
     * @inheritdoc
     */
    public function assertLoaded(): void
    {
        if (!$this->isLoaded()) {
            throw new ConfigurationException(
                'Payever API client credentials (client_id, client_secret, business_uuid) are not set.'
            );
        }
    }
}
