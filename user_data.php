<?php
include 'config/database.php';
checkLogin();

// ตรวจสอบสิทธิ์ (เฉพาะ admin)
if (!isAdmin()) {
    $_SESSION['error_message'] = "คุณไม่มีสิทธิ์เข้าถึงหน้านี้";
    header("Location: dashboard.php");
    exit();
}

// ดึงข้อมูลผู้ใช้ทั้งหมด
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">จัดการผู้ใช้</h1>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="fas fa-user-plus me-2"></i>เพิ่มผู้ใช้ใหม่
                </button>
            </div>

            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo $_SESSION['success_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo $_SESSION['error_message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error_message']); ?>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users me-2"></i>รายชื่อผู้ใช้ทั้งหมด
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="15%">ชื่อผู้ใช้</th>
                                    <th width="20%">ชื่อ-สกุล</th>
                                    <th width="15%">บทบาท</th>
                                    <th width="15%">วันที่สร้าง</th>
                                    <th width="20%">อัพเดทล่าสุด</th>
                                    <th width="10%">ดำเนินการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($users) > 0): ?>
                                    <?php foreach ($users as $index => $user): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                                <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                                    <span class="badge bg-info">คุณ</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                            <td>
                                                <?php if ($user['role'] == 'admin'): ?>
                                                    <span class="badge bg-danger">ผู้ดูแลระบบ</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">ผู้ใช้ทั่วไป</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?></td>
                                            <td>
                                                <?php 
                                                // ถ้ามีการอัพเดทรหัสผ่านล่าสุด
                                                $last_updated = !empty($user['updated_at']) && $user['updated_at'] != $user['created_at'] 
                                                    ? date('d/m/Y H:i', strtotime($user['updated_at'])) 
                                                    : 'ยังไม่เคยอัพเดท';
                                                echo $last_updated;
                                                ?>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <button type="button" class="btn btn-warning" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#editUserModal"
                                                            data-user-id="<?php echo $user['id']; ?>"
                                                            data-username="<?php echo htmlspecialchars($user['username']); ?>"
                                                            data-full-name="<?php echo htmlspecialchars($user['full_name']); ?>"
                                                            data-role="<?php echo $user['role']; ?>">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                        <button type="button" class="btn btn-danger" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#deleteUserModal"
                                                                data-user-id="<?php echo $user['id']; ?>"
                                                                data-username="<?php echo htmlspecialchars($user['username']); ?>">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="button" class="btn btn-outline-secondary" disabled>
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="fas fa-users fa-2x mb-3"></i><br>
                                            ไม่พบข้อมูลผู้ใช้
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- สถิติผู้ใช้ -->
                    <div class="row mt-4">
                        <div class="col-md-3">
                            <div class="card text-white bg-primary">
                                <div class="card-body text-center">
                                    <h4><?php echo count($users); ?></h4>
                                    <small>ผู้ใช้ทั้งหมด</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-danger">
                                <div class="card-body text-center">
                                    <h4><?php echo count(array_filter($users, fn($u) => $u['role'] == 'admin')); ?></h4>
                                    <small>ผู้ดูแลระบบ</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-secondary">
                                <div class="card-body text-center">
                                    <h4><?php echo count(array_filter($users, fn($u) => $u['role'] == 'user')); ?></h4>
                                    <small>ผู้ใช้ทั่วไป</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card text-white bg-success">
                                <div class="card-body text-center">
                                    <h4><?php echo count(array_filter($users, fn($u) => $u['id'] == $_SESSION['user_id'])); ?></h4>
                                    <small>ผู้ใช้ปัจจุบัน</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Modal เพิ่มผู้ใช้ -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="save_user.php" method="POST" id="addUserForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">
                        <i class="fas fa-user-plus me-2"></i>เพิ่มผู้ใช้ใหม่
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="username" class="form-label">ชื่อผู้ใช้ <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="username" name="username" required 
                               pattern="[a-zA-Z0-9_]{3,50}" 
                               title="ชื่อผู้ใช้ต้องประกอบด้วยตัวอักษรภาษาอังกฤษ ตัวเลข และขีดล่าง เท่านั้น (3-50 ตัวอักษร)">
                        <div class="form-text">ชื่อผู้ใช้ต้องประกอบด้วยตัวอักษรภาษาอังกฤษ ตัวเลข และขีดล่าง เท่านั้น</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="full_name" class="form-label">ชื่อ-สกุล <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">รหัสผ่าน <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" required 
                               minlength="6"
                               title="รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร">
                        <div class="form-text">รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">ยืนยันรหัสผ่าน <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="role" class="form-label">บทบาท <span class="text-danger">*</span></label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="user">ผู้ใช้ทั่วไป</option>
                            <option value="admin">ผู้ดูแลระบบ</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                    <button type="submit" class="btn btn-primary">บันทึกผู้ใช้</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal แก้ไขผู้ใช้ -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="update_user.php" method="POST" id="editUserForm">
                <input type="hidden" id="edit_user_id" name="user_id">
                <div class="modal-header">
                    <h5 class="modal-title" id="editUserModalLabel">
                        <i class="fas fa-edit me-2"></i>แก้ไขข้อมูลผู้ใช้
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_username" class="form-label">ชื่อผู้ใช้</label>
                        <input type="text" class="form-control" id="edit_username" readonly style="background-color: #f8f9fa;">
                        <div class="form-text">ไม่สามารถเปลี่ยนชื่อผู้ใช้ได้</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_full_name" class="form-label">ชื่อ-สกุล <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_full_name" name="full_name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_password" class="form-label">รหัสผ่านใหม่</label>
                        <input type="password" class="form-control" id="edit_password" name="password"
                               minlength="6"
                               title="รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร">
                        <div class="form-text">เว้นว่างไว้หากไม่ต้องการเปลี่ยนรหัสผ่าน</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_confirm_password" class="form-label">ยืนยันรหัสผ่านใหม่</label>
                        <input type="password" class="form-control" id="edit_confirm_password" name="confirm_password">
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_role" class="form-label">บทบาท <span class="text-danger">*</span></label>
                        <select class="form-select" id="edit_role" name="role" required>
                            <option value="user">ผู้ใช้ทั่วไป</option>
                            <option value="admin">ผู้ดูแลระบบ</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                    <button type="submit" class="btn btn-primary">อัพเดทข้อมูล</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal ลบผู้ใช้ -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="delete_user.php" method="POST">
                <input type="hidden" id="delete_user_id" name="user_id">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteUserModalLabel">
                        <i class="fas fa-exclamation-triangle me-2 text-warning"></i>ยืนยันการลบผู้ใช้
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-circle me-2"></i>คำเตือน</h6>
                        <p class="mb-2">คุณกำลังจะลบผู้ใช้: <strong id="delete_username"></strong></p>
                        <p class="mb-0">การกระทำนี้ไม่สามารถย้อนกลับได้ และผู้ใช้จะไม่สามารถเข้าสู่ระบบได้อีก</p>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="confirmDelete" required>
                        <label class="form-check-label" for="confirmDelete">
                            ฉันเข้าใจและต้องการลบผู้ใช้นี้
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-danger" id="btnConfirmDelete" disabled>ลบผู้ใช้</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal แก้ไขผู้ใช้
    const editUserModal = document.getElementById('editUserModal');
    editUserModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const userId = button.getAttribute('data-user-id');
        const username = button.getAttribute('data-username');
        const fullName = button.getAttribute('data-full-name');
        const role = button.getAttribute('data-role');
        
        document.getElementById('edit_user_id').value = userId;
        document.getElementById('edit_username').value = username;
        document.getElementById('edit_full_name').value = fullName;
        document.getElementById('edit_role').value = role;
    });
    
    // Modal ลบผู้ใช้
    const deleteUserModal = document.getElementById('deleteUserModal');
    deleteUserModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const userId = button.getAttribute('data-user-id');
        const username = button.getAttribute('data-username');
        
        document.getElementById('delete_user_id').value = userId;
        document.getElementById('delete_username').textContent = username;
    });
    
    // ตรวจสอบการยืนยันการลบ
    const confirmDelete = document.getElementById('confirmDelete');
    const btnConfirmDelete = document.getElementById('btnConfirmDelete');
    
    confirmDelete.addEventListener('change', function() {
        btnConfirmDelete.disabled = !this.checked;
    });
    
    // ตรวจสอบรหัสผ่านในการเพิ่มผู้ใช้
    const addUserForm = document.getElementById('addUserForm');
    addUserForm.addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน');
            return false;
        }
    });
    
    // ตรวจสอบรหัสผ่านในการแก้ไขผู้ใช้
    const editUserForm = document.getElementById('editUserForm');
    editUserForm.addEventListener('submit', function(e) {
        const password = document.getElementById('edit_password').value;
        const confirmPassword = document.getElementById('edit_confirm_password').value;
        
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('รหัสผ่านใหม่และยืนยันรหัสผ่านไม่ตรงกัน');
            return false;
        }
    });
    
    // Auto-focus ใน modal
    const addUserModal = new bootstrap.Modal(document.getElementById('addUserModal'));
    const editUserModalInstance = new bootstrap.Modal(document.getElementById('editUserModal'));
    
    document.getElementById('addUserModal').addEventListener('shown.bs.modal', function() {
        document.getElementById('username').focus();
    });
});
</script>

<?php include 'includes/footer.php'; ?>