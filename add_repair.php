<?php
include 'config/database.php';
checkLogin();
include 'includes/header.php';

// สร้างเลขที่ใบรับซ่อมอัตโนมัติ (เปลี่ยนจาก RO เป็น NO)
$stmt = $pdo->query("SELECT MAX(id) FROM repair_orders");
$lastId = $stmt->fetchColumn();
$newId = $lastId + 1;
$autoOrderNumber = sprintf("NO%05d", $newId);

// ตรวจสอบว่า NO00001 มีอยู่แล้วหรือไม่
$stmt = $pdo->prepare("SELECT COUNT(*) FROM repair_orders WHERE order_number = ?");
$stmt->execute(['NO00001']);
$hasNO00001 = $stmt->fetchColumn() > 0;

// หากไม่มี NO00001 ให้ใช้ NO00001 เป็นค่าเริ่มต้น
if (!$hasNO00001 && $newId == 1) {
    $autoOrderNumber = 'NO00001';
}
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">บันทึกใบรับซ่อม</h1>
            </div>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-plus-circle me-2"></i>บันทึกใบรับซ่อมใหม่
                    </h5>
                </div>
                <div class="card-body">
                    <form action="save_repair.php" method="POST" id="repairForm" enctype="multipart/form-data">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">ข้อมูลการรับซ่อม</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="order_number" class="form-label">
                                                    <strong>เลขที่ใบรับซ่อม</strong> 
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" class="form-control" id="order_number" 
                                                       name="order_number" value="<?php echo $autoOrderNumber; ?>" 
                                                       required pattern="[A-Za-z0-9]{1,20}"
                                                       title="เลขที่ใบรับซ่อมต้องเป็นตัวอักษรหรือตัวเลขเท่านั้น (สูงสุด 20 ตัวอักษร)">
                                                <div class="form-text">
                                                    <small>
                                                        <i class="fas fa-info-circle me-1"></i>
                                                        สามารถแก้ไขเลขที่ได้ตามต้องการ หรือใช้ระบบรันอัตโนมัติ
                                                    </small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="receive_date" class="form-label">
                                                    <strong>วันที่รับ</strong> 
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <input type="date" class="form-control" id="receive_date" 
                                                       name="receive_date" value="<?php echo date('Y-m-d'); ?>" required>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="appointment_date" class="form-label">วันนัด</label>
                                                <input type="date" class="form-control" id="appointment_date" name="appointment_date">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="model" class="form-label">รุ่น</label>
                                                <input type="text" class="form-control" id="model" name="model" placeholder="ระบุรุ่นอุปกรณ์">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="device_number" class="form-label">เบอร์เครื่อง</label>
                                                <input type="text" class="form-control" id="device_number" name="device_number" placeholder="ระบุเบอร์เครื่อง">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="accessories" class="form-label">อุปกรณ์ที่มา</label>
                                                <input type="text" class="form-control" id="accessories" name="accessories" placeholder="ระบุอุปกรณ์ที่มาด้วย">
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
                                            <label for="customer_name" class="form-label">
                                                <strong>ชื่อลูกค้า</strong> 
                                                <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" class="form-control" id="customer_name" name="customer_name" required placeholder="กรุณากรอกชื่อลูกค้า">
                                        </div>

                                        <div class="mb-3">
                                            <label for="customer_phone" class="form-label">โทรศัพท์</label>
                                            <input type="text" class="form-control" id="customer_phone" name="customer_phone" placeholder="กรุณากรอกเบอร์โทร">
                                        </div>

                                        <div class="mb-3">
                                            <label for="customer_address" class="form-label">ที่อยู่</label>
                                            <textarea class="form-control" id="customer_address" name="customer_address" rows="3" placeholder="กรุณากรอกที่อยู่"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ส่วนอัพโหลดรูปภาพใหม่ -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="fas fa-images me-2"></i>รูปภาพอุปกรณ์ที่นำมาซ่อม
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="repair_images" class="form-label">อัพโหลดรูปภาพ</label>
                                            <input type="file" class="form-control" id="repair_images" 
                                                   name="repair_images[]" multiple 
                                                   accept="image/*" 
                                                   onchange="previewImages(this)">
                                            <div class="form-text">
                                                <small>
                                                    <i class="fas fa-info-circle me-1"></i>
                                                    สามารถอัพโหลดได้หลายรูป (สูงสุด 10 รูป) ขนาดไฟล์ไม่เกิน 5MB ต่อรูป
                                                    รองรับไฟล์: JPG, JPEG, PNG, GIF
                                                </small>
                                            </div>
                                        </div>

                                        <!-- พรีวิวรูปภาพ -->
                                        <div id="imagePreview" class="row mt-3" style="display: none;">
                                            <div class="col-12">
                                                <h6 class="mb-3">พรีวิวรูปภาพ:</h6>
                                                <div id="previewContainer" class="row g-2"></div>
                                            </div>
                                        </div>

                                        <!-- รูปภาพตัวอย่าง -->
                                        <div class="mt-3 p-3 bg-light rounded">
                                            <h6 class="mb-2">
                                                <i class="fas fa-lightbulb me-2"></i>คำแนะนำการถ่ายรูป
                                            </h6>
                                            <div class="row small text-muted">
                                                <div class="col-md-4">
                                                    <i class="fas fa-check-circle me-1 text-success"></i>รูปด้านหน้าอุปกรณ์
                                                </div>
                                                <div class="col-md-4">
                                                    <i class="fas fa-check-circle me-1 text-success"></i>รูปด้านหลังอุปกรณ์
                                                </div>
                                                <div class="col-md-4">
                                                    <i class="fas fa-check-circle me-1 text-success"></i>รูปจุดที่เสีย
                                                </div>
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
                                            <textarea class="form-control" id="issue1" name="issue1" rows="2" placeholder="อธิบายอาการเสียหลัก"></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label for="issue2" class="form-label">อาการเสีย 2</label>
                                            <textarea class="form-control" id="issue2" name="issue2" rows="2" placeholder="อธิบายอาการเสียรอง (ถ้ามี)"></textarea>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="receiver_signature" class="form-label">ลงชื่อผู้รับ</label>
                                                <input type="text" class="form-control" id="receiver_signature" name="receiver_signature" placeholder="ชื่อผู้รับเครื่อง">
                                            </div>
                                            <div class="col-md-6">
                                                <label for="technician_signature" class="form-label">ลงชื่อผู้ซ่อม</label>
                                                <input type="text" class="form-control" id="technician_signature" name="technician_signature" placeholder="ชื่อช่างซ่อม">
                                            </div>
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
                                                    ระบบจะตรวจสอบเลขที่ใบรับซ่อมซ้ำก่อนบันทึก
                                                </small>
                                            </div>
                                            <div>
                                                <button type="submit" class="btn btn-primary btn-lg">
                                                    <i class="fas fa-save me-2"></i>บันทึกใบรับซ่อม
                                                </button>
                                                <a href="dashboard.php" class="btn btn-secondary btn-lg">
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const orderNumberInput = document.getElementById('order_number');
    const repairForm = document.getElementById('repairForm');
    
    // ฟังก์ชันตรวจสอบเลขที่ซ้ำ
    function checkOrderNumber() {
        const orderNumber = orderNumberInput.value.trim();
        if (orderNumber === '') return;
        
        fetch('check_order_number.php?order_number=' + encodeURIComponent(orderNumber))
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    orderNumberInput.classList.add('is-invalid');
                    orderNumberInput.classList.remove('is-valid');
                    if (!document.getElementById('orderNumberFeedback')) {
                        const feedback = document.createElement('div');
                        feedback.id = 'orderNumberFeedback';
                        feedback.className = 'invalid-feedback';
                        feedback.textContent = 'เลขที่ใบรับซ่อมนี้มีอยู่ในระบบแล้ว กรุณาใช้เลขที่อื่น';
                        orderNumberInput.parentNode.appendChild(feedback);
                    }
                } else {
                    orderNumberInput.classList.remove('is-invalid');
                    orderNumberInput.classList.add('is-valid');
                    const feedback = document.getElementById('orderNumberFeedback');
                    if (feedback) {
                        feedback.remove();
                    }
                }
            })
            .catch(error => {
                console.error('Error checking order number:', error);
            });
    }
    
    // ตรวจสอบเมื่อผู้ใช้พิมพ์เสร็จ
    orderNumberInput.addEventListener('blur', checkOrderNumber);
    
    // ตรวจสอบก่อนส่งฟอร์ม
    repairForm.addEventListener('submit', function(e) {
        const orderNumber = orderNumberInput.value.trim();
        
        if (orderNumber === '') {
            e.preventDefault();
            alert('กรุณากรอกเลขที่ใบรับซ่อม');
            orderNumberInput.focus();
            return false;
        }
        
        if (!/^[A-Za-z0-9]{1,20}$/.test(orderNumber)) {
            e.preventDefault();
            alert('เลขที่ใบรับซ่อมต้องเป็นตัวอักษรหรือตัวเลขเท่านั้น (สูงสุด 20 ตัวอักษร)');
            orderNumberInput.focus();
            return false;
        }

        // ตรวจสอบจำนวนไฟล์
        const fileInput = document.getElementById('repair_images');
        if (fileInput.files.length > 10) {
            e.preventDefault();
            alert('สามารถอัพโหลดได้สูงสุด 10 รูปเท่านั้น');
            return false;
        }

        // ตรวจสอบขนาดไฟล์
        for (let i = 0; i < fileInput.files.length; i++) {
            if (fileInput.files[i].size > 5 * 1024 * 1024) {
                e.preventDefault();
                alert(`ไฟล์ "${fileInput.files[i].name}" มีขนาดเกิน 5MB`);
                return false;
            }
        }
    });
    
    // เพิ่มปุ่มสร้างเลขที่อัตโนมัติ
    const generateButton = document.createElement('button');
    generateButton.type = 'button';
    generateButton.className = 'btn btn-outline-secondary btn-sm mt-1';
    generateButton.innerHTML = '<i class="fas fa-sync-alt me-1"></i>สร้างเลขที่อัตโนมัติ';
    generateButton.addEventListener('click', function() {
        fetch('generate_order_number.php')
            .then(response => response.json())
            .then(data => {
                if (data.order_number) {
                    orderNumberInput.value = data.order_number;
                    checkOrderNumber();
                }
            });
    });
    
    orderNumberInput.parentNode.appendChild(generateButton);
});

// ฟังก์ชันพรีวิวรูปภาพ
function previewImages(input) {
    const previewContainer = document.getElementById('previewContainer');
    const imagePreview = document.getElementById('imagePreview');
    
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
</script>

<style>
#previewContainer .card {
    transition: transform 0.2s;
}
#previewContainer .card:hover {
    transform: scale(1.05);
}
</style>

<?php include 'includes/footer.php'; ?>