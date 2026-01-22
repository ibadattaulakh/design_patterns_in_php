<?php

require_once 'Subject.php';
require_once 'Observer.php';
require_once 'Login.php';
require_once 'LogHandler.php';
require_once 'EmailNotifier.php';
require_once 'LoginReporter.php';

/**
 * Demo: Observer Pattern Usage
 * 
 * This demonstrates how the observer pattern establishes a one-to-many
 * relationship where observers are automatically notified when the
 * subject's state changes.
 */

echo "=== Observer Pattern Demo ===\n\n";

// Example 1: Basic observer pattern usage
echo "Example 1: Basic observer pattern usage\n";
echo str_repeat("-", 50) . "\n";
$login = new Login();
$login->attach(new LogHandler());
$login->attach(new EmailNotifier());

echo "Attached observers: LogHandler, EmailNotifier\n";
echo "Firing login event...\n";
$login->fire();
echo "\n";

// Example 2: Adding more observers
echo "Example 2: Adding more observers\n";
echo str_repeat("-", 50) . "\n";
$login2 = new Login();
$login2->attach(new LogHandler());
$login2->attach(new EmailNotifier());
$login2->attach(new LoginReporter());

echo "Attached observers: LogHandler, EmailNotifier, LoginReporter\n";
echo "Firing login event...\n";
$login2->fire();
echo "\n";

// Example 3: Attaching observers as an array
echo "Example 3: Attaching observers as an array\n";
echo str_repeat("-", 50) . "\n";
$login3 = new Login();
$login3->attach([
    new LogHandler(),
    new EmailNotifier(),
    new LoginReporter()
]);

echo "Attached observers as array: LogHandler, EmailNotifier, LoginReporter\n";
echo "Firing login event...\n";
$login3->fire();
echo "\n";

// Example 4: Detaching observers
echo "Example 4: Detaching observers\n";
echo str_repeat("-", 50) . "\n";
$login4 = new Login();
$login4->attach(new LogHandler());
$login4->attach(new EmailNotifier());
$login4->attach(new LoginReporter());

echo "Attached 3 observers\n";
echo "Detaching observer at index 1 (EmailNotifier)...\n";
$login4->detach(1);

echo "Firing login event (should only trigger LogHandler and LoginReporter)...\n";
$login4->fire();
echo "\n";

// Example 5: Benefits of observer pattern
echo "Example 5: Benefits of observer pattern\n";
echo str_repeat("-", 50) . "\n";
echo "✓ Decouples subject from observers\n";
echo "✓ Allows dynamic addition/removal of observers\n";
echo "✓ Supports multiple reactions to a single event\n";
echo "✓ Adheres to Open-Closed Principle\n";
echo "✓ Promotes Single Responsibility Principle\n";
echo "✓ Flexible and maintainable event-driven architecture\n";
