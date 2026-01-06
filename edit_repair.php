<?php
include 'config/database.php';
checkLogin();

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM repair_orders WHERE id = ?");
$stmt->execute([$id]);
$repair = $stmt->fetch();

if (!$repair) {
    header("Location: dashboard.php");
    exit();
}

// ดึงรูปภาพทั้งหมดของใบรับซ่อมนี้
$stmt = $pdo->prepare("SELECT * FROM repair_images WHERE repair_order_id = ? ORDER BY uploaded_at");
$stmt->execute([$id]);
$images = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">แก้ไขใบรับซ่อม</h1>
            </div>

            <div class="card">
                <div class="card-body">
                    <form action="update_repair.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $repair['id']; ?>">
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">ข้อมูลการรับซ่อม</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="order_number" class="form-label">เลขที่ใบรับซ่อม</label>
                                                <input type="text" class="form-control" id="order_number" name="order_number" value="<?php echo $repair['order_number']; ?>" readonly>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="receive_date" class="form-label">วันที่รับ</label>
                                                <input type="date" class="form-control" id="receive_date" name="receive_date" value="<?php echo $repair['receive_date']; ?>" required>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="appointment_date" class="form-label">วันนัด</label>
                                                <input type="date" class="form-control" id="appointment_date" name="appointment_date" value="<?php echo $repair['appointment_date']; ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="model" class="form-label">รุ่น</label>
                                                <input type="text" class="form-control" id="model" name="model" value="<?php echo $repair['model']; ?>">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="device_number" class="form-label">เบอร์เครื่อง</label>
                                                <input type="text" class="form-control" id="device_number" name="device_number" value="<?php echo $repair['device_number']; ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="accessories" class="form-label">อุปกรณ์ที่มา</label>
                                                <input type="text" class="form-control" id="accessories" name="accessories" value="<?php echo $repair['accessories']; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">ข้อมูลลูกค้า</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="customer_name" class="form-label">ชื่อลูกค้า</label>
                                            <input type="text" class="form-control" id="customer_name" name="customer_name" value="<?php echo $repair['customer_name']; ?>" required>
                                        </div>

                                        <div class="mb-3">
                                            <label for="customer_phone" class="form-label">โทรศัพท์</label>
                                            <input type="text" class="form-control" id="customer_phone" name="customer_phone" value="<?php echo $repair['customer_phone']; ?>">
                                        </div>

                                        <div class="mb-3">
                                            <label for="customer_address" class="form-label">ที่อยู่</label>
                                            <textarea class="form-control" id="customer_address" name="customer_address" rows="2"><?php echo $repair['customer_address']; ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ส่วนจัดการรูปภาพ -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="fas fa-images me-2"></i>จัดการรูปภาพอุปกรณ์
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <!-- รูปภาพที่มีอยู่ -->
                                        <?php if (count($images) > 0): ?>
                                        <div class="mb-4">
                                            <h6>รูปภาพที่มีอยู่:</h6>
                                            <div class="row g-3" id="existingImages">
                                                <?php foreach ($images as $image): ?>
                                                <div class="col-md-3 col-6" id="image-<?php echo $image['id']; ?>">
                                                    <div class="card">
                                                        <img src="<?php echo $image['image_path']; ?>" 
                                                             class="card-img-top" 
                                                             style="height: 150px; object-fit: cover; cursor: pointer;" 
                                                             alt="<?php echo htmlspecialchars($image['image_name']); ?>"
                                                             onclick="openImageModal('<?php echo $image['image_path']; ?>')">
                                                        <div class="card-body p-2">
                                                            <small class="text-muted d-block text-truncate">
                                                                <?php echo htmlspecialchars($image['image_name']); ?>
                                                            </small>
                                                            <div class="mt-2">
                                                                <button type="button" class="btn btn-danger btn-sm w-100" 
                                                                        onclick="deleteImage(<?php echo $image['id']; ?>, '<?php echo $repair['id']; ?>')">
                                                                    <i class="fas fa-trash me-1"></i>ลบ
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <?php endif; ?>

                                        <!-- อัพโหลดรูปภาพใหม่ -->
                                        <div class="mb-3">
                                            <label for="new_repair_images" class="form-label">อัพโหลดรูปภาพเพิ่มเติม</label>
                                            <input type="file" class="form-control" id="new_repair_images" 
                                                   name="new_repair_images[]" multiple 
                                                   accept="image/*" 
                                                   onchange="previewNewImages(this)">
                                            <div class="form-text">
                                                <small>
                                                    <i class="fas fa-info-circle me-1"></i>
                                                    สามารถอัพโหลดได้หลายรูป (สูงสุด 10 รูป) ขนาดไฟล์ไม่เกิน 5MB ต่อรูป
                                                    รองรับไฟล์: JPG, JPEG, PNG, GIF
                                                </small>
                                            </div>
                                        </div>

                                        <!-- พรีวิวรูปภาพใหม่ -->
                                        <div id="newImagePreview" class="row mt-3" style="display: none;">
                                            <div class="col-12">
                                                <h6 class="mb-3">พรีวิวรูปภาพใหม่:</h6>
                                                <div id="newPreviewContainer" class="row g-2"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">อาการเสียและข้อมูลเพิ่มเติม</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="issue1" class="form-label">อาการเสีย 1</label>
                                            <textarea class="form-control" id="issue1" name="issue1" rows="2"><?php echo $repair['issue1']; ?></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="issue2" class="form-label">อาการเสีย 2</label>
                                            <textarea class="form-control" id="issue2" name="issue2" rows="2"><?php echo $repair['issue2']; ?></textarea>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="receiver_signature" class="form-label">ลงชื่อผู้รับ</label>
                                                <input type="text" class="form-control" id="receiver_signature" name="receiver_signature" value="<?php echo $repair['receiver_signature']; ?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="technician_signature" class="form-label">ลงชื่อผู้ซ่อม</label>
                                                <input type="text" class="form-control" id="technician_signature" name="technician_signature" value="<?php echo $repair['technician_signature']; ?>">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label for="status" class="form-label">สถานะ</label>
                                            <select class="form-control" id="status" name="status">
                                                <option value="received" <?php echo $repair['status'] == 'received' ? 'selected' : ''; ?>>รับเครื่องแล้ว</option>
                                                <option value="in_progress" <?php echo $repair['status'] == 'in_progress' ? 'selected' : ''; ?>>กำลังซ่อม</option>
                                                <option value="completed" <?php echo $repair['status'] == 'completed' ? 'selected' : ''; ?>>ซ่อมเสร็จ</option>
                                                <option value="delivered" <?php echo $repair['status'] == 'delivered' ? 'selected' : ''; ?>>ส่งคืนแล้ว</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ปุ่มดำเนินการ -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <small class="text-muted">
                                                    <i class="fas fa-lightbulb me-1"></i>
                                                    สามารถลบรูปภาพเดิมหรืออัพโหลดรูปภาพใหม่ได้
                                                </small>
                                            </div>
                                            <div>
                                                <button type="submit" class="btn btn-primary btn-lg">
                                                    <i class="fas fa-save me-2"></i>อัพเดทใบรับซ่อม
                                                </button>
                                                <a href="view_repair.php?id=<?php echo $repair['id']; ?>" class="btn btn-secondary btn-lg">
                                                    <i class="fas fa-times me-2"></i>ยกเลิก
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Modal สำหรับดูรูปภาพเต็ม -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">รูปภาพอุปกรณ์</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" class="img-fluid" alt="">
            </div>
        </div>
    </div>
</div>

<script>
// ฟังก์ชันเปิด modal ดูรูปภาพเต็ม
function openImageModal(imagePath) {
    document.getElementById('modalImage').src = imagePath;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}

// ฟังก์ชันลบรูปภาพ
function deleteImage(imageId, repairId) {
    if (confirm('คุณต้องการลบรูปภาพนี้ใช่หรือไม่?')) {
        fetch('delete_image.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `image_id=${imageId}&repair_id=${repairId}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // ลบรูปภาพจาก DOM
                document.getElementById(`image-${imageId}`).remove();
                // แสดงข้อความสำเร็จ
                showAlert('ลบรูปภาพเรียบร้อยแล้ว', 'success');
            } else {
                showAlert('เกิดข้อผิดพลาดในการลบรูปภาพ', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('เกิดข้อผิดพลาดในการลบรูปภาพ', 'danger');
        });
    }
}

// ฟังก์ชันพรีวิวรูปภาพใหม่
function previewNewImages(input) {
    const previewContainer = document.getElementById('newPreviewContainer');
    const imagePreview = document.getElementById('newImagePreview');
    
    previewContainer.innerHTML = '';
    
    if (input.files && input.files.length > 0) {
        imagePreview.style.display = 'block';
        
        for (let i = 0; i < input.files.length; i++) {
            const file = input.files[i];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const col = document.createElement('div');
                col.className = 'col-md-3 col-6';
                
                col.innerHTML = `
                    <div class="card">
                        <img src="${e.target.result}" class="card-img-top" style="height: 120px; object-fit: cover;" alt="Preview">
                        <div class="card-body p-2">
                            <small class="text-muted d-block text-truncate">${file.name}</small>
                            <small class="text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                        </div>
                    </div>
                `;
                
                previewContainer.appendChild(col);
            };
            
            reader.readAsDataURL(file);
        }
    } else {
        imagePreview.style.display = 'none';
    }
}

// ฟังก์ชันแสดงข้อความแจ้งเตือน
function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.querySelector('main').insertBefore(alertDiv, document.querySelector('main').firstChild);
    
    // ลบข้อความแจ้งเตือนหลังจาก 5 วินาที
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// ตรวจสอบก่อนส่งฟอร์ม
document.querySelector('form').addEventListener('submit', function(e) {
    const fileInput = document.getElementById('new_repair_images');
    
    // ตรวจสอบจำนวนไฟล์ใหม่
    if (fileInput.files.length > 10) {
        e.preventDefault();
        alert('สามารถอัพโหลดได้สูงสุด 10 รูปเท่านั้น');
        return false;
    }

    // ตรวจสอบขนาดไฟล์ใหม่
    for (let i = 0; i < fileInput.files.length; i++) {
        if (fileInput.files[i].size > 5 * 1024 * 1024) {
            e.preventDefault();
            alert(`ไฟล์ "${fileInput.files[i].name}" มีขนาดเกิน 5MB`);
            return false;
        }
    }
});
</script>

<style>
#existingImages .card,
#newPreviewContainer .card {
    transition: transform 0.2s;
}
#existingImages .card:hover,
#newPreviewContainer .card:hover {
    transform: scale(1.05);
}
</style>

<?php include 'includes/footer.php'; ?>