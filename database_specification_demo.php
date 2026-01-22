<?php

require_once 'Database.php';
require_once 'Customer.php';
require_once 'Specification.php';
require_once 'DatabaseSpecification.php';
require_once 'CustomerIsGold.php';
require_once 'CustomerIsSilver.php';
require_once 'CustomerRepository.php';

/**
 * Demo: Specification Pattern with Database Queries
 * 
 * This demonstrates how the specification pattern can be extended
 * to work efficiently with database queries, not just in-memory collections.
 */

echo "=== Specification Pattern with Database Queries Demo ===\n\n";

// Set up the database
echo "Setting up database...\n";
Database::reset();
echo "Database initialized with sample data.\n\n";

// Example 1: In-memory filtering (original approach)
echo "Example 1: In-memory filtering (original approach)\n";
echo str_repeat("-", 50) . "\n";
$inMemoryRepo = new CustomerRepository(false); // Use in-memory collection
$allCustomers = $inMemoryRepo->findAll();

echo "All customers in memory (" . count($allCustomers) . "):\n";
foreach ($allCustomers as $index => $customer) {
    echo "  " . ($index + 1) . ". Type: " . $customer->getType() . "\n";
}

$goldSpec = new CustomerIsGold();
$goldCustomers = $inMemoryRepo->findBySpecification($goldSpec);

echo "\nGold customers (filtered in memory) (" . count($goldCustomers) . "):\n";
foreach ($goldCustomers as $index => $customer) {
    echo "  " . ($index + 1) . ". Type: " . $customer->getType() . "\n";
}
echo "\n";

// Example 2: Database query filtering (efficient approach)
echo "Example 2: Database query filtering (efficient approach)\n";
echo str_repeat("-", 50) . "\n";
$dbRepo = new CustomerRepository(true); // Use database
$allDbCustomers = $dbRepo->findAll();

echo "All customers in database (" . count($allDbCustomers) . "):\n";
foreach ($allDbCustomers as $index => $customer) {
    echo "  " . ($index + 1) . ". Type: " . $customer->getType() . "\n";
}

$goldSpecDb = new CustomerIsGold();
$goldCustomersDb = $dbRepo->findBySpecification($goldSpecDb);

echo "\nGold customers (filtered via database query) (" . count($goldCustomersDb) . "):\n";
foreach ($goldCustomersDb as $index => $customer) {
    echo "  " . ($index + 1) . ". Type: " . $customer->getType() . "\n";
}
echo "\n";

// Example 3: Silver customers from database
echo "Example 3: Silver customers from database\n";
echo str_repeat("-", 50) . "\n";
$silverSpec = new CustomerIsSilver();
$silverCustomers = $dbRepo->findBySpecification($silverSpec);

echo "Silver customers (filtered via database query) (" . count($silverCustomers) . "):\n";
foreach ($silverCustomers as $index => $customer) {
    echo "  " . ($index + 1) . ". Type: " . $customer->getType() . "\n";
}
echo "\n";

// Example 4: Performance comparison
echo "Example 4: Performance benefits\n";
echo str_repeat("-", 50) . "\n";
echo "In-memory filtering:\n";
echo "  - Loads ALL records into memory\n";
echo "  - Filters each record individually\n";
echo "  - Inefficient for large datasets\n";
echo "\n";
echo "Database query filtering:\n";
echo "  - Filters at database level\n";
echo "  - Only returns matching records\n";
echo "  - Efficient even for large datasets\n";
echo "  - Uses database indexes for optimization\n";
echo "\n";

// Example 5: How it works
echo "Example 5: How database specifications work\n";
echo str_repeat("-", 50) . "\n";
echo "1. Specification implements DatabaseSpecification interface\n";
echo "2. Repository detects database specification\n";
echo "3. Calls specification->apply() to get WHERE clause\n";
echo "4. Builds SQL query: SELECT * FROM customers WHERE {where_clause}\n";
echo "5. Executes query and returns only matching records\n";
echo "\n";
echo "SQL generated for CustomerIsGold:\n";
$pdo = Database::getConnection();
$whereClause = $goldSpecDb->apply($pdo);
echo "  WHERE {$whereClause}\n";
