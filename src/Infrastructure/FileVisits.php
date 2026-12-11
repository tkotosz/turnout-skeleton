<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Domain\Visits;
use RuntimeException;

/**
 * Visits counted in a JSON file (`{"ada": 3}`), locked while a visit is counted, so two requests
 * at once count two visits. The file and its folder are made at the first visit.
 */
final readonly class FileVisits implements Visits
{
    public function __construct(private string $file)
    {
    }

    public function count(string $name): int
    {
        $folder = dirname($this->file);
        if (!is_dir($folder) && !mkdir($folder, 0o777, true) && !is_dir($folder)) {
            throw new RuntimeException("Cannot make $folder");
        }
        $handle = fopen($this->file, 'c+');
        if ($handle === false || !flock($handle, LOCK_EX)) {
            throw new RuntimeException("Cannot open $this->file");
        }
        try {
            $counts = $this->read($handle);
            $counts[$name] = ($counts[$name] ?? 0) + 1;
            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, json_encode($counts, JSON_THROW_ON_ERROR));

            return $counts[$name];
        } finally {
            flock($handle, LOCK_UN);
            fclose($handle);
        }
    }

    /**
     * @param resource $handle
     * @return array<string, int<1, max>>
     */
    private function read($handle): array
    {
        $json = stream_get_contents($handle);
        if ($json === false || $json === '') {
            return [];
        }
        $counts = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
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
