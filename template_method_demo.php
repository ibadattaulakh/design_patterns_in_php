<?php

require_once 'Sub.php';
require_once 'TurkeySub.php';
require_once 'VeggieSub.php';

/**
 * Demo: Template Method Pattern Usage
 * 
 * This demonstrates how the template method pattern defines
 * the algorithm structure in a base class while allowing
 * subclasses to customize specific steps.
 */

echo "=== Template Method Pattern Demo ===\n\n";

// Example 1: Making a Turkey Sub
echo "Example 1: Making a Turkey Sub\n";
echo str_repeat("-", 50) . "\n";
$turkeySub = new TurkeySub();
$turkeySub->make();
echo "\n";

// Example 2: Making a Veggie Sub
echo "Example 2: Making a Veggie Sub\n";
echo str_repeat("-", 50) . "\n";
$veggieSub = new VeggieSub();
$veggieSub->make();
echo "\n";

// Example 3: Demonstrating the algorithm structure
echo "Example 3: Both subs follow the same algorithm structure\n";
echo str_repeat("-", 50) . "\n";
echo "1. Lay bread (common step)\n";
echo "2. Add lettuce (common step)\n";
echo "3. Add primary toppings (varies by sub type)\n";
echo "4. Add sauces (common step)\n";
echo "\n";
echo "The template method pattern ensures:\n";
echo "- Code reuse: Common steps are defined once\n";
echo "- Consistency: All subs follow the same process\n";
echo "- Flexibility: Each sub can customize the primary toppings\n";
