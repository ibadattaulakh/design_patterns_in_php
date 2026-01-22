<?php

require_once 'CarService.php';

/**
 * TireRotation Class
 * 
 * This is a decorator that wraps a CarService instance
 * and adds tire rotation functionality to it.
 */
class TireRotation implements CarService
{
    /**
     * The wrapped CarService instance
     * 
     * @var CarService
     */
    protected CarService $service;

    /**
     * Constructor accepts a CarService instance to wrap
     * 
     * @param CarService $service
     */
    public function __construct(CarService $service)
    {
        $this->service = $service;
    }

    /**
     * Get the total cost including the wrapped service and tire rotation
     * 
     * @return float
     */
    public function getCost()
    {
        return 15 + $this->service->getCost();
    }

    /**
     * Get the description including the wrapped service and tire rotation
     * 
     * @return string
     */
    public function getDescription()
    {
        return $this->service->getDescription() . ' and Tire Rotation';
    }
}
