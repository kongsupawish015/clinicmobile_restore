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
    $full_name = trim($_POST['full_name']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    
    // ตรวจสอบข้อมูล
    $errors = [];
    
    if (empty($full_name)) {
        $errors[] = "กรุณากรอกชื่อ-สกุล";
    }
    
    if (!empty($password) && $password !== $confirm_password) {
        $errors[] = "รหัสผ่านใหม่และยืนยันรหัสผ่านไม่ตรงกัน";
    }
    
    if (!empty($password) && strlen($password) < 6) {
        $errors[] = "รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร";
    }
    
    if (empty($errors)) {
        try {
            // ดึงข้อมูลผู้ใช้ปัจจุบัน
            $stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $current_user = $stmt->fetch();
            
            if ($current_user) {
                // สร้างคำสั่ง SQL ตามข้อมูลที่ต้องการอัพเดท
                if (!empty($password)) {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, password = ?, role = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$full_name, $hashed_password, $role, $user_id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, role = ?, updated_at = NOW() WHERE id = ?");
                    $stmt->execute([$full_name, $role, $user_id]);
                }
                
                $_SESSION['success_message'] = "อัพเดทข้อมูลผู้ใช้ {$current_user['username']} เรียบร้อยแล้ว";
            } else {
                $_SESSION['error_message'] = "ไม่พบผู้ใช้ที่ต้องการแก้ไข";
            }
            
        } catch(PDOException $e) {
            $_SESSION['error_message'] = "เกิดข้อผิดพลาด: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = implode("<br>", $errors);
    }
    
    header("Location: user_data.php");
    exit();
} else {
    header("Location: user_data.php");
    exit();
}
?>