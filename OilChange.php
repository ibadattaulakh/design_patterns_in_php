<?php

require_once 'CarService.php';

/**
 * OilChange Class
 * 
 * This is a decorator that wraps a CarService instance
 * and adds oil change functionality to it.
 */
class OilChange implements CarService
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
     * Get the total cost including the wrapped service and oil change
     * 
     * @return float
     */
    public function getCost()
    {
        return 29 + $this->service->getCost();
    }

    /**
     * Get the description including the wrapped service and oil change
     * 
     * @return string
     */
    public function getDescription()
    {
        return $this->service->getDescription() . ' and Oil Change';
    }
}
