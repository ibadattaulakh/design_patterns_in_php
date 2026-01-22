<?php

require_once 'Observer.php';

/**
 * LoginReporter Class
 * 
 * Observer that handles reporting when a login event occurs.
 * This demonstrates another type of reaction to the login event.
 */
class LoginReporter implements Observer
{
    /**
     * Handle the notification from the subject
     * 
     * Performs reporting when a user logs in.
     * 
     * @return void
     */
    public function handle()
    {
        var_dump('Do some reporting');
    }
}
