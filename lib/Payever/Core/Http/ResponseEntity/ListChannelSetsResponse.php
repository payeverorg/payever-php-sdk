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

use Payever\Sdk\Core\Http\MessageEntity\ResponseEntity;
use Payever\Sdk\Core\Http\ResponseEntity\Result\ListChannelSetsResult;

/**
 * This class represents List Channel Sets ResponseInterface Entity
 *
 * @method array|ListChannelSetsResult[] getResult()
 * @method $this                         setResult(ListChannelSetsResult[]|array|null $result)
 */
class ListChannelSetsResponse extends ResponseEntity
{
    /**
     * {@inheritdoc}
     */
    protected function getFieldTypes(): array
    {
        return array_merge(parent::getFieldTypes(), [
            'result' => [ListChannelSetsResult::class, []],
        ]);
    }
}
