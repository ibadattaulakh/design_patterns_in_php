<?php

namespace Acme;

require_once 'BookInterface.php';

/**
 * Book Class
 * 
 * Represents a paper book that implements the BookInterface.
 * This is the original class that matches the expected interface.
 */
class Book implements BookInterface
{
    /**
     * Open the paper book
     * 
     * @return void
     */
    public function open()
    {
        var_dump('Opening the paper book');
    }

    /**
     * Turn the page of the paper book
     * 
     * @return void
     */
    public function turnPage()
    {
        var_dump('Turning the page of the paper book');
    }
}
