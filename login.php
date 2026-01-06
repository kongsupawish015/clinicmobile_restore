<?php
include 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role'];
        
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - Mobile Clinic</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .login-body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .shop-name {
            font-family: 'Arial', sans-serif;
            font-size: 2.5rem;
            font-weight: bold;
            color: #ffffff;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            margin-bottom: 0.5rem;
        }
        .shop-tagline {
            font-size: 1rem;
            color: #e3f2fd;
            margin-bottom: 1.5rem;
            font-weight: 300;
        }
        .login-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .card-header {
            border-radius: 15px 15px 0 0 !important;
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            padding: 2rem 1rem;
            border: none;
        }
        .system-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0;
            color: white;
        }
        .btn-primary {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 12px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(33, 150, 243, 0.4);
            background: linear-gradient(135deg, #1976D2 0%, #1565C0 100%);
        }
        .form-control {
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #2196F3;
            box-shadow: 0 0 0 0.2rem rgba(33, 150, 243, 0.25);
        }
        .form-label {
            font-weight: 600;
            color: #455a64;
            margin-bottom: 8px;
        }
        .alert-danger {
            background-color: #ffebee;
            border: 1px solid #f44336;
            color: #c62828;
            border-radius: 8px;
        }
        .footer-contact {
            color: #e3f2fd;
            font-size: 0.9rem;
        }
        .footer-contact i {
            color: #bbdefb;
        }
    </style>
</head>
<body class="login-body">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-5">
                <!-- ชื่อร้าน -->
                <div class="text-center text-white mb-4">
                    <div class="shop-name">Mobile Clinic</div>
                    <div class="shop-tagline">รับซ่อมมือถือ , วิทยุ และ อุปกรณ์อิเล็กทรอนิกส์ต่างๆ</div>
                </div>
                
                <div class="card login-card">
                    <div class="card-header text-white text-center">
                        <h4 class="system-title mb-0">
                            <i class="fas fa-sign-in-alt me-2"></i>เข้าสู่ระบบ
                        </h4>
                        <small class="opacity-85">ระบบจัดการใบรับซ่อม</small>
                    </div>
                    <div class="card-body p-4">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label">
                                    <i class="fas fa-user me-2 text-primary"></i>ชื่อผู้ใช้
                                </label>
                                <input type="text" class="form-control" id="username" name="username" 
                                       placeholder="กรอกชื่อผู้ใช้" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock me-2 text-primary"></i>รหัสผ่าน
                                </label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="กรอกรหัสผ่าน" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2 mt-3">
                                <i class="fas fa-sign-in-alt me-2"></i>เข้าสู่ระบบ
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="text-center mt-4 footer-contact">
                    <small>
                        <i class="fas fa-phone me-1"></i> 089-6522694 | 
                        <i class="fas fa-map-marker-alt me-1 ms-2"></i> Mobile Clinic
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>