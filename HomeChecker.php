<?php

require_once 'HomeStatus.php';

/**
 * HomeChecker Abstract Class
 * 
 * Abstract base class that defines the structure for chain of responsibility.
 * Each concrete checker extends this class and implements the check method.
 * The chain is managed through the successor property.
 */
abstract class HomeChecker
{
    /**
     * The next checker in the chain
     * 
     * @var HomeChecker|null
     */
    protected ?HomeChecker $successor = null;

    /**
     * Abstract method that each concrete checker must implement
     * 
     * @param HomeStatus $home The home status to check
     * @return void
     */
    abstract public function check(HomeStatus $home);

    /**
     * Set the next checker in the chain
     * 
     * @param HomeChecker $successor The next checker to call
     * @return void
     */
    public function succeedWith(HomeChecker $successor)
    {
        $this->successor = $successor;
    }

    /**
     * Pass the request to the next checker in the chain
     * 
     * @param HomeStatus $home The home status to pass along
     * @return void
     */
    protected function next(HomeStatus $home)
    {
        if ($this->successor) {
            $this->successor->check($home);
        }
    }
}
