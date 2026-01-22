<?php

require_once 'CarService.php';

/**
 * BasicInspection Class
 * 
 * This is the base service (concrete component) that provides
 * the basic inspection functionality.
 */
class BasicInspection implements CarService
{
    /**
     * Get the cost of basic inspection
     * 
     * @return float
     */
    public function getCost()
    {
        return 25;
    }

    /**
     * Get the description of basic inspection
     * 
     * @return string
     */
    public function getDescription()
    {
        return 'Basic Inspection';
    }
}
