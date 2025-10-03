<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Credentials: true');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    $user_id = $_SESSION['user_id'] ?? 2;
    
    $pdo = new PDO("mysql:host=localhost;dbname=pesopal;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get budget categories
    $stmt = $pdo->prepare("SELECT * FROM budget_categories WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $formattedCategories = [];
    foreach ($categories as $cat) {
        $formattedCategories[] = [
            'id' => (int)$cat['id'],
            'title' => $cat['title'],
            'allocated' => (float)($cat['allocated_amount'] ?? 0),
            'spent' => (float)($cat['spent_amount'] ?? 0),
            'timeFrame' => $cat['time_frame'] ?? 'Monthly',
            'notes' => $cat['notes'] ?? '',
            'icon' => $cat['icon_class'] ?? 'bg-gray-100 text-gray-600 rounded-full p-1',
            'color' => $cat['color_class'] ?? 'bg-gray-500'
        ];
    }
    
    // If no categories found, create sample data
    if (empty($categories)) {
        $sampleCategories = [
            ['Food & Dining', 15000, 11883, 'bg-red-500', 'bg-red-100 text-red-600 rounded-full p-1'],
            ['Transportation', 8000, 4805, 'bg-blue-500', 'bg-blue-100 text-blue-600 rounded-full p-1'],
            ['Utilities', 6000, 4200, 'bg-yellow-500', 'bg-yellow-100 text-yellow-600 rounded-full p-1'],
            ['Shopping', 10000, 6500, 'bg-green-500', 'bg-green-100 text-green-600 rounded-full p-1'],
            ['Entertainment', 7000, 4200, 'bg-purple-500', 'bg-purple-100 text-purple-600 rounded-full p-1']
        ];
        
        $id = 1;
        foreach ($sampleCategories as $cat) {
            $formattedCategories[] = [
                'id' => $id++,
                'title' => $cat[0],
                'allocated' => (float)$cat[1],
                'spent' => (float)$cat[2],
                'timeFrame' => 'Monthly',
                'notes' => '',
                'icon' => $cat[4],
                'color' => $cat[3]
            ];
        }
    }
    
    echo json_encode([
        'success' => true,
        'data' => $formattedCategories
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>