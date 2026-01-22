<?php

/**
 * CarService Interface
 * 
 * Defines the contract for all car services.
 * Both base services and decorators implement this interface.
 */
interface CarService
{
    /**
     * Get the cost of the service
     * 
     * @return float
     */
    public function getCost();

    /**
     * Get the description of the service
     * 
     * @return string
     */
    public function getDescription();
}
