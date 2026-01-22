<?php

require_once 'Logger.php';

/**
 * LogToFile Class
 * 
 * Concrete strategy that logs data to a file.
 * This is one implementation of the Logger interface.
 */
class LogToFile implements Logger
{
    /**
     * Log data to a file
     * 
     * @param mixed $data The data to log
     * @return void
     */
    public function log($data)
    {
        var_dump('Log data to file: ' . $data);
    }
}
