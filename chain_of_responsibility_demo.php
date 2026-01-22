<?php

require_once 'HomeStatus.php';
require_once 'HomeChecker.php';
require_once 'Locks.php';
require_once 'Lights.php';
require_once 'Alarm.php';

/**
 * Demo: Chain of Responsibility Pattern Usage
 * 
 * This demonstrates how the chain of responsibility pattern
 * allows requests to be passed along a chain of handlers
 * until one handles it or the chain completes.
 */

echo "=== Chain of Responsibility Pattern Demo ===\n\n";

// Set up the chain
echo "Setting up the chain: Locks -> Lights -> Alarm\n";
echo str_repeat("-", 50) . "\n";
$locks = new Locks();
$lights = new Lights();
$alarm = new Alarm();

// Link the chain
$locks->succeedWith($lights);
$lights->succeedWith($alarm);

// Example 1: All checks pass
echo "\nExample 1: All checks pass (everything is OK)\n";
echo str_repeat("-", 50) . "\n";
try {
    $status = new HomeStatus();
    $status->alarmOn = true;
    $status->lightsOff = true;
    $status->doorsLocked = true;
    
    echo "Checking home status...\n";
    $locks->check($status);
    echo "✓ All checks passed! Safe to leave.\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

// Example 2: Doors not locked (fails at first check)
echo "\nExample 2: Doors not locked (fails at first check)\n";
echo str_repeat("-", 50) . "\n";
try {
    $status = new HomeStatus();
    $status->alarmOn = true;
    $status->lightsOff = true;
    $status->doorsLocked = false; // Problem!
    
    echo "Checking home status...\n";
    $locks->check($status);
    echo "✓ All checks passed! Safe to leave.\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

// Example 3: Lights still on (fails at second check)
echo "\nExample 3: Lights still on (fails at second check)\n";
echo str_repeat("-", 50) . "\n";
try {
    $status = new HomeStatus();
    $status->alarmOn = true;
    $status->lightsOff = false; // Problem!
    $status->doorsLocked = true;
    
    echo "Checking home status...\n";
    $locks->check($status);
    echo "✓ All checks passed! Safe to leave.\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

// Example 4: Alarm not set (fails at third check)
echo "\nExample 4: Alarm not set (fails at third check)\n";
echo str_repeat("-", 50) . "\n";
try {
    $status = new HomeStatus();
    $status->alarmOn = false; // Problem!
    $status->lightsOff = true;
    $status->doorsLocked = true;
    
    echo "Checking home status...\n";
    $locks->check($status);
    echo "✓ All checks passed! Safe to leave.\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

// Example 5: Demonstrating chain flexibility
echo "\nExample 5: Chain can be reordered or modified\n";
echo str_repeat("-", 50) . "\n";
echo "You can change the order of checks or add/remove handlers\n";
echo "without modifying the individual checker classes.\n";
