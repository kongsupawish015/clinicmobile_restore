<?php
include 'config/database.php';
checkLogin();

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

// ตรวจสอบว่ามีสิทธิ์ลบหรือไม่ (เฉพาะ admin)
if (!isAdmin()) {
    $_SESSION['error_message'] = "คุณไม่มีสิทธิ์ลบใบรับซ่อม";
    header("Location: dashboard.php");
    exit();
}

try {
    $stmt = $pdo->prepare("DELETE FROM repair_orders WHERE id = ?");
    $stmt->execute([$id]);
    
    $_SESSION['success_message'] = "ลบใบรับซ่อมเรียบร้อยแล้ว";
} catch(PDOException $e) {
    $_SESSION['error_message'] = "เกิดข้อผิดพลาด: " . $e->getMessage();
}

header("Location: dashboard.php");
exit();
?>