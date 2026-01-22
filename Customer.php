<?php

/**
 * Customer Class
 * 
 * Represents a customer in the system.
 * This is a simple model class that doesn't contain business logic.
 */
class Customer
{
    /**
     * Customer type (e.g., 'gold', 'silver', 'bronze')
     * 
     * @var string
     */
    protected string $type;

    /**
     * Constructor
     * 
     * @param string $type The customer type
     */
    public function __construct(string $type)
    {
        $this->type = $type;
    }

    /**
     * Get the customer type
     * 
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * Set the customer type
     * 
     * @param string $type The customer type
     * @return void
     */
    public function setType(string $type): void
    {
        $this->type = $type;
    }
}
