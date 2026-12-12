<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Application\VisitsOf\ReadModel\VisitCount;
use App\Application\VisitsOf\ReadModel\VisitCounts;
use App\Domain\VisitorName;
use App\Domain\Visits;
use RuntimeException;
use Safe\Exceptions\FilesystemException;
use Safe\Exceptions\SafeExceptionInterface;

use function Safe\fclose;
use function Safe\flock;
use function Safe\fopen;
use function Safe\ftruncate;
use function Safe\fwrite;
use function Safe\json_decode;
use function Safe\json_encode;
use function Safe\mkdir;
use function Safe\rewind;
use function Safe\stream_get_contents;

/**
 * Visits counted in a JSON file (`{"ada": 3}`), locked while a visit is counted, so two requests
 * at once count two visits; and read from it, for `VisitsOf` (its read model). The file and its
 * folder are made at the first visit. PHP's functions are called as their `Safe\` versions, which
 * throw where PHP's return false; whatever fails is the store being down, as `Visits` says: a
 * RuntimeException naming the file.
 */
final readonly class FileVisits implements Visits, VisitCounts
{
    public function __construct(private string $file)
    {
    }

    public function count(VisitorName $visitor): int
    {
        $name = $visitor->asString();
        try {
            $this->makeFolder();
            $handle = fopen($this->file, 'c+');
            flock($handle, LOCK_EX);
            try {
                $counts = $this->read($handle);
                $counts[$name] = ($counts[$name] ?? 0) + 1;
                ftruncate($handle, 0);
                rewind($handle);
                fwrite($handle, json_encode($counts));

                return $counts[$name];
            } finally {
                flock($handle, LOCK_UN);
                fclose($handle);
            }
        } catch (SafeExceptionInterface $failed) {
            throw new RuntimeException(
                "Visits can't be counted in $this->file: {$failed->getMessage()}",
                previous: $failed,
            );
        }
    }

    public function of(VisitorName $name): VisitCount
    {
        if (!is_file($this->file)) {
            return new VisitCount($name->asString(), 0);
        }
        try {
            $handle = fopen($this->file, 'r');
            flock($handle, LOCK_SH);
            try {
                return new VisitCount($name->asString(), $this->read($handle)[$name->asString()] ?? 0);
            } finally {
                flock($handle, LOCK_UN);
                fclose($handle);
            }
        } catch (SafeExceptionInterface $failed) {
            throw new RuntimeException(
                "Visits can't be read in $this->file: {$failed->getMessage()}",
                previous: $failed,
            );
        }
    }

    /** @throws FilesystemException */
    private function makeFolder(): void
    {
        $folder = dirname($this->file);
        if (is_dir($folder)) {
            return;
        }
        try {
            mkdir($folder, 0o777, true);
        } catch (FilesystemException $failed) {
            if (!is_dir($folder)) { // made at the same time by another request is fine
                throw $failed;
            }
        }
    }

    /**
     * @param resource $handle
     * @return array<string, int<1, max>>
     * @throws SafeExceptionInterface
     */
    private function read($handle): array
    {
        $json = stream_get_contents($handle);
        if ($json === '') {
            return [];
        }
        $counts = json_decode($json, true);
        if (!is_array($counts)) {
            throw new RuntimeException("$this->file is not a JSON object");
        }
        $valid = [];
        foreach ($counts as $known => $count) {
            if (!is_int($count) || $count < 1) {
                throw new RuntimeException("$this->file counts \"$known\" wrong");
            }
            $valid[(string) $known] = $count;
        }

        return $valid;
    }
}
