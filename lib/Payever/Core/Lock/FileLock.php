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

use UnexpectedValueException;

/**
 * This class represents FileLock
 */
class FileLock implements LockInterface
{
    public const SLEEP_MICROSECONDS = 100000;

    /** @var string $directory */
    private $directory;

    /**
     * Lock name => open handle of a held lock.
     *
     * @var resource[]
     */
    private $handles = [];

    /**
     * FileLock constructor.
     *
     * @param string $directory
     */
    public function __construct(string $directory)
    {
        if (!is_writable($directory)) {
            throw new UnexpectedValueException(sprintf('Directory %s is not writable', $directory));
        }

        $this->directory = $directory;
    }

    /**
     * Releases all locks still held by this instance.
     */
    public function __destruct()
    {
        foreach (array_keys($this->handles) as $lockName) {
            $this->releaseLock((string) $lockName);
        }
    }

    /**
     * @inheritdoc
     *
     * Continues without the lock if the lock file cannot be opened or the lock is not acquired within $timeout.
     */
    public function acquireLock(string $lockName, int $timeout): void
    {
        if (isset($this->handles[$lockName])) {
            return;
        }

        $filename = $this->getLockFileName($lockName);
        $deadline = microtime(true) + max(0, $timeout);
        while (true) {
            $handle = fopen($filename, 'c');
            if (!$handle || !$this->waitForLock($handle, $deadline)) {
                return;
            }

            // If the previous holder deleted the file during the wait, the lock is on a file no one else uses.
            if ($this->isCurrentFile($filename, $handle)) {
                $this->handles[$lockName] = $handle;

                return;
            }

            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    /**
     * @inheritdoc
     *
     * Deletes the lock file while still holding the lock, so the files do not pile up.
     * Waiters on the deleted file notice it in acquireLock() and lock the current file.
     */
    public function releaseLock(string $lockName): void
    {
        if (!isset($this->handles[$lockName])) {
            return;
        }

        // Windows cannot delete an open file, so the lock file is kept on that platform.
        if (DIRECTORY_SEPARATOR === '/') {
            unlink($this->getLockFileName($lockName));
        }
        flock($this->handles[$lockName], LOCK_UN);
        fclose($this->handles[$lockName]);
        unset($this->handles[$lockName]);
    }

    /**
     * Closes the handle if the lock is not acquired before $deadline.
     *
     * @param resource $handle
     * @param float    $deadline
     *
     * @return bool
     */
    private function waitForLock($handle, float $deadline): bool
    {
        while (!flock($handle, LOCK_EX | LOCK_NB)) {
            if (microtime(true) >= $deadline) {
                fclose($handle);

                return false;
            }

            usleep(self::SLEEP_MICROSECONDS);
        }

        return true;
    }

    /**
     * Returns whether $handle still points to the file at $filename (not deleted or replaced).
     *
     * @param string   $filename
     * @param resource $handle
     *
     * @return bool
     */
    private function isCurrentFile(string $filename, $handle): bool
    {
        clearstatcache(true, $filename);
        $pathStat = is_file($filename) ? stat($filename) : false;
        $handleStat = fstat($handle);

        return $pathStat && $handleStat
            && $pathStat['ino'] === $handleStat['ino']
            && $pathStat['dev'] === $handleStat['dev'];
    }

    /**
     * Returns the lock file path. The lock name is hashed so it never becomes part of the path.
     *
     * @param string $name
     *
     * @return string
     */
    private function getLockFileName(string $name): string
    {
        return $this->directory . DIRECTORY_SEPARATOR . 'payever_' . sha1($name) . '.lock';
    }
}
