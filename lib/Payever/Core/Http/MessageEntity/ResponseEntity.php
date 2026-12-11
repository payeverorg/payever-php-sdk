<?php

/**
 * PHP version 7.1 and later
 *
 * @category  MessageEntity
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Http\MessageEntity;

use Payever\Sdk\Core\Base\MessageEntity;

/**
 * This class represents Response Entity
 *
 * @method CallEntity        getCall()
 * @method string            getError()
 * @method string            getErrorDescription()
 * @method ResultEntity      getResult()
 * @method $this             setCall(CallEntity|array|object|null $call)
 * @method $this             setResult(ResultEntity|array|object|null $result)
 *
 * @SuppressWarnings(PHPMD.NumberOfChildren)
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
class ResponseEntity extends MessageEntity
{
    public const EMPTY_ENTITY_ON_NULL = true;

    /** @var CallEntity|null $call */
    protected $call;

    /** @var ResultEntity|array|null $result */
    protected $result;

    /** @var string $error */
    protected $error;

    /** @var string $errorDescription */
    protected $errorDescription;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'call' => CallEntity::class,
            'result' => ResultEntity::class,
        ];
    }

    /**
     * Sets Error Property
     *
     * @param array|object|string $error
     *
     * @return $this
     */
    public function setError($error): self
    {
        if (is_array($error) || is_object($error)) {
            $error = json_encode($error);
        }

        $this->error = $error;

        return $this;
    }

    /**
     * @param mixed  $data
     * @param string $key
     *
     * @return bool
     */
    public function hasKey($data, string $key): bool
    {
        if (is_object($data)) {
            return property_exists($data, $key);
        }

        return is_array($data) && array_key_exists($key, $data);
    }

    /**
     * Sets ErrorDescription Property
     *
     * @param array|object|string $errorDescription
     *
     * @return $this
     */
    public function setErrorDescription($errorDescription): self
    {
        if (is_array($errorDescription) || is_object($errorDescription)) {
            $errorDescription = json_encode($errorDescription);
        }

        $this->errorDescription = $errorDescription;

        return $this;
    }

    /**
     * Returns if Entity is successful
     *
     * @return bool
     */
    public function isSuccessful(): bool
    {
        return empty($this->error);
    }

    /**
     * Returns if Entity is failed
     *
     * @return bool
     */
    public function isFailed(): bool
    {
        return !$this->isSuccessful();
    }
}
