<?php

require_once 'HomeChecker.php';

/**
 * Alarm Class
 * 
 * Concrete checker that verifies if the alarm is set.
 * If alarm is not set, it throws an exception and stops the chain.
 * Otherwise, it passes the request to the next checker (or completes if last).
 */
class Alarm extends HomeChecker
{
    /**
     * Check if the alarm is set
     * 
     * @param HomeStatus $home The home status to check
     * @return void
     * @throws Exception If alarm is not set
     */
    public function check(HomeStatus $home)
    {
        if (!$home->alarmOn) {
            throw new Exception('The alarm has not been set. Abort!');
        }
        
        $this->next($home);
    }
}
