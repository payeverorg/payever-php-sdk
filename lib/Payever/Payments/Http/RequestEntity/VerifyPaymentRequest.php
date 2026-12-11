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

use Payever\Sdk\Core\Http\MessageEntity\RequestEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\SellerEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Payment\VerifyEntity;

/**
 * This class represents Verify Payment Request Interface Entity
 *
 * @method int          getCode()
 * @method bool|null    getVerified()
 * @method SellerEntity getSeller()
 * @method VerifyEntity getVerify()
 * @method array        getCustom()
 * @method $this        setCode(int $code)
 * @method $this        setVerified(bool $verified)
 * @method $this        setCustom(array $custom)
 * @method $this        setSeller(SellerEntity|array|\stdClass $seller)
 * @method $this        setVerify(VerifyEntity|array|\stdClass $verify)
 */
class VerifyPaymentRequest extends RequestEntity
{
    /** @var int $code */
    protected $code;

    /** @var bool $verified */
    protected $verified;

    /** @var SellerEntity $seller */
    protected $seller;

    /** @var VerifyEntity $verify */
    protected $verify;

    /** @var array $custom */
    protected $custom;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'seller' => SellerEntity::class,
            'verify' => VerifyEntity::class,
        ];
    }
}
