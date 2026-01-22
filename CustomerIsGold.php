<?php

require_once 'Specification.php';
require_once 'DatabaseSpecification.php';
require_once 'Customer.php';

/**
 * CustomerIsGold Specification
 * 
 * This specification encapsulates the business rule:
 * "A customer is gold if their type is 'gold'"
 * 
 * By elevating this rule to a first-class citizen, we can:
 * - Reuse it across the application
 * - Test it independently
 * - Compose it with other specifications
 * - Use it in repositories for filtering (in-memory or database)
 */
class CustomerIsGold implements DatabaseSpecification
{
    /**
     * Check if a customer satisfies the "is gold" rule
     * 
     * @param Customer $customer The customer to check
     * @return bool True if customer is gold, false otherwise
     */
    public function isSatisfiedBy($customer): bool
    {
        return $customer->getType() === 'gold';
    }

    /**
     * Apply the specification to a database query
     * 
     * Modifies the query to filter customers where type = 'gold'
     * 
     * @param PDO $pdo The PDO database connection
     * @param string $tableName The table name (default: 'customers')
     * @return string The WHERE clause SQL
     */
    public function apply($pdo, string $tableName = 'customers'): string
    {
        return "type = 'gold'";
    }
}
