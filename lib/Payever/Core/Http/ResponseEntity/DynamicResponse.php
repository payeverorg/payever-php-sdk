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

namespace Payever\Sdk\Core\Http\ResponseEntity;

use Payever\Sdk\Core\Base\MessageEntityInterface;
use Payever\Sdk\Core\Helper\StringHelper;
use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;

/**
 * This class represents Dynamic ResponseInterface Entity
 *
 * @SuppressWarnings(PHPMD.StaticAccess)
 */
#[\AllowDynamicProperties]
class DynamicResponse extends ResponseEntity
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
