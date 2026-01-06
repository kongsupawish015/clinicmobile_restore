<?php
include 'config/database.php';
checkLogin();

// ตรวจสอบสิทธิ์ (เฉพาะ admin)
if (!isAdmin()) {
    $_SESSION['error_message'] = "คุณไม่มีสิทธิ์ดำเนินการนี้";
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    
    // ตรวจสอบว่าผู้ใช้กำลังลบตัวเองหรือไม่
    if ($user_id == $_SESSION['user_id']) {
        $_SESSION['error_message'] = "คุณไม่สามารถลบบัญชีของคุณเองได้";
        header("Location: user_data.php");
        exit();
    }
    
    try {
        // ดึงข้อมูลผู้ใช้ก่อนลบ
        $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        if ($user) {
            // ลบผู้ใช้
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            
            $_SESSION['success_message'] = "ลบผู้ใช้ {$user['username']} เรียบร้อยแล้ว";
        } else {
            $_SESSION['error_message'] = "ไม่พบผู้ใช้ที่ต้องการลบ";
        }
        
    } catch(PDOException $e) {
        $_SESSION['error_message'] = "เกิดข้อผิดพลาด: " . $e->getMessage();
    }
    
    header("Location: user_data.php");
    exit();
} else {
    header("Location: user_data.php");
    exit();
}
?>