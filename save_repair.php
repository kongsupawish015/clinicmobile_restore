<?php
include 'config/database.php';
checkLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_number = trim($_POST['order_number']);
    
    // ตรวจสอบว่าเลขที่ซ้ำหรือไม่
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM repair_orders WHERE order_number = ?");
    $stmt->execute([$order_number]);
    $count = $stmt->fetchColumn();
    
    if ($count > 0) {
        $_SESSION['error_message'] = "เลขที่ใบรับซ่อม '$order_number' มีอยู่ในระบบแล้ว กรุณาใช้เลขที่อื่น";
        header("Location: add_repair.php");
        exit();
    }
    
    try {
        // เริ่ม transaction
        $pdo->beginTransaction();
        
        // บันทึกข้อมูลใบรับซ่อม
        $stmt = $pdo->prepare("INSERT INTO repair_orders (
            order_number, customer_name, customer_address, customer_phone,
            receive_date, appointment_date, model, device_number,
            issue1, issue2, accessories, receiver_signature, 
            technician_signature, created_by
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $order_number,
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
            $_SESSION['user_id']
        ]);
        
        $repair_order_id = $pdo->lastInsertId();
        
        // อัพโหลดรูปภาพ
        if (isset($_FILES['repair_images']) && !empty($_FILES['repair_images']['name'][0])) {
            $uploadDir = 'uploads/repair_images/';
            
            // สร้างโฟลเดอร์ถ้ายังไม่มี
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // สร้างโฟลเดอร์สำหรับใบรับซ่อมนี้
            $orderUploadDir = $uploadDir . $order_number . '/';
            if (!file_exists($orderUploadDir)) {
                mkdir($orderUploadDir, 0777, true);
            }
            
            $images = $_FILES['repair_images'];
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $maxFileSize = 5 * 1024 * 1024; // 5MB
            
            for ($i = 0; $i < count($images['name']); $i++) {
                if ($images['error'][$i] === UPLOAD_ERR_OK) {
                    // ตรวจสอบประเภทไฟล์
                    $fileType = mime_content_type($images['tmp_name'][$i]);
                    if (!in_array($fileType, $allowedTypes)) {
                        throw new Exception("ไฟล์ " . $images['name'][$i] . " ไม่ใช่รูปภาพที่รองรับ");
                    }
                    
                    // ตรวจสอบขนาดไฟล์
                    if ($images['size'][$i] > $maxFileSize) {
                        throw new Exception("ไฟล์ " . $images['name'][$i] . " มีขนาดเกิน 5MB");
                    }
                    
                    // สร้างชื่อไฟล์ใหม่
                    $fileExtension = pathinfo($images['name'][$i], PATHINFO_EXTENSION);
                    $newFileName = uniqid() . '_' . time() . '.' . $fileExtension;
                    $filePath = $orderUploadDir . $newFileName;
                    
                    // อัพโหลดไฟล์
                    if (move_uploaded_file($images['tmp_name'][$i], $filePath)) {
                        // บันทึกลงฐานข้อมูล
                        $stmt = $pdo->prepare("INSERT INTO repair_images (repair_order_id, image_name, image_path) VALUES (?, ?, ?)");
                        $stmt->execute([$repair_order_id, $images['name'][$i], $filePath]);
                    } else {
                        throw new Exception("ไม่สามารถอัพโหลดไฟล์ " . $images['name'][$i] . " ได้");
                    }
                }
            }
        }
        
        // commit transaction
        $pdo->commit();
        
        $_SESSION['success_message'] = "บันทึกใบรับซ่อม $order_number เรียบร้อยแล้ว" . 
                                      (isset($_FILES['repair_images']) ? " และอัพโหลดรูปภาพเรียบร้อย" : "");
        header("Location: view_repair.php?id=" . $repair_order_id);
        exit();
        
    } catch(PDOException $e) {
        $pdo->rollBack();
        $_SESSION['error_message'] = "เกิดข้อผิดพลาด: " . $e->getMessage();
        header("Location: add_repair.php");
        exit();
    } catch(Exception $e) {
        $pdo->rollBack();
        $_SESSION['error_message'] = $e->getMessage();
        header("Location: add_repair.php");
        exit();
    }
} else {
    header("Location: add_repair.php");
    exit();
}
?>