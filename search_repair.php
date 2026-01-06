<?php
include 'config/database.php';
checkLogin();
include 'includes/header.php';

$search_results = [];
$search_term = '';
$search_date_from = '';
$search_date_to = '';
$search_type = 'all'; // all, order_number, customer, phone, date

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $search_term = trim($_POST['search_term']);
    $search_date_from = $_POST['search_date_from'];
    $search_date_to = $_POST['search_date_to'];
    $search_type = $_POST['search_type'];
    
    // สร้างคำสั่ง SQL ตามประเภทการค้นหา
    $sql = "SELECT * FROM repair_orders WHERE 1=1";
    $params = [];
    
    if ($search_type == 'all' || $search_type == 'order_number' || $search_type == 'customer' || $search_type == 'phone') {
        if (!empty($search_term)) {
            if ($search_type == 'all') {
                $sql .= " AND (order_number LIKE ? OR customer_name LIKE ? OR customer_phone LIKE ?)";
                $search_pattern = "%$search_term%";
                $params = array_merge($params, [$search_pattern, $search_pattern, $search_pattern]);
            } elseif ($search_type == 'order_number') {
                $sql .= " AND order_number LIKE ?";
                $params[] = "%$search_term%";
            } elseif ($search_type == 'customer') {
                $sql .= " AND customer_name LIKE ?";
                $params[] = "%$search_term%";
            } elseif ($search_type == 'phone') {
                $sql .= " AND customer_phone LIKE ?";
                $params[] = "%$search_term%";
            }
        }
    }
    
    // ค้นหาด้วยวันที่
    if (!empty($search_date_from) && !empty($search_date_to)) {
        $sql .= " AND receive_date BETWEEN ? AND ?";
        $params[] = $search_date_from;
        $params[] = $search_date_to;
    } elseif (!empty($search_date_from)) {
        $sql .= " AND receive_date >= ?";
        $params[] = $search_date_from;
    } elseif (!empty($search_date_to)) {
        $sql .= " AND receive_date <= ?";
        $params[] = $search_date_to;
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $search_results = $stmt->fetchAll();
}
?>

<div class="container-fluid">
    <div class="row">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">ค้นหาใบซ่อม</h1>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <form method="POST" id="searchForm">
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label for="search_type" class="form-label">ประเภทการค้นหา</label>
                                <select class="form-select" id="search_type" name="search_type">
                                    <option value="all" <?php echo $search_type == 'all' ? 'selected' : ''; ?>>ค้นหาทั้งหมด</option>
                                    <option value="order_number" <?php echo $search_type == 'order_number' ? 'selected' : ''; ?>>เลขที่ใบรับซ่อม</option>
                                    <option value="customer" <?php echo $search_type == 'customer' ? 'selected' : ''; ?>>ชื่อลูกค้า</option>
                                    <option value="phone" <?php echo $search_type == 'phone' ? 'selected' : ''; ?>>เบอร์โทรศัพท์</option>
                                    <option value="date" <?php echo $search_type == 'date' ? 'selected' : ''; ?>>ค้นหาด้วยวันที่</option>
                                </select>
                            </div>
                            <div class="col-md-6" id="search_term_container">
                                <label for="search_term" class="form-label">คำค้นหา</label>
                                <input type="text" class="form-control" id="search_term" name="search_term" 
                                       placeholder="ค้นหาด้วยเลขที่ใบรับซ่อม, ชื่อลูกค้า, หรือเบอร์โทร" 
                                       value="<?php echo htmlspecialchars($search_term); ?>">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button class="btn btn-primary w-100" type="submit">
                                    <i class="fas fa-search me-2"></i>ค้นหา
                                </button>
                            </div>
                        </div>

                        <!-- ส่วนค้นหาด้วยวันที่ (ซ่อนไว้ตอนแรก) -->
                        <div class="row mb-3" id="date_search_container" style="display: none;">
                            <div class="col-md-4">
                                <label for="search_date_from" class="form-label">วันที่รับตั้งแต่</label>
                                <input type="date" class="form-control" id="search_date_from" name="search_date_from" 
                                       value="<?php echo $search_date_from; ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="search_date_to" class="form-label">ถึงวันที่</label>
                                <input type="date" class="form-control" id="search_date_to" name="search_date_to" 
                                       value="<?php echo $search_date_to; ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">&nbsp;</label>
                                <div>
                                    <button type="button" id="btn_today" class="btn btn-outline-secondary btn-sm">วันนี้</button>
                                    <button type="button" id="btn_week" class="btn btn-outline-secondary btn-sm">7 วันที่ผ่านมา</button>
                                    <button type="button" id="btn_month" class="btn btn-outline-secondary btn-sm">30 วันที่ผ่านมา</button>
                                </div>
                            </div>
                        </div>

                        <!-- ตัวกรองเพิ่มเติม -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="show_only_pending" name="show_only_pending">
                                    <label class="form-check-label" for="show_only_pending">แสดงเฉพาะที่ยังซ่อมไม่เสร็จ</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" id="show_overdue" name="show_overdue">
                                    <label class="form-check-label" for="show_overdue">แสดงเฉพาะที่เลยวันนัด</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">ผลการค้นหา</h5>
                        <div>
                            <span class="badge bg-primary">พบทั้งหมด <?php echo count($search_results); ?> รายการ</span>
                            <?php if (count($search_results) > 0): ?>
                                <button type="button" id="btnExport" class="btn btn-success btn-sm ms-2">
                                    <i class="fas fa-file-excel me-1"></i>ส่งออก
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (count($search_results) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="searchResultsTable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>เลขที่ใบรับซ่อม</th>
                                            <th>ชื่อลูกค้า</th>
                                            <th>โทรศัพท์</th>
                                            <th>วันที่รับ</th>
                                            <th>วันนัด</th>
                                            <th>รุ่น</th>
                                            <th>สถานะ</th>
                                            <th>ดำเนินการ</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($search_results as $row): 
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
                                        ?>
                                            <tr class="<?php echo $is_overdue ? 'table-warning' : ''; ?>">
                                                <td>
                                                    <strong><?php echo $row['order_number']; ?></strong>
                                                    <?php if ($is_overdue): ?>
                                                        <i class="fas fa-exclamation-triangle text-danger" title="เลยวันนัด"></i>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo $row['customer_name']; ?></td>
                                                <td><?php echo $row['customer_phone']; ?></td>
                                                <td><?php echo date('d/m/Y', strtotime($row['receive_date'])); ?></td>
                                                <td>
                                                    <?php 
                                                    if (!empty($row['appointment_date'])) {
                                                        echo date('d/m/Y', strtotime($row['appointment_date']));
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                                <td><?php echo $row['model'] ?: '-'; ?></td>
                                                <td><?php echo $status_badge; ?></td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href='view_repair.php?id=<?php echo $row['id']; ?>' class='btn btn-info' title="ดูรายละเอียด">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href='edit_repair.php?id=<?php echo $row['id']; ?>' class='btn btn-warning' title="แก้ไข">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href='generate_pdf.php?id=<?php echo $row['id']; ?>' class='btn btn-success' target='_blank' title="พิมพ์ PDF">
                                                            <i class="fas fa-file-pdf"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- สถิติการค้นหา -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6>สรุปผลการค้นหา:</h6>
                                            <div class="row">
                                                <?php
                                                $status_count = [
                                                    'received' => 0,
                                                    'in_progress' => 0,
                                                    'completed' => 0,
                                                    'delivered' => 0,
                                                    'overdue' => 0
                                                ];
                                                
                                                foreach ($search_results as $row) {
                                                    $status_count[$row['status']]++;
                                                    
                                                    // นับงานที่เลยวันนัด
                                                    if (!empty($row['appointment_date']) && $row['status'] != 'completed' && $row['status'] != 'delivered') {
                                                        $appointment_date = new DateTime($row['appointment_date']);
                                                        $today = new DateTime();
                                                        if ($appointment_date < $today) {
                                                            $status_count['overdue']++;
                                                        }
                                                    }
                                                }
                                                ?>
                                                <div class="col-md-2 text-center">
                                                    <div class="border rounded p-2">
                                                        <div class="h5 text-primary mb-0"><?php echo $status_count['received']; ?></div>
                                                        <small class="text-muted">รับเครื่องแล้ว</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 text-center">
                                                    <div class="border rounded p-2">
                                                        <div class="h5 text-warning mb-0"><?php echo $status_count['in_progress']; ?></div>
                                                        <small class="text-muted">กำลังซ่อม</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 text-center">
                                                    <div class="border rounded p-2">
                                                        <div class="h5 text-success mb-0"><?php echo $status_count['completed']; ?></div>
                                                        <small class="text-muted">ซ่อมเสร็จ</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 text-center">
                                                    <div class="border rounded p-2">
                                                        <div class="h5 text-secondary mb-0"><?php echo $status_count['delivered']; ?></div>
                                                        <small class="text-muted">ส่งคืนแล้ว</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 text-center">
                                                    <div class="border rounded p-2">
                                                        <div class="h5 text-danger mb-0"><?php echo $status_count['overdue']; ?></div>
                                                        <small class="text-muted">เลยวันนัด</small>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 text-center">
                                                    <div class="border rounded p-2 bg-light">
                                                        <div class="h5 text-dark mb-0"><?php echo count($search_results); ?></div>
                                                        <small class="text-muted">รวมทั้งหมด</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php else: ?>
                            <div class="alert alert-info text-center">
                                <i class="fas fa-search fa-2x mb-3"></i><br>
                                <h5>ไม่พบผลการค้นหา</h5>
                                <p class="mb-0">ไม่พบรายการที่ตรงกับคำค้นหา "<?php echo htmlspecialchars($search_term); ?>"</p>
                                <?php if (!empty($search_date_from) || !empty($search_date_to)): ?>
                                    <p class="mb-0">
                                        ระหว่างวันที่ 
                                        <?php echo $search_date_from ? date('d/m/Y', strtotime($search_date_from)) : 'ทั้งหมด'; ?> 
                                        ถึง 
                                        <?php echo $search_date_to ? date('d/m/Y', strtotime($search_date_to)) : 'ทั้งหมด'; ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchType = document.getElementById('search_type');
    const searchTermContainer = document.getElementById('search_term_container');
    const dateSearchContainer = document.getElementById('date_search_container');
    const searchTerm = document.getElementById('search_term');
    
    // ฟังก์ชันจัดการการแสดงผลของฟอร์มค้นหา
    function handleSearchTypeChange() {
        if (searchType.value === 'date') {
            searchTermContainer.style.display = 'none';
            dateSearchContainer.style.display = 'flex';
            searchTerm.removeAttribute('required');
        } else {
            searchTermContainer.style.display = 'block';
            dateSearchContainer.style.display = 'none';
            searchTerm.setAttribute('required', 'required');
            
            // ตั้งค่า placeholder ตามประเภทการค้นหา
            switch(searchType.value) {
                case 'order_number':
                    searchTerm.placeholder = 'ค้นหาด้วยเลขที่ใบรับซ่อม...';
                    break;
                case 'customer':
                    searchTerm.placeholder = 'ค้นหาด้วยชื่อลูกค้า...';
                    break;
                case 'phone':
                    searchTerm.placeholder = 'ค้นหาด้วยเบอร์โทรศัพท์...';
                    break;
                default:
                    searchTerm.placeholder = 'ค้นหาด้วยเลขที่ใบรับซ่อม, ชื่อลูกค้า, หรือเบอร์โทร...';
            }
        }
    }
    
    // เรียกใช้ครั้งแรกเมื่อโหลดหน้า
    handleSearchTypeChange();
    
    // ตั้งค่า event listener เมื่อเปลี่ยนประเภทการค้นหา
    searchType.addEventListener('change', handleSearchTypeChange);
    
    // ปุ่มเลือกวันที่อัตโนมัติ
    document.getElementById('btn_today').addEventListener('click', function() {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('search_date_from').value = today;
        document.getElementById('search_date_to').value = today;
    });
    
    document.getElementById('btn_week').addEventListener('click', function() {
        const today = new Date();
        const weekAgo = new Date(today);
        weekAgo.setDate(today.getDate() - 7);
        
        document.getElementById('search_date_from').value = weekAgo.toISOString().split('T')[0];
        document.getElementById('search_date_to').value = today.toISOString().split('T')[0];
    });
    
    document.getElementById('btn_month').addEventListener('click', function() {
        const today = new Date();
        const monthAgo = new Date(today);
        monthAgo.setDate(today.getDate() - 30);
        
        document.getElementById('search_date_from').value = monthAgo.toISOString().split('T')[0];
        document.getElementById('search_date_to').value = today.toISOString().split('T')[0];
    });
    
    // ปุ่มส่งออกข้อมูล
    document.getElementById('btnExport').addEventListener('click', function() {
        // สร้าง CSV จากตาราง
        const table = document.getElementById('searchResultsTable');
        let csv = [];
        
        // หัวตาราง
        const headers = [];
        for (let i = 0; i < table.rows[0].cells.length - 1; i++) { // ไม่รวมคอลัมน์ดำเนินการ
            headers.push(table.rows[0].cells[i].textContent.trim());
        }
        csv.push(headers.join(','));
        
        // ข้อมูล
        for (let i = 1; i < table.rows.length; i++) {
            const row = [];
            const cells = table.rows[i].cells;
            
            for (let j = 0; j < cells.length - 1; j++) { // ไม่รวมคอลัมน์ดำเนินการ
                let cellText = cells[j].textContent.trim();
                // ลาย HTML tags
                cellText = cellText.replace(/<[^>]*>/g, '');
                row.push('"' + cellText + '"');
            }
            
            csv.push(row.join(','));
        }
        
        // ดาวน์โหลดไฟล์
        const csvContent = "data:text/csv;charset=utf-8," + csv.join('\n');
        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "ผลการค้นหาใบรับซ่อม_" + new Date().toISOString().split('T')[0] + ".csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });
    
    // ตรวจสอบความถูกต้องของฟอร์ม
    document.getElementById('searchForm').addEventListener('submit', function(e) {
        if (searchType.value === 'date') {
            const dateFrom = document.getElementById('search_date_from').value;
            const dateTo = document.getElementById('search_date_to').value;
            
            if (!dateFrom && !dateTo) {
                e.preventDefault();
                alert('กรุณาเลือกวันที่อย่างน้อยหนึ่งวันที่สำหรับการค้นหาด้วยวันที่');
                return false;
            }
            
            if (dateFrom && dateTo && dateFrom > dateTo) {
                e.preventDefault();
                alert('วันที่เริ่มต้นต้องไม่มากกว่าวันที่สิ้นสุด');
                return false;
            }
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>