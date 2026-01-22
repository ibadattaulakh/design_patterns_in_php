<?php

require_once 'HomeChecker.php';

/**
 * Locks Class
 * 
 * Concrete checker that verifies if the doors are locked.
 * If doors are not locked, it throws an exception and stops the chain.
 * Otherwise, it passes the request to the next checker.
 */
class Locks extends HomeChecker
{
    /**
     * Check if the doors are locked
     * 
     * @param HomeStatus $home The home status to check
     * @return void
     * @throws Exception If doors are not locked
     */
    public function check(HomeStatus $home)
    {
        if (!$home->doorsLocked) {
            throw new Exception('The doors are not locked. Abort!');
        }
        
        $this->next($home);
    }
}
