<?php
include 'config/database.php';
checkLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo->beginTransaction();
        
        // อัพเดทข้อมูลใบรับซ่อม
        $stmt = $pdo->prepare("UPDATE repair_orders SET
            customer_name = ?, customer_address = ?, customer_phone = ?,
            receive_date = ?, appointment_date = ?, model = ?, device_number = ?,
            issue1 = ?, issue2 = ?, accessories = ?, receiver_signature = ?, 
            technician_signature = ?, status = ?
            WHERE id = ?");
        
        $stmt->execute([
            $_POST['customer_name'],
            $_POST['customer_address'],
            $_POST['customer_phone'],
            $_POST['receive_date'],
            $_POST['appointment_date'],
            $_POST['model'],
            $_POST['device_number'],
            $_POST['issue1'],
            $_POST['issue2'],
            $_POST['accessories'],
            $_POST['receiver_signature'],
            $_POST['technician_signature'],
            $_POST['status'],
            $_POST['id']
        ]);
        
        // อัพโหลดรูปภาพใหม่ (ถ้ามี)
        if (isset($_FILES['new_repair_images']) && !empty($_FILES['new_repair_images']['name'][0])) {
            $repair_id = $_POST['id'];
            
            // ดึงข้อมูลใบรับซ่อมเพื่อใช้ order_number
            $stmt = $pdo->prepare("SELECT order_number FROM repair_orders WHERE id = ?");
            $stmt->execute([$repair_id]);
            $repair = $stmt->fetch();
            
            $uploadDir = 'uploads/repair_images/';
            $orderUploadDir = $uploadDir . $repair['order_number'] . '/';
            
            // สร้างโฟลเดอร์ถ้ายังไม่มี
            if (!file_exists($orderUploadDir)) {
                mkdir($orderUploadDir, 0777, true);
            }
            
            $images = $_FILES['new_repair_images'];
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $maxFileSize = 5 * 1024 * 1024;
            
            for ($i = 0; $i < count($images['name']); $i++) {
                if ($images['error'][$i] === UPLOAD_ERR_OK) {
                    $fileType = mime_content_type($images['tmp_name'][$i]);
                    if (!in_array($fileType, $allowedTypes)) {
                        throw new Exception("ไฟล์ " . $images['name'][$i] . " ไม่ใช่รูปภาพที่รองรับ");
                    }
                    
                    if ($images['size'][$i] > $maxFileSize) {
                        throw new Exception("ไฟล์ " . $images['name'][$i] . " มีขนาดเกิน 5MB");
                    }
                    
                    $fileExtension = pathinfo($images['name'][$i], PATHINFO_EXTENSION);
                    $newFileName = uniqid() . '_' . time() . '.' . $fileExtension;
                    $filePath = $orderUploadDir . $newFileName;
                    
                    if (move_uploaded_file($images['tmp_name'][$i], $filePath)) {
                        $stmt = $pdo->prepare("INSERT INTO repair_images (repair_order_id, image_name, image_path) VALUES (?, ?, ?)");
                        $stmt->execute([$repair_id, $images['name'][$i], $filePath]);
                    } else {
                        throw new Exception("ไม่สามารถอัพโหลดไฟล์ " . $images['name'][$i] . " ได้");
                    }
                }
            }
        }
        
        $pdo->commit();
        
        $_SESSION['success_message'] = "อัพเดทใบรับซ่อมเรียบร้อยแล้ว";
        header("Location: view_repair.php?id=" . $_POST['id']);
        exit();
        
    } catch(PDOException $e) {
        $pdo->rollBack();
        $_SESSION['error_message'] = "เกิดข้อผิดพลาด: " . $e->getMessage();
        header("Location: edit_repair.php?id=" . $_POST['id']);
        exit();
    } catch(Exception $e) {
        $pdo->rollBack();
        $_SESSION['error_message'] = $e->getMessage();
        header("Location: edit_repair.php?id=" . $_POST['id']);
        exit();
    }
} else {
    header("Location: dashboard.php");
    exit();
}
?>