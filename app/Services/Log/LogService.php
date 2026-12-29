<?php

namespace App\Services\Log;

use App\Services\BaseService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;

/**
 * Class LogService
 *
 * Handles log file management, including fetching, parsing, and clearing logs.
 *
 * @package App\Services
 */
class LogService extends BaseService implements ILogService
{
    /** @var int  */
    private const MAX_LOG_ENTRIES = 100;
    /** @var int  */
    private const LOG_TRUNCATE_LENGTH = 150;
    /** @var string  */
    private string $logPath;

    /**
     * LogService constructor.
     */
    public function __construct()
    {
        $this->logPath = storage_path('logs');
    }

    /**
     * Get a list of available log files.
     *
     * @return array
     */
    public function getLogFiles(): array
    {
        $files = File::files($this->logPath);

        return collect($files)
            ->map(fn($file) => $file->getFilename())
            ->toArray();
    }

    /**
     * Retrieve and format log entries from a specific log file.
     *
     * @param string $filename Log file name.
     * @return array
     */
    public function getLogs(string $filename): array
    {
        $logFile = "{$this->logPath}/{$filename}";

        if (!File::exists($logFile)) {
            return [];
        }

        $logEntries = $this->parseLogEntries(File::get($logFile));

        return array_map([$this, 'formatLogEntry'], array_slice($logEntries, 0, self::MAX_LOG_ENTRIES));
    }

    /**
     * Parse log file content into structured entries.
     *
     * @param string $fileContent
     * @return array
     */
    private function parseLogEntries(string $fileContent): array
    {
        $lines = explode("\n", $fileContent);
        $entries = [];
        $currentEntry = '';

        foreach ($lines as $line) {
            if (empty(trim($line))) {
                continue;
            }

            if (preg_match('/^\[\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\]/', $line)) {
                if ($currentEntry) {
                    $entries[] = $currentEntry;
                }
                $currentEntry = $line;
            } else {
                $currentEntry .= "\n" . $line;
            }
        }

        if (!empty($currentEntry)) {
            $entries[] = $currentEntry;
        }

        return array_reverse($entries);
    }

    /**
     * Format a single log entry.
     *
     * @param string $entry
     * @return array
     */
    private function formatLogEntry(string $entry): array
    {
        return [
            'time' => $this->extractTimestamp($entry),
            'type' => $this->determineLogType($entry),
            'short_message' => $this->truncateLogMessage($entry),
            'full_message' => $this->removeTimestamp($entry),
        ];
    }

    /**
     * Extract and format the timestamp from a log entry.
     *
     * @param string $entry
     * @return string
     */
    private function extractTimestamp(string $entry): string
    {
        if (preg_match('/\[(.*?)\]/', $entry, $matches)) {
            try {
                return Carbon::parse($matches[1])->format('d-m-Y H:i:s');
            } catch (\Exception $e) {
                return 'Unknown time';
            }
        }

        return 'Unknown time';
    }

    /**
     * Remove the timestamp from a log entry.
     *
     * @param string $entry
     * @return string
     */
    private function removeTimestamp(string $entry): string
    {
        return preg_replace('/^\[\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\] /', '', $entry, 1);
    }

    /**
     * Determine log type based on log content.
     *
     * @param string $entry
     * @return string Bootstrap class for UI.
     */
    private function determineLogType(string $entry): string
    {
        if (stripos($entry, 'emergency') !== false || stripos($entry, 'alert') !== false) {
            return 'danger';
        } elseif (stripos($entry, 'error') !== false || stripos($entry, 'critical') !== false) {
            return 'danger';
        } elseif (stripos($entry, 'warning') !== false) {
            return 'warning';
        } elseif (stripos($entry, 'notice') !== false || stripos($entry, 'info') !== false) {
            return 'info';
        } elseif (stripos($entry, 'debug') !== false) {
            return 'secondary';
        }

        return 'light';
    }

    /**
     * Truncate the log message for a cleaner UI.
     *
     * @param string $entry
     * @return string
     */
    private function truncateLogMessage(string $entry): string
    {
        $entry = $this->removeTimestamp($entry);
        return strlen($entry) > self::LOG_TRUNCATE_LENGTH
            ? substr($entry, 0, self::LOG_TRUNCATE_LENGTH) . '...'
            : $entry;
    }

    /**
     * Clear the specified log file.
     *
     * @param string $filename Log file name.
     * @return bool True if successful, false otherwise.
     */
    public function clearLogFile(string $filename): bool
    {
        $logFile = "{$this->logPath}/{$filename}";

        if (!File::exists($logFile)) {
            return false;
        }

        return File::put($logFile, '') !== false;
    }

    /**
     * Get the count of error-related log entries.
     *
     * @return int
     */
    public function getErrorCount(): int
    {
        $logFiles = File::files($this->logPath);
        $errorCount = 0;

        foreach ($logFiles as $file) {
            $content = File::get($file);
            $errorCount += substr_count(strtolower($content), 'error');
            $errorCount += substr_count(strtolower($content), 'critical');
            $errorCount += substr_count(strtolower($content), 'emergency');
            $errorCount += substr_count(strtolower($content), 'alert');
        }

        return $errorCount;
    }
}
