<nav id="sidebar" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-home me-2"></i>
                    หน้าหลัก
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="add_repair.php">
                    <i class="fas fa-plus-circle me-2"></i>
                    บันทึกใบรับซ่อม
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="search_repair.php">
                    <i class="fas fa-search me-2"></i>
                    ค้นหาใบซ่อม
                </a>
            </li>
            <?php if (isAdmin()): ?>
            <li class="nav-item">
                <a class="nav-link" href="user_data.php">
                    <i class="fas fa-users me-2"></i>
                    จัดการผู้ใช้
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt me-2"></i>
                    ออกจากระบบ
                </a>
            </li>
        </ul>
    </div>
</nav>