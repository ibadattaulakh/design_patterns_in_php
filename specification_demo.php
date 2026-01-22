<?php

require_once 'Customer.php';
require_once 'Specification.php';
require_once 'CustomerIsGold.php';
require_once 'CustomerIsSilver.php';
require_once 'CustomerRepository.php';

/**
 * Demo: Specification Pattern Usage
 * 
 * This demonstrates how the specification pattern allows
 * business rules to be elevated to first-class citizens,
 * making them reusable, testable, and composable.
 */

echo "=== Specification Pattern Demo ===\n\n";

// Example 1: Basic specification usage
echo "Example 1: Basic specification usage\n";
echo str_repeat("-", 50) . "\n";
$goldCustomer = new Customer('gold');
$silverCustomer = new Customer('silver');
$bronzeCustomer = new Customer('bronze');

$goldSpec = new CustomerIsGold();

echo "Gold customer satisfies CustomerIsGold: " . 
     ($goldSpec->isSatisfiedBy($goldCustomer) ? 'Yes' : 'No') . "\n";
echo "Silver customer satisfies CustomerIsGold: " . 
     ($goldSpec->isSatisfiedBy($silverCustomer) ? 'Yes' : 'No') . "\n";
echo "Bronze customer satisfies CustomerIsGold: " . 
     ($goldSpec->isSatisfiedBy($bronzeCustomer) ? 'Yes' : 'No') . "\n";
echo "\n";

// Example 2: Using specification in conditional logic
echo "Example 2: Using specification in conditional logic\n";
echo str_repeat("-", 50) . "\n";
$customer = new Customer('gold');
$spec = new CustomerIsGold();

if ($spec->isSatisfiedBy($customer)) {
    echo "Customer is gold - applying gold customer benefits\n";
} else {
    echo "Customer is not gold - standard benefits apply\n";
}
echo "\n";

// Example 3: Using specification with repository
echo "Example 3: Using specification with repository\n";
echo str_repeat("-", 50) . "\n";
$repository = new CustomerRepository();
$allCustomers = $repository->findAll();

echo "All customers (" . count($allCustomers) . "):\n";
foreach ($allCustomers as $index => $customer) {
    echo "  " . ($index + 1) . ". Type: " . $customer->getType() . "\n";
}

$goldSpec = new CustomerIsGold();
$goldCustomers = $repository->findBySpecification($goldSpec);

echo "\nGold customers (" . count($goldCustomers) . "):\n";
foreach ($goldCustomers as $index => $customer) {
    echo "  " . ($index + 1) . ". Type: " . $customer->getType() . "\n";
}
echo "\n";

// Example 4: Using different specifications
echo "Example 4: Using different specifications\n";
echo str_repeat("-", 50) . "\n";
$silverSpec = new CustomerIsSilver();
$silverCustomers = $repository->findBySpecification($silverSpec);

echo "Silver customers (" . count($silverCustomers) . "):\n";
foreach ($silverCustomers as $index => $customer) {
    echo "  " . ($index + 1) . ". Type: " . $customer->getType() . "\n";
}
echo "\n";

// Example 5: Benefits of specification pattern
echo "Example 5: Benefits of specification pattern\n";
echo str_repeat("-", 50) . "\n";
echo "✓ Business rules are separated from models\n";
echo "✓ Rules can be reused across the application\n";
echo "✓ Rules can be tested independently\n";
echo "✓ Rules can be used in repositories for filtering\n";
echo "✓ Rules can be composed together (advanced)\n";
echo "✓ Avoids cluttering models with many rule methods\n";
