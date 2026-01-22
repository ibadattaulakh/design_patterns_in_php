<?php

/**
 * Logger Interface
 * 
 * Defines the contract for all logging strategies.
 * This interface makes different logging algorithms interchangeable.
 */
interface Logger
{
    /**
     * Log the provided data
     * 
     * @param mixed $data The data to log
     * @return void
     */
    public function log($data);
}
