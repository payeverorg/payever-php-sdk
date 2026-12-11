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
 * This class represents Company Entity
 *
 * @method string                  getName()
 * @method SearchCustomEntity|null getCustom()
 * @method $this                   setName(string $name)
 * @method $this                   setCustom(SearchCustomEntity|array|\stdClass $custom)
 */
class SearchCompanyEntity extends RequestEntity
{
    /** @var string $name */
    protected $name;

    /** @var SearchCustomEntity $custom */
    protected $custom;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'custom' => SearchCustomEntity::class,
        ];
    }

    /**
     * Returns name, unless the company is looked up by its ID in custom.
     *
     * @return string[]
     */
    public function getRequiredFields(): array
    {
        return $this->custom ? [] : ['name'];
    }
}
