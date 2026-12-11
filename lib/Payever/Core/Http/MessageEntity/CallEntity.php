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
use Payever\Sdk\Core\Enum\FieldType;

/**
 * This class represents Call Entity
 *
 * @method string          getId()
 * @method string          getStatus()
 * @method string          getType()
 * @method string          getBusinessId()
 * @method \DateTime|null  getCreatedAt()
 * @method $this           setId(string $id)
 * @method $this           setStatus(string $status)
 * @method $this           setType(string $type)
 * @method $this           setBusinessId(string $businessId)
 * @method $this           setCreatedAt(\DateTimeInterface|string|null $createdAt)
 *
 * @SuppressWarnings(PHPMD.ShortVariable)
 */
class CallEntity extends MessageEntity
{
    /** @var string $id */
    protected $id;

    /** @var string $status */
    protected $status;

    /** @var string $type */
    protected $type;

    /** @var string $businessId */
    protected $businessId;

    /** @var \DateTime|null $createdAt */
    protected $createdAt;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'createdAt' => FieldType::DATETIME,
        ];
    }
}
