<?php

/**
 * PHP version 7.1 and later
 *
 * @category  MessageEntity
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Http\MessageEntity\Settlement;

use Payever\Sdk\Core\Base\MessageEntity;

/**
 * @method string getField()
 * @method string getAlias()
 * @method self   setField(string $field)
 * @method self   setAlias(string $alias)
 */
class FieldEntity extends MessageEntity
{
    /** @var string $field */
    protected $field;

    /** @var string $alias */
    protected $alias;

    /**
     * {@inheritdoc}
     */
    public function getRequiredFields(): array
    {
        return [
            'field',
        ];
    }
}
