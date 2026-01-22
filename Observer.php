<?php

/**
 * Observer Interface
 * 
 * Defines the contract for objects that observe subjects.
 * Observers are notified when the subject's state changes.
 */
interface Observer
{
    /**
     * Handle the notification from the subject
     * 
     * This method is called when the subject notifies its observers
     * 
     * @return void
     */
    public function handle();
}
