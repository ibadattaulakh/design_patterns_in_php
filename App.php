<?php

require_once 'Logger.php';
require_once 'LogToFile.php';

/**
 * App Class (Context)
 * 
 * This is the context class that uses a Logger strategy.
 * It can work with any implementation of the Logger interface,
 * allowing strategies to be swapped at runtime.
 */
class App
{
    /**
     * The logging strategy being used
     * 
     * @var Logger
     */
    protected Logger $logger;

    /**
     * Constructor accepts a Logger strategy
     * Defaults to LogToFile if no strategy is provided
     * 
     * @param Logger|null $logger The logging strategy to use
     */
    public function __construct(Logger $logger = null)
    {
        $this->logger = $logger ?? new LogToFile();
    }

    /**
     * Log data using the configured strategy
     * 
     * @param mixed $data The data to log
     * @return void
     */
    public function log($data)
    {
        $this->logger->log($data);
    }
}
