<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Core
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core;

use Payever\Sdk\Core\Base\CommonApiClientInterface;
use Payever\Sdk\Core\Base\OauthTokenInterface;
use Payever\Sdk\Core\Base\ResponseInterface;
use Payever\Sdk\Core\Http\RequestBuilder;
use Payever\Sdk\Core\Http\ResponseEntity\GetCurrenciesResponse;
use Payever\Sdk\Core\Http\ResponseEntity\ListChannelSetsResponse;

/**
 * This class represents the payever Common API Connector.
 * It covers endpoints that are not specific to one payever product (currencies, channel sets).
 */
class CommonApiClient extends ApiClient implements CommonApiClientInterface
{
    public const SUB_URL_LIST_CHANNEL_SETS = 'api/shop/oauth/{businessUuid}/channel-sets';
    public const SUB_URL_CURRENCY          = 'api/rest/v1/currency';

    /**
     * {@inheritdoc}
     */
    public function getCurrenciesRequest(string $lang = ''): ResponseInterface
    {
        $url = $this->url(self::SUB_URL_CURRENCY) . (empty($lang) ? '' : '?_locale=' . rawurlencode($lang));

        $request = RequestBuilder::get()
            ->setUrl($url)
            ->setResponseEntity(new GetCurrenciesResponse())
            ->build();

        return $this->send($request);
    }

    /**
     * {@inheritdoc}
     */
    public function listChannelSetsRequest(string $businessUuid): ResponseInterface
    {
        $request = RequestBuilder::get()
            ->setUrl($this->url(self::SUB_URL_LIST_CHANNEL_SETS, $businessUuid))
            ->setResponseEntity(new ListChannelSetsResponse())
            ->build();

        return $this->send($request, OauthTokenInterface::SCOPE_PAYMENT_INFO);
    }
}
