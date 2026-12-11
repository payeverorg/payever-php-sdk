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

use Payever\Sdk\Core\Base\MessageEntityInterface;
use Payever\Sdk\Core\Helper\StringHelper;

/**
 * This class represents Dynamic Call Entity
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
#[\AllowDynamicProperties]
class DynamicEntity extends CallEntity
{
    /**
     * {@inheritdoc}
     */
    public function load($data): MessageEntityInterface
    {
        foreach ($data as $key => $value) {
            $property = StringHelper::camelize($key);

            $this->{$property} = $value;
        }

        return $this;
    }
}
