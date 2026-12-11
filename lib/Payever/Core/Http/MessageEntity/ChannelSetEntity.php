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
 * This class represents Channel Set Entity
 *
 * @method string         getId()
 * @method string         getName()
 * @method string         getSlug()
 * @method bool|null      getConfigured()
 * @method \DateTime|null getCreatedAt()
 * @method \DateTime|null getUpdatedAt()
 * @method string         getDiscr()
 * @method $this          setId(string $id)
 * @method $this          setName(string $name)
 * @method $this          setSlug(string $slug)
 * @method $this          setConfigured(bool|string $configured)
 * @method $this          setCreatedAt(\DateTimeInterface|string|null $createdAt)
 * @method $this          setUpdatedAt(\DateTimeInterface|string|null $updatedAt)
 * @method $this          setDiscr(string $discr)
 *
 * @SuppressWarnings(PHPMD.ShortVariable)
 */
class ChannelSetEntity extends MessageEntity
{
    /** @var string $id */
    protected $id;

    /** @var string $name */
    protected $name;

    /** @var string $slug */
    protected $slug;

    /** @var bool $configured */
    protected $configured;

    /** @var \DateTime|null $createdAt */
    protected $createdAt;

    /** @var \DateTime|null $updatedAt */
    protected $updatedAt;

    /** @var string $discr */
    protected $discr;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'configured' => FieldType::BOOL,
            'createdAt' => FieldType::DATETIME,
            'updatedAt' => FieldType::DATETIME,
        ];
    }
}
