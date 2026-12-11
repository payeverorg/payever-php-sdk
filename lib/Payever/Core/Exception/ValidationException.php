<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Exception
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Exception;

use Payever\Sdk\Core\Base\MessageEntity;
use Payever\Sdk\Core\Base\MessageEntityInterface;
use Payever\Sdk\Core\Validation\EntityValidator;

/**
 * Thrown when the request entity is not valid, e.g. required fields are missing. No request is sent.
 */
class ValidationException extends \RuntimeException implements PayeverException
{
    /** @var string[] $missingFields */
    private $missingFields = [];

    /**
     * @param MessageEntityInterface|null $entity
     *
     * @return self
     *
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public static function forEntity(?MessageEntityInterface $entity): self
    {
        // Entities with their own isValid() rules may be invalid without a missing field.
        $missingFields = $entity instanceof MessageEntity ? EntityValidator::getMissingFields($entity) : [];

        $message = 'Request entity is not valid';
        if ($missingFields) {
            $message .= sprintf(', missing required fields: %s', implode(', ', $missingFields));
        }

        $exception = new self($message);
        $exception->missingFields = $missingFields;

        return $exception;
    }

    /**
     * Returns the required fields of the entity that are not set.
     *
     * @return string[]
     */
    public function getMissingFields(): array
    {
        return $this->missingFields;
    }
}
