<?php

require_once 'Logger.php';

/**
 * LogToDatabase Class
 * 
 * Concrete strategy that logs data to a database.
 * This is one implementation of the Logger interface.
 */
class LogToDatabase implements Logger
{
    /**
     * Log data to a database
     * 
     * @param mixed $data The data to log
     * @return void
     */
    public function log($data)
    {
        var_dump('Log data to database: ' . $data);
    }
}
