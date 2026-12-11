<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Authorization
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Authorization;

use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\Helper\StringHelper;
use UnexpectedValueException;

/**
 * This class represents payever oAuth OauthToken
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class OauthToken implements OauthTokenInterface
{
    /**
     * How long refresh_token should be considered valid (in seconds)
     */
    public const REFRESH_TOKEN_LIFETIME = 864000;

    /**
     * How long access_token should be considered valid (in seconds)
     *
     * This will save us from errors caused by heavy network latency and other delay factors
     */
    public const ACCESS_TOKEN_LIFETIME = 3540;

    /** @var string $accessToken */
    protected $accessToken;

    /** @var string $refreshToken */
    protected $refreshToken;

    /** @var int $createdAt */
    protected $createdAt;

    /** @var int $updatedAt */
    protected $updatedAt;

    /** @var string $scope */
    protected $scope;

    /**
     * OauthToken constructor with optional autoload
     *
     * @param array|null $params OauthToken params
     *
     * @throws \Exception
     */
    public function __construct($params = null)
    {
        $this->createdAt = time();

        if ($params) {
            $this->load($params);
        }
    }

    /**
     * {@inheritdoc}
     *
     * @throws UnexpectedValueException If the JSON string cannot be decoded.
     */
    public function load($params): OauthTokenInterface
    {
        if (is_string($params)) {
            $params = json_decode($params);

            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new UnexpectedValueException(json_last_error_msg(), json_last_error());
            }
        }

        foreach ($params as $key => $value) {
            $function = StringHelper::camelize('set_' . $key);

            if (method_exists($this, $function)) {
                $this->{$function}($value);
            }
        }

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getHash(): string
    {
        return md5(json_encode($this->getParams()));
    }

    /**
     * {@inheritdoc}
     */
    public function isExpired(): bool
    {
        return $this->getAccessToken() && $this->getExpiresIn() <= 0;
    }

    /**
     * {@inheritdoc}
     */
    public function isRefreshable(): bool
    {
        // Without a refresh token the refresh request is invalid, so a new token must be obtained.
        if (!$this->getRefreshToken() || !$this->getUpdatedAt()) {
            return false;
        }

        return time() - $this->getUpdatedAt() < self::REFRESH_TOKEN_LIFETIME;
    }

    /**
     * {@inheritdoc}
     */
    public function getParams(): array
    {
        return [
            'scope'         => $this->scope,
            'access_token'  => $this->accessToken,
            'refresh_token' => $this->refreshToken,
            'created_at'    => $this->createdAt,
            'updated_at'    => $this->updatedAt,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function getExpiresIn(): int
    {
        if ($this->getUpdatedAt()) {
            return max(0, ($this->getUpdatedAt() - time()) + self::ACCESS_TOKEN_LIFETIME);
        }

        return 0;
    }

    /**
     * {@inheritdoc}
     */
    public function getUpdatedAt(): ?int
    {
        return $this->updatedAt;
    }

    /**
     * {@inheritdoc}
     */
    public function getCreatedAt(): int
    {
        return $this->createdAt;
    }

    /**
     * {@inheritdoc}
     */
    public function getRefreshToken(): ?string
    {
        return $this->refreshToken;
    }

    /**
     * {@inheritdoc}
     */
    public function getAccessToken(): ?string
    {
        return $this->accessToken;
    }

    /**
     * {@inheritdoc}
     */
    public function getScope(): ?string
    {
        return $this->scope;
    }

    /**
     * {@inheritdoc}
     */
    public static function getScopes(): array
    {
        return [
            static::SCOPE_PAYMENT_ACTIONS,
            static::SCOPE_CREATE_PAYMENT,
            static::SCOPE_PAYMENT_INFO,
        ];
    }

    /**
     * @inheritdoc
     */
    public static function getGrandTypes(): array
    {
        return [
            static::GRAND_TYPE_REFRESH_TOKEN,
            static::GRAND_TYPE_OBTAIN_TOKEN,
        ];
    }

    /**
     * Sets Updated At
     *
     * @param int|null $updatedAt
     *
     * @return static
     */
    public function setUpdatedAt(?int $updatedAt = null): OauthTokenInterface
    {
        $this->updatedAt = $updatedAt ?: time();

        return $this;
    }

    /**
     * Sets Created At
     *
     * @param int|null $createdAt
     *
     * @return static
     */
    public function setCreatedAt(?int $createdAt = null): self
    {
        $this->createdAt = $createdAt ?: time();

        return $this;
    }

    /**
     * Sets Refresh OauthToken
     *
     * @param string|null $refreshToken
     *
     * @return static
     */
    public function setRefreshToken(?string $refreshToken): self
    {
        $this->refreshToken = $refreshToken;

        return $this;
    }

    /**
     * Sets Access OauthToken
     *
     * @param string|null $accessToken
     *
     * @return static
     */
    public function setAccessToken(?string $accessToken): self
    {
        $this->accessToken = $accessToken;

        return $this;
    }

    /**
     * Sets Scope
     *
     * @param string|null $scope
     *
     * @return static
     */
    public function setScope(?string $scope): self
    {
        $this->scope = $scope;

        return $this;
    }
}
