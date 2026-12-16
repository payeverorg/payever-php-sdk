<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Base
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Base;

/**
 * Interface describes functions of Message Entity
 */
interface MessageEntityInterface
{
    /**
     * Creates the entity and loads the given data
     *
     * @param array|object $data
     */
    public function __construct($data = null);

    /**
     * Loads data into the entity
     *
     * @param array|object $data
     *
     * @return $this
     */
    public function load($data): MessageEntityInterface;

    /**
     * Returns string representation
     *
     * @return string
     */
    public function toString(): string;

    /**
     * Returns array representation
     *
     * @return array
     */
    public function toArray(): array;

    /**
     * Checks that the entity has no data, as toArray() serializes it: no field is set.
     *
     * @return bool
     */
    public function isEmpty(): bool;

    /**
     * Returns the fields that must be set for isValid(), named as in the API.
     *
     * @return string[]
     */
    public function getRequiredFields(): array;

    /**
     * Returns whether the entity is valid.
     *
     * @return bool
     */
    public function isValid(): bool;
}
