<?php

require_once 'Sub.php';

/**
 * VeggieSub Class
 * 
 * Concrete implementation of Sub that makes a veggie sub.
 * It implements the abstract method addPrimaryToppings()
 * to add veggies as the primary topping.
 */
class VeggieSub extends Sub
{
    /**
     * Add veggies as the primary topping
     * 
     * This method implements the abstract method from the parent class.
     * It defines what makes this sub unique - adding veggies.
     * 
     * @return $this
     */
    protected function addPrimaryToppings()
    {
        var_dump('Adding veggies');
        return $this;
    }
}
