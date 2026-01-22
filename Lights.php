<?php

require_once 'HomeChecker.php';

/**
 * Lights Class
 * 
 * Concrete checker that verifies if the lights are off.
 * If lights are still on, it throws an exception and stops the chain.
 * Otherwise, it passes the request to the next checker.
 */
class Lights extends HomeChecker
{
    /**
     * Check if the lights are off
     * 
     * @param HomeStatus $home The home status to check
     * @return void
     * @throws Exception If lights are still on
     */
    public function check(HomeStatus $home)
    {
        if (!$home->lightsOff) {
            throw new Exception('The lights are still on. Abort!');
        }
        
        $this->next($home);
    }
}
