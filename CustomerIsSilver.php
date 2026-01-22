<?php

require_once 'Specification.php';
require_once 'DatabaseSpecification.php';
require_once 'Customer.php';

/**
 * CustomerIsSilver Specification
 * 
 * This specification encapsulates the business rule:
 * "A customer is silver if their type is 'silver'"
 */
class CustomerIsSilver implements DatabaseSpecification
{
    /**
     * Check if a customer satisfies the "is silver" rule
     * 
     * @param Customer $customer The customer to check
     * @return bool True if customer is silver, false otherwise
     */
    public function isSatisfiedBy($customer): bool
    {
        return $customer->getType() === 'silver';
    }

    /**
     * Apply the specification to a database query
     * 
     * Modifies the query to filter customers where type = 'silver'
     * 
     * @param PDO $pdo The PDO database connection
     * @param string $tableName The table name (default: 'customers')
     * @return string The WHERE clause SQL
     */
    public function apply($pdo, string $tableName = 'customers'): string
    {
        return "type = 'silver'";
    }
}
