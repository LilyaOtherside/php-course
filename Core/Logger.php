<?php

namespace Core;

class Logger
{
    const string LOG_DIR = BASE_DIR . '/logs';
    const string LOG_FILE = self::LOG_DIR . '/project.log';
    const string SQL_LOG_FILE = self::LOG_DIR . '/sql.log';

    static public function log(string $message, array $data, bool $sql = false): void
    {
        $file = $sql ? self::SQL_LOG_FILE : self::LOG_FILE;

        if (!file_exists(self::LOG_DIR)) {
            mkdir(self::LOG_DIR, 0777, true);
        }

        $message = '[' . date('Y-m-d H:i:s') . '] ' . $message . (!empty($data) ? ' ' . json_encode($data) . ' ' : '') . "\n";

        file_put_contents($file, $message, FILE_APPEND | LOCK_EX);
    }
}