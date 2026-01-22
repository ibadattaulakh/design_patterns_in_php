<?php

namespace Acme;

/**
 * Kindle Class
 * 
 * Represents a Kindle e-reader from a third-party package.
 * This class has an incompatible interface - it doesn't implement BookInterface.
 * It uses different method names: turnOn() and pressNextButton()
 * instead of open() and turnPage().
 */
class Kindle
{
    /**
     * Turn on the Kindle device
     * 
     * @return void
     */
    public function turnOn()
    {
        var_dump('Turning on the Kindle');
    }

    /**
     * Press the next button on the Kindle
     * 
     * @return void
     */
    public function pressNextButton()
    {
        var_dump('Pressing the next button on the Kindle');
    }
}
