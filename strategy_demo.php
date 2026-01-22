<?php

require_once 'Logger.php';
require_once 'LogToFile.php';
require_once 'LogToDatabase.php';
require_once 'LogToWebService.php';
require_once 'App.php';

/**
 * Demo: Strategy Pattern Usage
 * 
 * This demonstrates how the strategy pattern allows
 * algorithms to be swapped at runtime, making the
 * application flexible and loosely coupled.
 */

echo "=== Strategy Pattern Demo ===\n\n";

// Example 1: Using default strategy (LogToFile)
echo "Example 1: Using default strategy (LogToFile)\n";
echo str_repeat("-", 50) . "\n";
$app = new App();
$app->log('Some information');
echo "\n";

// Example 2: Using LogToDatabase strategy
echo "Example 2: Using LogToDatabase strategy\n";
echo str_repeat("-", 50) . "\n";
$app = new App(new LogToDatabase());
$app->log('User logged in');
echo "\n";

// Example 3: Using LogToWebService strategy
echo "Example 3: Using LogToWebService strategy\n";
echo str_repeat("-", 50) . "\n";
$app = new App(new LogToWebService());
$app->log('API request received');
echo "\n";

// Example 4: Swapping strategies at runtime
echo "Example 4: Swapping strategies dynamically\n";
echo str_repeat("-", 50) . "\n";
$app = new App(new LogToFile());
echo "Initial strategy: LogToFile\n";
$app->log('First log entry');

// Change strategy
$app = new App(new LogToDatabase());
echo "Changed strategy: LogToDatabase\n";
$app->log('Second log entry');
echo "\n";

// Example 5: Demonstrating polymorphism
echo "Example 5: All strategies implement the same interface\n";
echo str_repeat("-", 50) . "\n";
$strategies = [
    new LogToFile(),
    new LogToDatabase(),
    new LogToWebService()
];

foreach ($strategies as $strategy) {
    $app = new App($strategy);
    $app->log('Same data, different strategy');
}
echo "\n";

echo "Key Benefits:\n";
echo "- Algorithms are interchangeable\n";
echo "- Strategies can be swapped at runtime\n";
echo "- Code is loosely coupled\n";
echo "- Easy to add new strategies without modifying existing code\n";
