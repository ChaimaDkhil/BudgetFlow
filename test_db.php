<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/models/BudgetMember.php';

try {
    $db = Database::getInstance();
    echo "Connected to DB.\n";
    
    // Simulate finding a shared budget to test
    $stmt = $db->query("SELECT budget_id, user_id FROM budget_members LIMIT 1");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    print_r($row);

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
