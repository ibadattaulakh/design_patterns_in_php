<?php

require_once 'Customer.php';
require_once 'Specification.php';
require_once 'DatabaseSpecification.php';
require_once 'Database.php';

/**
 * CustomerRepository Class
 * 
 * Demonstrates how specifications can be used with repositories
 * to filter collections or database queries.
 * 
 * Supports both in-memory filtering and database query filtering.
 */
class CustomerRepository
{
    /**
     * Collection of customers (for in-memory filtering)
     * 
     * @var Customer[]
     */
    protected array $customers = [];

    /**
     * PDO database connection (for database filtering)
     * 
     * @var PDO|null
     */
    protected ?PDO $pdo = null;

    /**
     * Whether to use database or in-memory collection
     * 
     * @var bool
     */
    protected bool $useDatabase = false;

    /**
     * Constructor
     * 
     * @param bool $useDatabase Whether to use database (true) or in-memory (false)
     */
    public function __construct(bool $useDatabase = false)
    {
        $this->useDatabase = $useDatabase;
        
        if ($useDatabase) {
            $this->pdo = Database::getConnection();
        } else {
            // Initialize with some sample customers for in-memory mode
            $this->customers = [
                new Customer('gold'),
                new Customer('silver'),
                new Customer('bronze'),
                new Customer('gold'),
                new Customer('silver'),
                new Customer('gold'),
            ];
        }
    }

    /**
     * Find all customers that satisfy the given specification
     * 
     * If using database and specification implements DatabaseSpecification,
     * applies the specification as a database query. Otherwise, filters
     * in memory.
     * 
     * @param Specification $specification The specification to apply
     * @return Customer[] Array of customers that satisfy the specification
     */
    public function findBySpecification(Specification $specification): array
    {
        // Use database query if available and specification supports it
        if ($this->useDatabase && $specification instanceof DatabaseSpecification) {
            return $this->findByDatabaseSpecification($specification);
        }
        
        // Fall back to in-memory filtering
        return array_filter(
            $this->customers,
            fn($customer) => $specification->isSatisfiedBy($customer)
        );
    }

    /**
     * Find customers using database query with specification
     * 
     * @param DatabaseSpecification $specification The database specification
     * @return Customer[] Array of customers that satisfy the specification
     */
    protected function findByDatabaseSpecification(DatabaseSpecification $specification): array
    {
        $whereClause = $specification->apply($this->pdo);
        $sql = "SELECT id, name, type FROM customers WHERE {$whereClause}";
        
        $stmt = $this->pdo->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $customers = [];
        foreach ($rows as $row) {
            $customer = new Customer($row['type']);
            $customers[] = $customer;
        }
        
        return $customers;
    }

    /**
     * Get all customers (for demonstration purposes)
     * 
     * @return Customer[]
     */
    public function findAll(): array
    {
        if ($this->useDatabase) {
            $stmt = $this->pdo->query("SELECT id, name, type FROM customers");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $customers = [];
            foreach ($rows as $row) {
                $customers[] = new Customer($row['type']);
            }
            return $customers;
        }
        
        return $this->customers;
    }

    /**
     * Add a customer to the repository
     * 
     * @param Customer $customer The customer to add
     * @return void
     */
    public function add(Customer $customer): void
    {
        if ($this->useDatabase) {
            $stmt = $this->pdo->prepare("INSERT INTO customers (name, type) VALUES (?, ?)");
            $stmt->execute(['Customer ' . uniqid(), $customer->getType()]);
        } else {
            $this->customers[] = $customer;
        }
    }
}
