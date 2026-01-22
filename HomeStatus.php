<?php

/**
 * HomeStatus Class
 * 
 * Represents the current state of the home.
 * This object is passed through the chain of responsibility
 * to check various conditions before leaving the house.
 */
class HomeStatus
{
    /**
     * Whether the alarm is on
     * 
     * @var bool
     */
    public bool $alarmOn = true;

    /**
     * Whether the lights are off
     * 
     * @var bool
     */
    public bool $lightsOff = true;

    /**
     * Whether the doors are locked
     * 
     * @var bool
     */
    public bool $doorsLocked = true;
}
