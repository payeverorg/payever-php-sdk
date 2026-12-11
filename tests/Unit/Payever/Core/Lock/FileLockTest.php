<?php

namespace Payever\Tests\Unit\Payever\Core\Lock;

use Payever\Sdk\Core\Lock\FileLock;
use PHPUnit\Framework\TestCase;

/**
 * Class FileLockTest
 *
 * @see \Payever\Sdk\Core\Lock\FileLock
 */
class FileLockTest extends TestCase
{
    /** @var string */
    private $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'payever_lock_test_' . uniqid('', true);
        mkdir($this->directory);
    }

    protected function tearDown(): void
    {
        foreach ((array) glob($this->directory . DIRECTORY_SEPARATOR . '*') as $file) {
            unlink($file);
        }
        rmdir($this->directory);
    }

    public function testBadDirectory()
    {
        $this->expectException(\UnexpectedValueException::class);
        new FileLock('/wrong/dir');
    }

    public function testAcquireAndRelease()
    {
        $lock = new FileLock($this->directory);

        $start = microtime(true);
        $lock->acquireLock('stub', 2);
        $lock->releaseLock('stub');
        $lock->acquireLock('stub', 2);
        $lock->releaseLock('stub');

        $this->assertLessThan(1, microtime(true) - $start);
    }

    public function testReacquireBySameInstanceReturnsImmediately()
    {
        $lock = new FileLock($this->directory);

        $start = microtime(true);
        $lock->acquireLock('stub', 2);
        $lock->acquireLock('stub', 2);

        $this->assertLessThan(1, microtime(true) - $start);
        $lock->releaseLock('stub');
    }

    public function testSecondHolderContinuesAfterTimeoutWithoutTakingTheLock()
    {
        $holder = new FileLock($this->directory);
        $other = new FileLock($this->directory);
        $holder->acquireLock('stub', 1);

        $start = microtime(true);
        $other->acquireLock('stub', 1);
        $this->assertGreaterThanOrEqual(1, microtime(true) - $start);

        $other->releaseLock('stub');
        $this->assertTrue($this->isLockedByOther(), 'Holder must keep the lock');

        $holder->releaseLock('stub');
        $this->assertFalse($this->isLockedByOther());
    }

    public function testDifferentNamesDoNotBlockEachOther()
    {
        $first = new FileLock($this->directory);
        $second = new FileLock($this->directory);

        $first->acquireLock('a', 1);
        $second->acquireLock('b', 1);

        $first->releaseLock('a');
        $second->releaseLock('b');
        $this->assertTrue(true);
    }

    public function testReleaseOfLockNotHeldByInstanceDoesNotUnlockOthers()
    {
        $holder = new FileLock($this->directory);
        $other = new FileLock($this->directory);
        $holder->acquireLock('stub', 1);

        $other->releaseLock('stub');

        $this->assertTrue($this->isLockedByOther());
        $holder->releaseLock('stub');
    }

    public function testLockIsReleasedOnDestruct()
    {
        $holder = new FileLock($this->directory);
        $holder->acquireLock('stub', 1);
        $this->assertTrue($this->isLockedByOther());

        unset($holder);

        $this->assertFalse($this->isLockedByOther());
    }

    public function testLockNameCannotLeaveDirectory()
    {
        $lock = new FileLock($this->directory);
        $lock->acquireLock('../../escape/x', 1);

        $files = glob($this->directory . DIRECTORY_SEPARATOR . '*');
        $this->assertCount(1, $files);
        $this->assertRegExpCompat('/payever_[0-9a-f]{40}\.lock$/', $files[0]);

        $lock->releaseLock('../../escape/x');
    }

    public function testReleaseDeletesLockFile()
    {
        $lock = new FileLock($this->directory);
        $lock->acquireLock('stub', 1);
        $this->assertCount(1, glob($this->directory . DIRECTORY_SEPARATOR . '*.lock'));

        $lock->releaseLock('stub');

        $this->assertCount(0, glob($this->directory . DIRECTORY_SEPARATOR . '*.lock'));
    }

    public function testDestructDeletesLockFile()
    {
        $lock = new FileLock($this->directory);
        $lock->acquireLock('stub', 1);

        unset($lock);

        $this->assertCount(0, glob($this->directory . DIRECTORY_SEPARATOR . '*.lock'));
    }

    public function testLeftoverFileOfCrashedHolderIsReusedAndDeleted()
    {
        $lock = new FileLock($this->directory);
        $lock->acquireLock('stub', 1);
        $file = glob($this->directory . DIRECTORY_SEPARATOR . '*.lock')[0];
        $lock->releaseLock('stub');
        touch($file);

        $start = microtime(true);
        $lock->acquireLock('stub', 1);
        $this->assertLessThan(1, microtime(true) - $start);
        $this->assertTrue($this->isLockedByOther());

        $lock->releaseLock('stub');
        $this->assertFileNotExistsCompat($file);
    }

    public function testFileOfTimedOutWaiterIsNotDeleted()
    {
        $holder = new FileLock($this->directory);
        $other = new FileLock($this->directory);
        $holder->acquireLock('stub', 1);

        $other->acquireLock('stub', 0);
        $other->releaseLock('stub');

        $this->assertTrue($this->isLockedByOther(), 'Holder must keep its lock file');
        $holder->releaseLock('stub');
    }

    /**
     * @param string $file
     */
    private function assertFileNotExistsCompat($file)
    {
        clearstatcache();
        $this->assertFalse(file_exists($file), sprintf('%s must be deleted', $file));
    }

    /**
     * Probes the only lock file in the directory with a separate handle.
     *
     * @return bool
     */
    private function isLockedByOther()
    {
        $files = glob($this->directory . DIRECTORY_SEPARATOR . '*.lock');
        $this->assertLessThanOrEqual(1, count($files));
        if (!$files) {
            return false;
        }

        $handle = fopen($files[0], 'c');
        $locked = !flock($handle, LOCK_EX | LOCK_NB);
        if (!$locked) {
            flock($handle, LOCK_UN);
        }
        fclose($handle);

        return $locked;
    }

    /**
     * @param string $pattern
     * @param string $value
     */
    private function assertRegExpCompat($pattern, $value)
    {
        $this->assertSame(1, preg_match($pattern, $value), sprintf('%s does not match %s', $value, $pattern));
    }
}
