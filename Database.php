<?php

/**
 * Database Class
 * 
 * Handles database setup and provides a PDO connection.
 * Uses SQLite in-memory database for demonstration purposes.
 */
class Database
{
    /**
     * PDO connection instance
     * 
     * @var PDO|null
     */
    protected static ?PDO $connection = null;

    /**
     * Get or create the database connection
     * 
     * @return PDO The PDO connection
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            // Use in-memory SQLite database
            self::$connection = new PDO('sqlite::memory:');
            self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        
        return self::$connection;
    }

    /**
     * Set up the database schema
     * 
     * @return void
     */
    public static function setup(): void
    {
        $pdo = self::getConnection();
        
        // Create customers table
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS customers (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                type TEXT NOT NULL
            )
        ");
    }

    /**
     * Seed the database with sample data
     * 
     * @return void
     */
    public static function seed(): void
    {
        $pdo = self::getConnection();
        
        // Clear existing data
        $pdo->exec("DELETE FROM customers");
        
        // Insert sample customers
        $customers = [
            ['John Doe', 'gold'],
            ['Jane Smith', 'silver'],
            ['Bob Johnson', 'bronze'],
            ['Alice Williams', 'gold'],
            ['Charlie Brown', 'silver'],
            ['Diana Prince', 'gold'],
        ];
        
        $stmt = $pdo->prepare("INSERT INTO customers (name, type) VALUES (?, ?)");
        
        foreach ($customers as $customer) {
            $stmt->execute($customer);
        }
    }

    /**
     * Reset the database (drop and recreate)
     * 
     * @return void
     */
    public static function reset(): void
    {
        self::setup();
        self::seed();
    }
}
