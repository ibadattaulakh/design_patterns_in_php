<?php

namespace Acme;

require_once 'BookInterface.php';
require_once 'Kindle.php';

/**
 * KindleAdapter Class
 * 
 * This adapter allows a Kindle to be used as a BookInterface.
 * It wraps the Kindle instance and translates calls from the
 * BookInterface methods to the Kindle's methods.
 */
class KindleAdapter implements BookInterface
{
    /**
     * The wrapped Kindle instance
     * 
     * @var Kindle
     */
    protected Kindle $kindle;

    /**
     * Constructor accepts a Kindle instance to adapt
     * 
     * @param Kindle $kindle
     */
    public function __construct(Kindle $kindle)
    {
        $this->kindle = $kindle;
    }

    /**
     * Open the book (translates to turning on the Kindle)
     * 
     * @return void
     */
    public function open()
    {
        return $this->kindle->turnOn();
    }

    /**
     * Turn the page (translates to pressing next button on Kindle)
     * 
     * @return void
     */
    public function turnPage()
    {
        return $this->kindle->pressNextButton();
    }
}
