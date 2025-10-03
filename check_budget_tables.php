<?php
// Check budget-related database tables
$host = 'localhost';
$dbname = 'pesopal';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== CHECKING BUDGET TABLES ===\n";
    
    // Check if budget_categories table exists
    try {
        $stmt = $pdo->query("DESCRIBE budget_categories");
        echo "✓ budget_categories table exists:\n";
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($columns as $column) {
            echo "  - " . $column['Field'] . " (" . $column['Type'] . ")\n";
        }
    } catch (PDOException $e) {
        echo "✗ budget_categories table does not exist\n";
    }
    
    echo "\n";
    
    // Check if savings_goals table exists
    try {
        $stmt = $pdo->query("DESCRIBE savings_goals");
        echo "✓ savings_goals table exists:\n";
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($columns as $column) {
            echo "  - " . $column['Field'] . " (" . $column['Type'] . ")\n";
        }
    } catch (PDOException $e) {
        echo "✗ savings_goals table does not exist\n";
    }
    
    echo "\n=== EXISTING TABLES ===\n";
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $table) {
        echo "- " . $table . "\n";
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>