<?php

namespace Acme;

/**
 * BookInterface
 * 
 * Defines the contract for reading books.
 * This is the target interface that clients expect.
 */
interface BookInterface
{
    /**
     * Open the book
     * 
     * @return void
     */
    public function open();

    /**
     * Turn to the next page
     * 
     * @return void
     */
    public function turnPage();
}
