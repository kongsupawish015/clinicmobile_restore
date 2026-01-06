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

// ใช้ TCPDF แทน Dompdf
require_once('vendor/autoload.php');

// สร้าง PDF
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// ตั้งค่า document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('ระบบใบรับซ่อม');
$pdf->SetTitle('ใบรับเครื่องซ่อม - ' . $repair['order_number']);
$pdf->SetSubject('ใบรับเครื่องซ่อม');

// ตั้งค่าฟอนต์ไทย
$pdf->SetFont('freeserif', '', 14);

// เพิ่มหน้า
$pdf->AddPage();

// HTML content
$html = '
<style>
    .header { text-align: center; margin-bottom: 20px; }
    .receipt-title { font-size: 20px; font-weight: bold; margin-bottom: 10px; }
    .contact-info { font-size: 14px; margin-bottom: 5px; }
    .receipt-number { font-size: 14px; margin-bottom: 15px; }
    .section { margin-bottom: 15px; }
    .section-title { font-weight: bold; font-size: 16px; margin-bottom: 8px; background-color: #f0f0f0; padding: 5px; }
    table { width: 100%; border-collapse: collapse; margin: 10px 0; }
    table td { padding: 8px; border: 1px solid #ddd; vertical-align: top; }
    .signature-section { margin-top: 30px; padding-top: 20px; border-top: 1px solid #000; }
    .signature-line { border-top: 1px solid #000; width: 200px; margin-top: 40px; }
    .note { font-size: 12px; margin-top: 30px; padding: 10px; background-color: #f8f9fa; border: 1px solid #dee2e6; }
    .text-center { text-align: center; }
</style>

<div class="header">
    <div class="receipt-title">ใบรับเครื่องซ่อม</div>
    <div class="contact-info">📞 089-6522694</div>
    <div class="receipt-number">เล่มที่ 01 No. ' . $repair['order_number'] . '</div>
</div>

<div class="section">
    <div class="section-title">ข้อมูลลูกค้า</div>
    <table>
        <tr>
            <td width="30%"><strong>ชื่อลูกค้า:</strong></td>
            <td>' . ($repair['customer_name'] ?: '-') . '</td>
        </tr>
        <tr>
            <td><strong>ที่อยู่:</strong></td>
            <td>' . ($repair['customer_address'] ?: '-') . '</td>
        </tr>
        <tr>
            <td><strong>โทรศัพท์:</strong></td>
            <td>' . ($repair['customer_phone'] ?: '-') . '</td>
        </tr>
    </table>
</div>

<div class="section">
    <div class="section-title">ข้อมูลการรับซ่อม</div>
    <table>
        <tr>
            <td width="30%"><strong>วันที่รับ:</strong></td>
            <td>' . ($repair['receive_date'] ?: '-') . '</td>
            <td width="30%"><strong>วันนัด:</strong></td>
            <td>' . ($repair['appointment_date'] ?: '-') . '</td>
        </tr>
        <tr>
            <td><strong>รุ่น:</strong></td>
            <td>' . ($repair['model'] ?: '-') . '</td>
            <td><strong>เบอร์เครื่อง:</strong></td>
            <td>' . ($repair['device_number'] ?: '-') . '</td>
        </tr>
    </table>
</div>

<div class="section">
    <div class="section-title">อาการเสียและอุปกรณ์</div>
    <table>
        <tr>
            <td width="30%"><strong>อาการเสีย 1:</strong></td>
            <td>' . ($repair['issue1'] ?: '-') . '</td>
        </tr>
        <tr>
            <td><strong>อาการเสีย 2:</strong></td>
            <td>' . ($repair['issue2'] ?: '-') . '</td>
        </tr>
        <tr>
            <td><strong>อุปกรณ์ที่มา:</strong></td>
            <td>' . ($repair['accessories'] ?: '-') . '</td>
        </tr>
    </table>
</div>

<div class="signature-section">
    <table>
        <tr>
            <td width="50%" class="text-center">
                <div>ลงชื่อผู้รับ</div>
                <div class="signature-line"></div>
                <div style="margin-top: 5px;">' . ($repair['receiver_signature'] ?: '') . '</div>
            </td>
            <td width="50%" class="text-center">
                <div>ลงชื่อผู้ซ่อม</div>
                <div class="signature-line"></div>
                <div style="margin-top: 5px;">' . ($repair['technician_signature'] ?: '') . '</div>
            </td>
        </tr>
    </table>
</div>

<div class="note">
    <strong>หมายเหตุ:</strong> ทุกครั้งที่มารับเครื่องกรุณานำใบรับนี้มาแสดงด้วย และกรณีที่เครื่องซ่อมแล้ว หากท่านยังไม่มารับเครื่องภายใน 30 วัน ทางร้านจะถือว่าท่านสละสิทธิ์
</div>

<div style="margin-top: 20px; font-size: 12px; color: #666; text-align: center;">
    พิมพ์เมื่อ: ' . date('d/m/Y H:i') . '
</div>';

// สร้าง PDF
$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('ใบรับซ่อม_' . $repair['order_number'] . '.pdf', 'I');
?>