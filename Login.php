<?php

require_once 'Subject.php';
require_once 'Observer.php';

/**
 * Login Class
 * 
 * Implements the Subject interface. This class represents a login event
 * that can be observed by multiple observers. When a user logs in,
 * all attached observers are notified.
 */
class Login implements Subject
{
    /**
     * Array of observers attached to this subject
     * 
     * @var Observer[]
     */
    protected array $observers = [];

    /**
     * Attach an observer to this subject
     * 
     * Can accept a single observer or an array of observers.
     * Recursively handles arrays to attach multiple observers at once.
     * 
     * @param Observer|Observer[] $observer The observer(s) to attach
     * @return void
     * @throws InvalidArgumentException If observer doesn't implement Observer interface
     */
    public function attach($observer)
    {
        // Handle array of observers
        if (is_array($observer)) {
            foreach ($observer as $obs) {
                $this->attach($obs);
            }
            return;
        }

        // Validate observer type
        if (!$observer instanceof Observer) {
            throw new InvalidArgumentException('Observer must implement Observer interface');
        }

        $this->observers[] = $observer;
    }

    /**
     * Detach an observer from this subject
     * 
     * @param int $index The index of the observer to detach
     * @return void
     */
    public function detach($index)
    {
        unset($this->observers[$index]);
    }

    /**
     * Notify all attached observers
     * 
     * Calls the handle() method on each observer.
     * 
     * @return void
     */
    public function notify()
    {
        foreach ($this->observers as $observer) {
            $observer->handle();
        }
    }

    /**
     * Fire the login event
     * 
     * Performs login logic and then notifies all observers.
     * 
     * @return void
     */
    public function fire()
    {
        // Perform login logic here...
        var_dump('User logged in successfully');

        // Notify all observers
        $this->notify();
    }
}
