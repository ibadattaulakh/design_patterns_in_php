<?php

require_once 'BookInterface.php';
require_once 'Book.php';
require_once 'Kindle.php';
require_once 'KindleAdapter.php';
require_once 'Person.php';

use Acme\Book;
use Acme\Kindle;
use Acme\KindleAdapter;
use Acme\Person;

/**
 * Demo: Adapter Pattern Usage
 * 
 * This demonstrates how the adapter pattern allows incompatible
 * interfaces to work together without modifying existing code.
 */

echo "=== Adapter Pattern Demo ===\n\n";

// Example 1: Person reading a paper book (direct usage)
echo "Example 1: Person reading a paper book\n";
echo str_repeat("-", 50) . "\n";
$book = new Book();
$person = new Person($book);
$person->read();
echo "\n";

// Example 2: Person reading a Kindle (using adapter)
echo "Example 2: Person reading a Kindle through adapter\n";
echo str_repeat("-", 50) . "\n";
$kindle = new Kindle();
$adapter = new KindleAdapter($kindle);
$person = new Person($adapter);
$person->read();
echo "\n";

// Example 3: Demonstrating that Person doesn't know about Kindle
echo "Example 3: Person works with BookInterface, unaware of implementation\n";
echo str_repeat("-", 50) . "\n";
echo "The Person class doesn't need to know if it's reading a Book or Kindle.\n";
echo "It only depends on BookInterface, making the code flexible.\n";
