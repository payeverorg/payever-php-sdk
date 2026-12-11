<?php

namespace Payever\Tests\Unit\Payever\Core\Lock;

use Payever\Sdk\Core\Lock\MySQLLock;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

/**
 * Class MySQLLockTest
 *
 * @see \Payever\Sdk\Core\Lock\MySQLLock
 */
class MySQLLockTest extends TestCase
{
    private const LOCK_NAME = 'stub_lock';

    private const DATABASE_NAME = 'stub_database';

    /** The name MySQL must see: database-scoped, without quote marks. */
    private const EXPECTED_LOCK_NAME = 'stub_database.stub_lock';

    /** @var \PDO|MockObject */
    private $pdo;

    /** @var MySQLLock */
    private $mysqlLock;

    /** @var array [SQL, parameters] of each executed statement, in order. */
    private $executed = [];

    /** @var int */
    private $getLockResult = 1;

    /**
     * @inheritDoc
     */
    public function setUp(): void
    {
        $this->pdo = $this->createMock(\PDO::class);
        $this->mysqlLock = new MySQLLock($this->pdo);

        /** @var \PDOStatement|MockObject $databaseStatement */
        $databaseStatement = $this->createMock(\PDOStatement::class);
        $databaseStatement->method('fetchColumn')->willReturn(static::DATABASE_NAME);

        // The database name is read once and reused for every lock call.
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT DATABASE()')
            ->willReturn($databaseStatement);

        // The name is bound as a parameter, so quoting it would put the quote marks into the lock name.
        $this->pdo->expects($this->never())->method('quote');
        $this->pdo->expects($this->never())->method('exec');

        $this->pdo->method('prepare')->willReturnCallback(function ($sql) {
            /** @var \PDOStatement|MockObject $statement */
            $statement = $this->createMock(\PDOStatement::class);
            $statement->method('execute')->willReturnCallback(function (array $params) use ($sql) {
                $this->executed[] = [$sql, $params];

                return true;
            });
            $statement->method('fetch')->willReturnCallback(function () {
                return [$this->getLockResult];
            });

            return $statement;
        });
    }

    public function testAcquireLock()
    {
        $this->mysqlLock->acquireLock(static::LOCK_NAME, 5);

        $this->assertSame(
            [['SELECT GET_LOCK(?,?)', [static::EXPECTED_LOCK_NAME, 5]]],
            $this->executed
        );
    }

    public function testAcquireLockCaseException()
    {
        $this->getLockResult = 0;

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unable to acquire lock with name ' . static::LOCK_NAME);

        $this->mysqlLock->acquireLock(static::LOCK_NAME, 5);
    }

    public function testReleaseLock()
    {
        $this->mysqlLock->releaseLock(static::LOCK_NAME);

        $this->assertSame(
            [['SELECT RELEASE_LOCK(?)', [static::EXPECTED_LOCK_NAME]]],
            $this->executed
        );
    }

    public function testAcquireAndReleaseUseTheSameLockName()
    {
        $this->mysqlLock->acquireLock(static::LOCK_NAME, 5);
        $this->mysqlLock->releaseLock(static::LOCK_NAME);

        $this->assertCount(2, $this->executed);
        $this->assertSame($this->executed[0][1][0], $this->executed[1][1][0]);
        $this->assertSame(static::EXPECTED_LOCK_NAME, $this->executed[1][1][0]);
    }
}
