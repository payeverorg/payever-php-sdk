<?php

/**
 * PHP version 7.1 and later
 *
 * @category  Lock
 * @package   Payever\Core
 * @author    payever GmbH <service@payever.de>
 * @copyright 2017-2026 payever GmbH
 * @license   MIT <https://opensource.org/licenses/MIT>
 * @link      https://docs.payever.org/api/payments/v3/getting-started-v3
 */

namespace Payever\Sdk\Core\Lock;

use RuntimeException;

/**
 * This class represents MySQLLock
 */
class MySQLLock implements LockInterface
{
    /** @var \PDO $pdo */
    private $pdo;

    /** @var string|null $currentDatabase */
    private $currentDatabase;

    /**
     * @param \PDO $pdo
     */
    public function __construct(\PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * @inheritdoc
     *
     * @throws RuntimeException
     */
    public function acquireLock(string $lockName, int $timeout): void
    {
        $statement = $this->pdo->prepare("SELECT GET_LOCK(?,?)");

        $statement->execute([
            $this->prepareLockName($lockName),
            $timeout,
        ]);

        $result = $statement->fetch(\PDO::FETCH_NUM);

        if ($result[0] != 1) {
            throw new RuntimeException(sprintf('Unable to acquire lock with name %s', $lockName));
        }
    }

    /**
     * @inheritdoc
     */
    public function releaseLock(string $lockName): void
    {
        $statement = $this->pdo->prepare('SELECT RELEASE_LOCK(?)');

        $statement->execute([$this->prepareLockName($lockName)]);
    }

    /**
     * Returns the lock name scoped to the current database. It is bound as a query parameter, so it is not quoted.
     *
     * @param string $lockName
     *
     * @return string
     */
    private function prepareLockName(string $lockName): string
    {
        return "{$this->getCurrentDatabase()}.{$lockName}";
    }

    /**
     * @return string|null
     */
    private function getCurrentDatabase(): ?string
    {
        if (null === $this->currentDatabase) {
            $this->currentDatabase = $this->pdo->query('SELECT DATABASE()')->fetchColumn();
        }

        return $this->currentDatabase;
    }
}
