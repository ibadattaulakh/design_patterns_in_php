<?php

require_once 'Observer.php';

/**
 * LogHandler Class
 * 
 * Observer that handles logging when a login event occurs.
 * This demonstrates one type of reaction to the login event.
 */
class LogHandler implements Observer
{
    /**
     * Handle the notification from the subject
     * 
     * Logs important information when a user logs in.
     * 
     * @return void
     */
    public function handle()
    {
        var_dump('Log something important');
    }
}
