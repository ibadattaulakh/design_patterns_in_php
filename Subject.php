<?php

require_once 'Observer.php';

/**
 * Subject Interface
 * 
 * Defines the contract for objects that can be observed.
 * The subject maintains a list of observers and notifies them
 * when its state changes.
 */
interface Subject
{
    /**
     * Attach an observer to this subject
     * 
     * @param Observer|Observer[] $observer The observer(s) to attach
     * @return void
     */
    public function attach($observer);

    /**
     * Detach an observer from this subject
     * 
     * @param int $index The index of the observer to detach
     * @return void
     */
    public function detach($index);

    /**
     * Notify all attached observers
     * 
     * @return void
     */
    public function notify();
}
