<?php
$pdo = new PDO("mysql:host=localhost;dbname=pesopal;charset=utf8", 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Clear and create fresh data for user 2
$pdo->exec("DELETE FROM budget_categories WHERE user_id = 2");

$categories = [
    ['Food & Dining', 15000, 11883, 'bg-red-500', 'bg-red-100 text-red-600 rounded-full p-1'],
    ['Transportation', 8000, 4805, 'bg-blue-500', 'bg-blue-100 text-blue-600 rounded-full p-1'],
    ['Utilities', 6000, 4200, 'bg-yellow-500', 'bg-yellow-100 text-yellow-600 rounded-full p-1'],
    ['Shopping', 10000, 6500, 'bg-green-500', 'bg-green-100 text-green-600 rounded-full p-1'],
    ['Entertainment', 7000, 4200, 'bg-purple-500', 'bg-purple-100 text-purple-600 rounded-full p-1']
];

echo "Creating budget categories for user 2...\n\n";

foreach ($categories as $cat) {
    $stmt = $pdo->prepare("INSERT INTO budget_categories (user_id, title, allocated_amount, spent_amount, time_frame, color_class, icon_class) VALUES (2, ?, ?, ?, 'Monthly', ?, ?)");
    $stmt->execute([$cat[0], $cat[1], $cat[2], $cat[3], $cat[4]]);
    echo "✅ {$cat[0]}: ₱" . number_format($cat[2]) . " / ₱" . number_format($cat[1]) . "\n";
}

// Verify
$stmt = $pdo->query("SELECT COUNT(*) FROM budget_categories WHERE user_id = 2");
$count = $stmt->fetchColumn();
echo "\n📊 Total categories created: $count\n";

if ($count > 0) {
    echo "✅ Budget data ready! API should now work.\n";
} else {
    echo "❌ Something went wrong.\n";
}
?>