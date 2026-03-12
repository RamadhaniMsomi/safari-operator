<?php
/**
 * Simple Logger Class
 * Saves errors to logs/app.log
 */

class Logger
{
    /**
     * Log an error message
     */
    public static function error(string $message, array $context = []): void
    {
        self::write('ERROR', $message, $context);
    }

    /**
     * Log a warning message
     */
    public static function warning(string $message, array $context = []): void
    {
        self::write('WARNING', $message, $context);
    }

    /**
     * Log an info message
     */
    public static function info(string $message, array $context = []): void
    {
        self::write('INFO', $message, $context);
    }

    /**
     * Write to log file
     */
    private static function write(string $level, string $message, array $context = []): void
    {
        // Ensure logs directory exists
        $logDir = __DIR__ . '/../logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $logFile = $logDir . '/app.log';

        // Create log file if it doesn't exist
        if (!file_exists($logFile)) {
            file_put_contents($logFile, '');
        }

        // Format the log entry
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[$timestamp] [$level] $message";

        // Add context if provided
        if (!empty($context)) {
            $logEntry .= ' | Context: ' . json_encode($context);
        }

        // Add request info for web requests
        if (isset($_SERVER['REQUEST_METHOD'])) {
            $logEntry .= ' | Request: ' . $_SERVER['REQUEST_METHOD'] . ' ' . ($_SERVER['REQUEST_URI'] ?? '');
        }

        // Write to file
        file_put_contents($logFile, $logEntry . PHP_EOL, FILE_APPEND | LOCK_EX);
    }

    /**
     * Log a debug message
     */
    public static function debug(string $message, array $context = []): void
    {
        self::write('DEBUG', $message, $context);
    }

    /**
     * Log an exception
     */
    public static function exception(\Throwable $e, array $context = []): void
    {
        $message = $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine();
        $context['trace'] = $e->getTraceAsString();
        self::error($message, $context);
    }
}

// Helper functions for easier use
if (!function_exists('log_error')) {
    function log_error(string $message, array $context = []): void
    {
        Logger::error($message, $context);
    }
}

if (!function_exists('log_exception')) {
    function log_exception(\Throwable $e, array $context = []): void
    {
        Logger::exception($e, $context);
    }
}