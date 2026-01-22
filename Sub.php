<?php

/**
 * Sub Abstract Class
 * 
 * This abstract class defines the template method pattern.
 * It contains the skeleton of the algorithm (make method) and
 * common steps that all subs share. Subclasses must implement
 * the abstract method addPrimaryToppings() to complete the algorithm.
 */
abstract class Sub
{
    /**
     * Template Method
     * 
     * This method defines the algorithm's structure.
     * It calls the steps in a specific order, with some steps
     * being common (concrete) and one step being variable (abstract).
     * 
     * @return $this
     */
    public function make()
    {
        return $this->layBread()
                    ->addLettuce()
                    ->addPrimaryToppings()
                    ->addSauces();
    }

    /**
     * Lay down the bread (common step)
     * 
     * @return $this
     */
    public function layBread()
    {
        var_dump('Laying down the bread');
        return $this;
    }

    /**
     * Add lettuce (common step)
     * 
     * @return $this
     */
    public function addLettuce()
    {
        var_dump('Adding lettuce');
        return $this;
    }

    /**
     * Add sauces (common step)
     * 
     * @return $this
     */
    public function addSauces()
    {
        var_dump('Adding sauces');
        return $this;
    }

    /**
     * Add primary toppings (variable step)
     * 
     * This abstract method must be implemented by subclasses.
     * Each subclass defines its own primary toppings (turkey, veggies, etc.)
     * 
     * @return $this
     */
    abstract protected function addPrimaryToppings();
}
