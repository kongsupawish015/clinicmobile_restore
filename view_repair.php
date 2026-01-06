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

include 'includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">ดูใบรับซ่อม</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="edit_repair.php?id=<?php echo $repair['id']; ?>" class="btn btn-warning me-2">แก้ไข</a>
                    <a href="generate_pdf.php?id=<?php echo $repair['id']; ?>" class="btn btn-success me-2" target="_blank">พิมพ์ PDF</a>
                    <a href="dashboard.php" class="btn btn-secondary">กลับ</a>
                </div>
            </div>

            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4 class="text-primary"># <?php echo $repair['order_number']; ?></h4>
                        </div>
                        <div class="col-md-6 text-end">
                            <?php
                            $status_badge = '';
                            switch ($repair['status']) {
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
                            echo $status_badge;
                            ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>ชื่อลูกค้า:</strong> <?php echo $repair['customer_name']; ?>
                        </div>
                        <div class="col-md-6">
                            <strong>โทรศัพท์:</strong> <?php echo $repair['customer_phone']; ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <strong>ที่อยู่:</strong> <?php echo $repair['customer_address']; ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>วันที่รับ:</strong> <?php echo $repair['receive_date']; ?>
                        </div>
                        <div class="col-md-6">
                            <strong>วันนัด:</strong> <?php echo $repair['appointment_date']; ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>รุ่น:</strong> <?php echo $repair['model']; ?>
                        </div>
                        <div class="col-md-6">
                            <strong>เบอร์เครื่อง:</strong> <?php echo $repair['device_number']; ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <strong>อุปกรณ์ที่มา:</strong> <?php echo $repair['accessories']; ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <strong>อาการเสีย 1:</strong> <?php echo $repair['issue1']; ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <strong>อาการเสีย 2:</strong> <?php echo $repair['issue2']; ?>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>ลงชื่อผู้รับ:</strong> <?php echo $repair['receiver_signature']; ?>
                        </div>
                        <div class="col-md-6">
                            <strong>ลงชื่อผู้ซ่อม:</strong> <?php echo $repair['technician_signature']; ?>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <small class="text-muted">สร้างเมื่อ: <?php echo $repair['created_at']; ?></small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ส่วนแสดงรูปภาพ -->
            <?php
            $stmt = $pdo->prepare("SELECT * FROM repair_images WHERE repair_order_id = ? ORDER BY uploaded_at");
            $stmt->execute([$repair['id']]);
            $images = $stmt->fetchAll();
            ?>

            <?php if (count($images) > 0): ?>
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-images me-2"></i>รูปภาพอุปกรณ์
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php foreach ($images as $image): ?>
                        <div class="col-md-3 col-6">
                            <div class="card">
                                <img src="<?php echo $image['image_path']; ?>" 
                                     class="card-img-top" 
                                     style="height: 200px; object-fit: cover; cursor: pointer;" 
                                     alt="<?php echo htmlspecialchars($image['image_name']); ?>"
                                     onclick="openImageModal('<?php echo $image['image_path']; ?>')">
                                <div class="card-body p-2">
                                    <small class="text-muted d-block text-truncate">
                                        <?php echo htmlspecialchars($image['image_name']); ?>
                                    </small>
                                    <small class="text-muted">
                                        <?php echo date('d/m/Y H:i', strtotime($image['uploaded_at'])); ?>
                                    </small>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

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
        </main>
    </div>
</div>

<script>
function openImageModal(imagePath) {
    document.getElementById('modalImage').src = imagePath;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}
</script>

<?php include 'includes/footer.php'; ?>