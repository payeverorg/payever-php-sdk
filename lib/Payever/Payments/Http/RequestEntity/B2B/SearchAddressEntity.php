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

namespace Payever\Sdk\Payments\Http\RequestEntity\B2B;

use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;

/**
 * This class represents Address Entity
 *
 * @method string getCountry()
 * @method $this  setCountry(string $country)
 */
class SearchAddressEntity extends RequestEntity
{
    /** @var string $country */
    protected $country;

    /**
     * {@inheritdoc}
     */
    public function getRequiredFields(): array
    {
        return [
            'country'
        ];
    }
}
