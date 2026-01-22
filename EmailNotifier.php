<?php

require_once 'Observer.php';

/**
 * EmailNotifier Class
 * 
 * Observer that handles sending email notifications when a login event occurs.
 * This demonstrates another type of reaction to the login event.
 */
class EmailNotifier implements Observer
{
    /**
     * Handle the notification from the subject
     * 
     * Sends an email notification when a user logs in.
     * 
     * @return void
     */
    public function handle()
    {
        var_dump('Fire off an email');
    }
}
