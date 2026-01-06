<?php
include 'config/database.php';
checkLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $image_id = $_POST['image_id'];
    $repair_id = $_POST['repair_id'];
    
    try {
        // ดึงข้อมูลรูปภาพก่อนลบ
        $stmt = $pdo->prepare("SELECT image_path FROM repair_images WHERE id = ? AND repair_order_id = ?");
        $stmt->execute([$image_id, $repair_id]);
        $image = $stmt->fetch();
        
        if ($image) {
            // ลบไฟล์รูปภาพจาก server
            if (file_exists($image['image_path'])) {
                unlink($image['image_path']);
            }
            
            // ลบข้อมูลจากฐานข้อมูล
            $stmt = $pdo->prepare("DELETE FROM repair_images WHERE id = ?");
            $stmt->execute([$image_id]);
            
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit();
        } else {
            throw new Exception("ไม่พบรูปภาพที่ต้องการลบ");
        }
        
    } catch(Exception $e) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        exit();
    }
}

header('Content-Type: application/json');
echo json_encode(['success' => false, 'error' => 'Invalid request']);
?>