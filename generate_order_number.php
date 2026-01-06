<?php
include 'config/database.php';

// หาเลขที่ล่าสุด (เปลี่ยนจาก RO เป็น NO)
$stmt = $pdo->query("SELECT order_number FROM repair_orders WHERE order_number LIKE 'NO%' ORDER BY id DESC LIMIT 1");
$lastOrder = $stmt->fetch();

if ($lastOrder) {
    // แยกตัวเลขจาก NO00001
    $lastNumber = intval(substr($lastOrder['order_number'], 2));
    $newNumber = $lastNumber + 1;
    $newOrderNumber = 'NO' . str_pad($newNumber, 5, '0', STR_PAD_LEFT);
} else {
    $newOrderNumber = 'NO00001';
}

header('Content-Type: application/json');
echo json_encode(['order_number' => $newOrderNumber]);
?>