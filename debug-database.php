<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=pesopal;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== TESTING DATABASE CONNECTION ===\n";
    
    // Check if table exists
    $tables = $pdo->query("SHOW TABLES LIKE 'budget_categories'")->fetchAll();
    if (count($tables) == 0) {
        echo "❌ budget_categories table does not exist!\n";
        
        // Create the table
        echo "Creating budget_categories table...\n";
        $pdo->exec("
            CREATE TABLE budget_categories (
                id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT NOT NULL,
                title VARCHAR(100) NOT NULL,
                allocated_amount DECIMAL(12, 2) NOT NULL,
                spent_amount DECIMAL(12, 2) DEFAULT 0.00,
                time_frame VARCHAR(50) DEFAULT 'Monthly',
                notes TEXT,
                color_class VARCHAR(50) DEFAULT 'bg-gray-500',
                icon_class VARCHAR(100) DEFAULT 'bg-gray-100 text-gray-600 rounded-full p-1',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ");
        echo "✅ Table created!\n";
    } else {
        echo "✅ budget_categories table exists\n";
    }
    
    // Show table structure
    echo "\n=== TABLE STRUCTURE ===\n";
    $columns = $pdo->query("DESCRIBE budget_categories")->fetchAll();
    foreach ($columns as $col) {
        echo "- {$col['Field']} ({$col['Type']})\n";
    }
    
    // Insert test data
    echo "\n=== INSERTING DATA ===\n";
    $pdo->exec("DELETE FROM budget_categories WHERE user_id = 2");
    
    $stmt = $pdo->prepare("INSERT INTO budget_categories (user_id, title, allocated_amount, spent_amount, color_class, icon_class) VALUES (2, 'Food & Dining', 15000.00, 11883.00, 'bg-red-500', 'bg-red-100 text-red-600 rounded-full p-1')");
    
    if ($stmt->execute()) {
        echo "✅ Test data inserted successfully!\n";
    } else {
        echo "❌ Failed to insert data\n";
        print_r($stmt->errorInfo());
    }
    
    // Verify data
    echo "\n=== VERIFICATION ===\n";
    $stmt = $pdo->query("SELECT * FROM budget_categories WHERE user_id = 2");
    $categories = $stmt->fetchAll();
    
    echo "Found " . count($categories) . " categories for user 2:\n";
    foreach ($categories as $cat) {
        echo "- ID: {$cat['id']}, Title: {$cat['title']}, Allocated: {$cat['allocated_amount']}\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>