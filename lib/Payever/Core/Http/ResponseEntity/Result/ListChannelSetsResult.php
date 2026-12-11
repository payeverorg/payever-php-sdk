<?php

/**
 * PHP version 7.1 and later
 *
 * @category  ResponseEntity
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Http\ResponseEntity\Result;

use Payever\Sdk\Core\Enum\FieldType;
use Payever\Sdk\Core\Http\MessageEntity\ChannelSetEntity;
use Payever\Sdk\Core\Http\MessageEntity\ResultEntity;

/**
 * This class represents List Channel Sets Result Entity
 *
 * @method string             getId()
 * @method string             getUuid()
 * @method string             getChannelType()
 * @method ChannelSetEntity[] getChannelSets()
 * @method bool|null          getEnabled()
 * @method $this              setId(string $id)
 * @method $this              setUuid(string $uuid)
 * @method $this              setChannelType(string $channelType)
 * @method $this              setChannelSets(ChannelSetEntity[]|array|null $channelSets)
 * @method $this              setEnabled(bool|string $enabled)
 *
 * @SuppressWarnings(PHPMD.ShortVariable)
 */
class ListChannelSetsResult extends ResultEntity
{
    /** @var string $id */
    protected $id;

    /** @var string $uuid */
    protected $uuid;

    /** @var string $channelType */
    protected $channelType;

    /** @var ChannelSetEntity[] $channelSets */
    protected $channelSets;

    /** @var bool $enabled */
    protected $enabled;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'channelSets' => [ChannelSetEntity::class, []],
            'enabled' => FieldType::BOOL,
        ];
    }
}
