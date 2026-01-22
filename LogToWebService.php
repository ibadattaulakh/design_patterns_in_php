<?php

require_once 'Logger.php';

/**
 * LogToWebService Class
 * 
 * Concrete strategy that logs data by sending a cURL request
 * to a web service. This is one implementation of the Logger interface.
 */
class LogToWebService implements Logger
{
    /**
     * Log data to a web service via cURL
     * 
     * @param mixed $data The data to log
     * @return void
     */
    public function log($data)
    {
        var_dump('Log data to web service: ' . $data);
    }
}
