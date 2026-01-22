<?php

require_once 'CarService.php';
require_once 'BasicInspection.php';
require_once 'OilChange.php';
require_once 'TireRotation.php';

/**
 * Demo: Decorator Pattern Usage
 * 
 * This demonstrates how to use the decorator pattern
 * to dynamically build up car services at runtime.
 */

echo "=== Decorator Pattern Demo ===\n\n";

// Example 1: Basic Inspection Only
echo "Example 1: Basic Inspection Only\n";
$service = new BasicInspection();
echo "Description: " . $service->getDescription() . "\n";
echo "Cost: $" . $service->getCost() . "\n\n";

// Example 2: Basic Inspection + Oil Change
echo "Example 2: Basic Inspection + Oil Change\n";
$service = new BasicInspection();
$service = new OilChange($service);
echo "Description: " . $service->getDescription() . "\n";
echo "Cost: $" . $service->getCost() . "\n\n";

// Example 3: Basic Inspection + Tire Rotation + Oil Change
echo "Example 3: Basic Inspection + Tire Rotation + Oil Change\n";
$service = new BasicInspection();
$service = new TireRotation($service);
$service = new OilChange($service);
echo "Description: " . $service->getDescription() . "\n";
echo "Cost: $" . $service->getCost() . "\n\n";

// Example 4: Basic Inspection + Oil Change + Tire Rotation
// (Different order to show flexibility)
echo "Example 4: Basic Inspection + Oil Change + Tire Rotation\n";
$service = new BasicInspection();
$service = new OilChange($service);
$service = new TireRotation($service);
echo "Description: " . $service->getDescription() . "\n";
echo "Cost: $" . $service->getCost() . "\n\n";

// Example 5: Just Tire Rotation (wrapping Basic Inspection)
echo "Example 5: Basic Inspection + Tire Rotation\n";
$service = new BasicInspection();
$service = new TireRotation($service);
echo "Description: " . $service->getDescription() . "\n";
echo "Cost: $" . $service->getCost() . "\n";
