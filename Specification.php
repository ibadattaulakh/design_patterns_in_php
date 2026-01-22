<?php

/**
 * Specification Interface
 * 
 * Defines the contract for all specifications.
 * This interface makes specifications interchangeable and composable.
 */
interface Specification
{
    /**
     * Check if the given object satisfies this specification
     * 
     * @param mixed $item The item to check
     * @return bool True if satisfied, false otherwise
     */
    public function isSatisfiedBy($item): bool;
}
