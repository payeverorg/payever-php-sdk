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
use Payever\Sdk\Payments\Enum\Settlement\Format;
use Payever\Sdk\Payments\Http\MessageEntity\Settlement\FieldEntity;
use Payever\Sdk\Payments\Http\MessageEntity\Settlement\FilterEntity;

/**
 * @method FieldEntity[] getFields()
 * @method FilterEntity  getFilter()
 * @method string        getFormat()
 * @method self          setFormat(string $format)
 * @method $this         setFields(FieldEntity[]|array|null $fields)
 * @method $this         setFilter(FilterEntity|array|\stdClass $filter)
 */
class CreateSettlementReportRequest extends RequestEntity
{
    /** @var FilterEntity $filter */
    protected $filter;

    /** @var FieldEntity[] $fields */
    protected $fields;

    /** @var string $format */
    protected $format;

    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return [
            'fields' => [FieldEntity::class],
            'filter' => FilterEntity::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function getRequiredFields(): array
    {
        return [
            'filter',
            'format'
        ];
    }

    /**
     * {@inheritdoc}
     *
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public function isValid(): bool
    {
        $hasValidFormat = in_array($this->format, Format::enum(), true);

        return parent::isValid() && $hasValidFormat;
    }
}
