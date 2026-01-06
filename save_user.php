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
    $username = trim($_POST['username']);
    $full_name = trim($_POST['full_name']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    
    // ตรวจสอบข้อมูล
    $errors = [];
    
    if (empty($username) || empty($full_name) || empty($password)) {
        $errors[] = "กรุณากรอกข้อมูลให้ครบถ้วน";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน";
    }
    
    if (strlen($password) < 6) {
        $errors[] = "รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร";
    }
    
    // ตรวจสอบว่าชื่อผู้ใช้ซ้ำหรือไม่
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->rowCount() > 0) {
        $errors[] = "ชื่อผู้ใช้นี้มีอยู่ในระบบแล้ว";
    }
    
    if (empty($errors)) {
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $hashed_password, $full_name, $role]);
            
            $_SESSION['success_message'] = "เพิ่มผู้ใช้ $username เรียบร้อยแล้ว";
            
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