<?php

namespace Acme;

require_once 'BookInterface.php';

/**
 * Person Class
 * 
 * Represents a person who reads books.
 * This class depends on BookInterface, not on concrete implementations.
 * It can work with any class that implements BookInterface, including adapters.
 */
class Person
{
    /**
     * The book being read
     * 
     * @var BookInterface
     */
    protected BookInterface $book;

    /**
     * Constructor accepts any object implementing BookInterface
     * 
     * @param BookInterface $book
     */
    public function __construct(BookInterface $book)
    {
        $this->book = $book;
    }

    /**
     * Read the book by opening it and turning pages
     * 
     * @return void
     */
    public function read()
    {
        $this->book->open();
        $this->book->turnPage();
    }
}
