<?php

/**
 * PHP version 7.1 and later
 *
 * @category  RequestEntity
 * @package   Payever\Payments
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Payments\Http\RequestEntity;

use Payever\Sdk\Core\Enum\FieldType;
use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;

/**
 * This class represents Update Reference Payment Request Interface Entity
 *
 * @method string getReference()
 * @method $this  setReference(string $reference)
 */
class UpdateReferenceRequest extends RequestEntity
{
    /** @var string $reference */
    protected $reference;

    /**
     * {@inheritdoc}
     */
    public function getRequiredFields(): array
    {
        return ['reference'];
    }

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'reference' => FieldType::STRING,
        ];
    }
}
