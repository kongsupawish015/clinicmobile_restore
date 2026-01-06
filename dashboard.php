<?php
include 'config/database.php';
checkLogin();
include 'includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
            <div class="position-sticky pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-home me-2"></i>หน้าหลัก
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add_repair.php">
                            <i class="fas fa-plus-circle me-2"></i>บันทึกใบรับซ่อม
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="search_repair.php">
                            <i class="fas fa-search me-2"></i>ค้นหาใบซ่อม
                        </a>
                    </li>
                    <?php if (isAdmin()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="user_data.php">
                            <i class="fas fa-users me-2"></i>จัดการผู้ใช้
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>ออกจากระบบ
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">
                    <i class="fas fa-tachometer-alt me-2"></i>แดชบอร์ด
                </h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <span class="btn btn-outline-secondary">
                            <i class="fas fa-user me-1"></i>สวัสดี, <?php echo $_SESSION['full_name']; ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-primary border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title text-white-50 mb-2">ใบรับซ่อมทั้งหมด</h6>
                                    <?php
                                    $stmt = $pdo->query("SELECT COUNT(*) FROM repair_orders");
                                    $total = $stmt->fetchColumn();
                                    ?>
                                    <h2 class="mb-0"><?php echo $total; ?></h2>
                                    <small class="text-white-50">รายการ</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-clipboard-list fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-primary-dark border-0 py-2">
                            <small><i class="fas fa-sync-alt me-1"></i>อัพเดทล่าสุด</small>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-success border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title text-white-50 mb-2">ซ่อมเสร็จแล้ว</h6>
                                    <?php
                                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM repair_orders WHERE status = 'completed'");
                                    $stmt->execute();
                                    $completed = $stmt->fetchColumn();
                                    ?>
                                    <h2 class="mb-0"><?php echo $completed; ?></h2>
                                    <small class="text-white-50">รายการ</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-check-circle fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-success-dark border-0 py-2">
                            <small><i class="fas fa-calendar-check me-1"></i>ดำเนินการเสร็จสิ้น</small>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-warning border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title text-white-50 mb-2">กำลังซ่อม</h6>
                                    <?php
                                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM repair_orders WHERE status = 'in_progress'");
                                    $stmt->execute();
                                    $inProgress = $stmt->fetchColumn();
                                    ?>
                                    <h2 class="mb-0"><?php echo $inProgress; ?></h2>
                                    <small class="text-white-50">รายการ</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-tools fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-warning-dark border-0 py-2">
                            <small><i class="fas fa-clock me-1"></i>กำลังดำเนินการ</small>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 mb-4">
                    <div class="card text-white bg-info border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title text-white-50 mb-2">รับเครื่องแล้ว</h6>
                                    <?php
                                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM repair_orders WHERE status = 'received'");
                                    $stmt->execute();
                                    $received = $stmt->fetchColumn();
                                    ?>
                                    <h2 class="mb-0"><?php echo $received; ?></h2>
                                    <small class="text-white-50">รายการ</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-box-open fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-info-dark border-0 py-2">
                            <small><i class="fas fa-inbox me-1"></i>รอดำเนินการ</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Stats Row -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <?php
                                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM repair_orders 
                                                         WHERE appointment_date < CURDATE() 
                                                         AND status NOT IN ('completed', 'delivered')");
                                    $stmt->execute();
                                    $overdue = $stmt->fetchColumn();
                                    ?>
                                    <h5 class="card-title text-danger mb-1"><?php echo $overdue; ?></h5>
                                    <p class="card-text text-muted mb-0">งานเลยกำหนด</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-truck fa-2x text-secondary"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <?php
                                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM repair_orders WHERE status = 'delivered'");
                                    $stmt->execute();
                                    $delivered = $stmt->fetchColumn();
                                    ?>
                                    <h5 class="card-title text-secondary mb-1"><?php echo $delivered; ?></h5>
                                    <p class="card-text text-muted mb-0">ส่งคืนแล้ว</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-calendar-day fa-2x text-primary"></i>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <?php
                                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM repair_orders 
                                                         WHERE appointment_date = CURDATE() 
                                                         AND status NOT IN ('completed', 'delivered')");
                                    $stmt->execute();
                                    $todayAppointments = $stmt->fetchColumn();
                                    ?>
                                    <h5 class="card-title text-primary mb-1"><?php echo $todayAppointments; ?></h5>
                                    <p class="card-text text-muted mb-0">นัดซ่อมวันนี้</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-history me-2"></i>ใบรับซ่อมล่าสุด
                        </h5>
                        <a href="search_repair.php" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-search me-1"></i>ค้นหาทั้งหมด
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th width="15%">เลขที่ใบรับซ่อม</th>
                                    <th width="20%">ชื่อลูกค้า</th>
                                    <th width="15%">วันที่รับ</th>
                                    <th width="15%">วันที่นัด</th>
                                    <th width="15%">สถานะ</th>
                                    <th width="20%">ดำเนินการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $stmt = $pdo->query("SELECT * FROM repair_orders ORDER BY created_at DESC LIMIT 10");
                                while ($row = $stmt->fetch()) {
                                    $status_badge = '';
                                    $is_overdue = false;
                                    
                                    // ตรวจสอบว่าเลยวันนัดหรือไม่
                                    if (!empty($row['appointment_date']) && $row['status'] != 'completed' && $row['status'] != 'delivered') {
                                        $appointment_date = new DateTime($row['appointment_date']);
                                        $today = new DateTime();
                                        if ($appointment_date < $today) {
                                            $is_overdue = true;
                                        }
                                    }
                                    
                                    switch ($row['status']) {
                                        case 'received':
                                            $status_badge = '<span class="badge bg-info">รับเครื่องแล้ว</span>';
                                            break;
                                        case 'in_progress':
                                            $status_badge = '<span class="badge bg-warning">กำลังซ่อม</span>';
                                            break;
                                        case 'completed':
                                            $status_badge = '<span class="badge bg-success">ซ่อมเสร็จ</span>';
                                            break;
                                        case 'delivered':
                                            $status_badge = '<span class="badge bg-secondary">ส่งคืนแล้ว</span>';
                                            break;
                                    }
                                    
                                    // เพิ่ม badge สำหรับงานที่เลยวันนัด
                                    if ($is_overdue) {
                                        $status_badge .= ' <span class="badge bg-danger">เลยวันนัด</span>';
                                    }
                                    
                                    echo "<tr class='" . ($is_overdue ? 'table-warning' : '') . "'>
                                        <td>
                                            <strong>{$row['order_number']}</strong>
                                            " . ($is_overdue ? '<i class="fas fa-exclamation-triangle text-danger ms-1" title="เลยวันนัด"></i>' : '') . "
                                        </td>
                                        <td>{$row['customer_name']}</td>
                                        <td>" . date('d/m/Y', strtotime($row['receive_date'])) . "</td>
                                        <td>" . (!empty($row['appointment_date']) ? date('d/m/Y', strtotime($row['appointment_date'])) : '-') . "</td>
                                        <td>{$status_badge}</td>
                                        <td>
                                            <div class='btn-group btn-group-sm'>
                                                <a href='view_repair.php?id={$row['id']}' class='btn btn-info' title='ดูรายละเอียด'>
                                                    <i class='fas fa-eye'></i>
                                                </a>
                                                <a href='edit_repair.php?id={$row['id']}' class='btn btn-warning' title='แก้ไข'>
                                                    <i class='fas fa-edit'></i>
                                                </a>
                                                <a href='generate_pdf.php?id={$row['id']}' class='btn btn-success' target='_blank' title='พิมพ์ PDF'>
                                                    <i class='fas fa-file-pdf'></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>";
                                }
                                
                                if ($stmt->rowCount() == 0) {
                                    echo "<tr>
                                        <td colspan='6' class='text-center text-muted py-4'>
                                            <i class='fas fa-inbox fa-2x mb-3'></i><br>
                                            ไม่มีข้อมูลใบรับซ่อม
                                        </td>
                                    </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-bolt me-2"></i>การดำเนินการด่วน
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <a href="add_repair.php" class="btn btn-primary w-100 h-100 py-3">
                                        <i class="fas fa-plus-circle fa-2x mb-2"></i><br>
                                        <span>บันทึกใบรับซ่อม</span>
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="search_repair.php" class="btn btn-success w-100 h-100 py-3">
                                        <i class="fas fa-search fa-2x mb-2"></i><br>
                                        <span>ค้นหาใบซ่อม</span>
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="search_repair.php?filter=today" class="btn btn-info w-100 h-100 py-3">
                                        <i class="fas fa-calendar-day fa-2x mb-2"></i><br>
                                        <span>นัดซ่อมวันนี้</span>
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="search_repair.php?filter=overdue" class="btn btn-warning w-100 h-100 py-3">
                                        <i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>
                                        <span>งานเลยกำหนด</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // เพิ่มเอฟเฟกต์ hover ให้กับการ์ดสถิติ
    const statCards = document.querySelectorAll('.card.text-white');
    statCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.transition = 'all 0.3s ease';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // เพิ่มเอฟเฟกต์ให้ปุ่มด่วน
    const quickActions = document.querySelectorAll('.btn.w-100.h-100');
    quickActions.forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
            this.style.transition = 'all 0.3s ease';
        });
        
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>