<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Enum
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Enum;

use Payever\Sdk\Core\Base\EnumerableConstants;

/**
 * This class represents payever API Channel Sets
 */
class ChannelSet extends EnumerableConstants
{
    public const CHANNEL_ADVERTISING      = 'advertising';
    public const CHANNEL_API              = 'api';
    public const CHANNEL_CHECKOUT         = 'checkout';
    public const CHANNEL_DANDOMAIN        = 'dandomain';
    public const CHANNEL_ECONOMIC         = 'e-conomic';
    public const CHANNEL_FACEBOOK         = 'facebook';
    public const CHANNEL_FINANCE_EXPRESS  = 'finance_express';
    public const CHANNEL_JTL              = 'jtl';
    public const CHANNEL_MAGENTO          = 'magento';
    public const CHANNEL_MARKETING        = 'marketing';
    public const CHANNEL_OFFER            = 'offer';
    public const CHANNEL_OPENCART         = 'opencart';
    public const CHANNEL_OROCOMMERCE      = 'oro_commerce';
    public const CHANNEL_OTHER_SHOPSYSTEM = 'other_shopsystem';
    public const CHANNEL_OVERLAY          = 'overlay';
    public const CHANNEL_OVERLAY_BANNER   = 'overlay_banner';
    public const CHANNEL_OXID             = 'oxid';
    public const CHANNEL_PLENTYMARKETS    = 'plentymarkets';
    public const CHANNEL_PRESTA           = 'presta';
    public const CHANNEL_SHOPIFY          = 'shopify';
    public const CHANNEL_SHOPWARE         = 'shopware';
    public const CHANNEL_STORE            = 'store';
    public const CHANNEL_WEEBLY           = 'weebly';
    public const CHANNEL_WOOCOMMERCE      = 'woo_commerce';
    public const CHANNEL_XT_COMMERCE      = 'xt_commerce';
}
