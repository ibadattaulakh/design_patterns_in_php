<?php

require_once 'Sub.php';

/**
 * TurkeySub Class
 * 
 * Concrete implementation of Sub that makes a turkey sub.
 * It implements the abstract method addPrimaryToppings()
 * to add turkey as the primary topping.
 */
class TurkeySub extends Sub
{
    /**
     * Add turkey as the primary topping
     * 
     * This method implements the abstract method from the parent class.
     * It defines what makes this sub unique - adding turkey.
     * 
     * @return $this
     */
    protected function addPrimaryToppings()
    {
        var_dump('Adding turkey');
        return $this;
    }
}
