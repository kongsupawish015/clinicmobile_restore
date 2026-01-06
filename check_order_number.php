<?php
include 'config/database.php';

if (isset($_GET['order_number'])) {
    $order_number = trim($_GET['order_number']);
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM repair_orders WHERE order_number = ?");
    $stmt->execute([$order_number]);
    $count = $stmt->fetchColumn();
    
    header('Content-Type: application/json');
    echo json_encode(['exists' => $count > 0]);
    exit();
}

header('Content-Type: application/json');
echo json_encode(['exists' => false]);
?>