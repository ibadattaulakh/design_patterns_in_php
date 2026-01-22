<?php

/**
 * DatabaseSpecification Interface
 * 
 * Extends the Specification pattern to work with database queries.
 * Specifications implementing this interface can modify query builders
 * to efficiently filter data at the database level instead of in memory.
 */
interface DatabaseSpecification extends Specification
{
    /**
     * Apply the specification to a database query
     * 
     * Returns a WHERE clause SQL string that filters results
     * according to the specification's business rule.
     * 
     * @param PDO $pdo The PDO database connection
     * @param string $tableName The table name (default: 'customers')
     * @return string The WHERE clause SQL (e.g., "type = 'gold'")
     */
    public function apply($pdo, string $tableName = 'customers'): string;
}
