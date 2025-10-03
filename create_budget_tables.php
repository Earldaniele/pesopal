<?php
// Create budget tables for PesoPal
$host = 'localhost';
$dbname = 'pesopal';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Creating budget tables...\n\n";
    
    // Create budget_categories table
    $createBudgetCategories = "
    CREATE TABLE IF NOT EXISTS budget_categories (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) NOT NULL,
        title VARCHAR(255) NOT NULL,
        allocated DECIMAL(12,2) NOT NULL DEFAULT 0.00,
        spent DECIMAL(12,2) NOT NULL DEFAULT 0.00,
        time_frame VARCHAR(50) DEFAULT 'Monthly',
        icon_class VARCHAR(100) DEFAULT 'bg-gray-100 text-gray-600 rounded-full p-1',
        color_class VARCHAR(50) DEFAULT 'bg-gray-500',
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    $pdo->exec($createBudgetCategories);
    echo "✓ Created budget_categories table\n";
    
    // Create savings_goals table
    $createSavingsGoals = "
    CREATE TABLE IF NOT EXISTS savings_goals (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        user_id INT(11) NOT NULL,
        title VARCHAR(255) NOT NULL,
        target_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
        saved_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
        target_date DATE,
        icon_class VARCHAR(100) DEFAULT 'bg-gray-100 text-gray-600 rounded-full p-1',
        color VARCHAR(50) DEFAULT '#64748b',
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    $pdo->exec($createSavingsGoals);
    echo "✓ Created savings_goals table\n";
    
    // Insert sample data for user_id = 1 (adjust based on your user)
    echo "\nInserting sample data...\n";
    
    // Sample budget categories
    $sampleCategories = [
        ['Food & Dining', 12000, 9500, 'Monthly', 'bg-red-100 text-red-600 rounded-full p-1', 'bg-red-500'],
        ['Transportation', 8000, 4200, 'Monthly', 'bg-blue-100 text-blue-600 rounded-full p-1', 'bg-blue-500'],
        ['Entertainment', 9000, 7200, 'Monthly', 'bg-purple-100 text-purple-600 rounded-full p-1', 'bg-purple-500'],
        ['Shopping', 9000, 3200, 'Monthly', 'bg-green-100 text-green-600 rounded-full p-1', 'bg-green-500']
    ];
    
    $insertCategory = "INSERT INTO budget_categories (user_id, title, allocated, spent, time_frame, icon_class, color_class) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($insertCategory);
    
    foreach ($sampleCategories as $cat) {
        $stmt->execute([1, $cat[0], $cat[1], $cat[2], $cat[3], $cat[4], $cat[5]]);
    }
    echo "✓ Inserted sample budget categories\n";
    
    // Sample savings goals
    $sampleGoals = [
        ['Emergency Fund', 120000, 78500, '2024-12-31', 'bg-blue-100 text-blue-600 rounded-full p-1', '#2563eb'],
        ['Vacation Fund', 50000, 32000, '2024-06-30', 'bg-green-100 text-green-600 rounded-full p-1', '#22c55e'],
        ['New Laptop', 80000, 45000, '2024-03-31', 'bg-purple-100 text-purple-600 rounded-full p-1', '#a855f7']
    ];
    
    $insertGoal = "INSERT INTO savings_goals (user_id, title, target_amount, saved_amount, target_date, icon_class, color) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($insertGoal);
    
    foreach ($sampleGoals as $goal) {
        $stmt->execute([1, $goal[0], $goal[1], $goal[2], $goal[3], $goal[4], $goal[5]]);
    }
    echo "✓ Inserted sample savings goals\n";
    
    echo "\n✅ Budget tables created successfully!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>