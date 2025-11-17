<?php
// ตั้งค่าส่วนหัวเพื่อให้แน่ใจว่าทำงานได้ถูกต้อง
header('Content-Type: text/html; charset=utf-8');

// ตรวจสอบว่ามีการส่งข้อมูลมาแบบ POST หรือไม่
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); // ถ้าไม่มีข้อมูล ให้กลับไปหน้าแรก
    exit;
}

// 1. รับข้อมูลจากฟอร์ม
$user_id = htmlspecialchars($_POST['user_id'] ?? '');
$amount = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_INT);
$ref_no = htmlspecialchars($_POST['ref_no'] ?? '');

// 2. ตรวจสอบความถูกต้องของข้อมูล (Validation)
if (!$user_id || !$amount || !$ref_no) {
    $status_message = "เกิดข้อผิดพลาดในการส่งข้อมูล. กรุณาลองใหม่.";
    $status_type = "error";
} else {
    // 3. ตรรกะสำคัญ: การเชื่อมต่อ Payment Gateway / Database
    
    // **A. การจำลอง (Mock Logic)**
    // ในสถานการณ์จริง PHP จะต้อง:
    // 1. เชื่อมต่อฐานข้อมูล (Database)
    // 2. เรียก API ของ Payment Gateway (เช่น KBank API, TrueMoney API) เพื่อตรวจสอบว่ามีรายการโอนเงินตรงกับ $ref_no และ $amount เข้าบัญชีหรือไม่
    // 3. ถ้าพบรายการโอน: บันทึกรายการลงฐานข้อมูล, อัปเดตยอดเงินในบัญชีของ $user_id
    
    $success_rate = 0.7; // 70% โอกาสที่จะสำเร็จ (สำหรับการจำลอง)
    
    if (rand(1, 100) / 100 < $success_rate) {
        // การจำลอง: สำเร็จ
        // **โค้ดจริงต้องเพิ่มยอดเงินให้ผู้ใช้ที่นี่**
        $status_message = "✅ การเติมเงินจำนวน {$amount} บาท สำเร็จแล้ว! ยอดเงินเข้าสู่ ID {$user_id} เรียบร้อย.";
        $status_type = "success";
    } else {
        // การจำลอง: ไม่สำเร็จ (อาจจะรอการตรวจสอบ, โอนไม่สำเร็จ, หรือยอดเงินไม่ตรง)
        $status_message = "❌ ไม่พบรายการโอนเงิน หรือรายการยังรอการตรวจสอบ. กรุณารอ 5 นาทีแล้วลองใหม่อีกครั้ง.";
        $status_type = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลลัพธ์การเติมเงิน</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <main class="main-container">
        <div class="content-wrapper">
            <section class="card result-section active">
                <h2 class="card-title">ผลลัพธ์การทำรายการ</h2>
                
                <div class="result-box <?php echo $status_type; ?>">
                    <p class="result-icon"><?php echo ($status_type === 'success') ? '🎉' : '⚠️'; ?></p>
                    <p class="result-text"><?php echo $status_message; ?></p>
                </div>
                
                <div class="payment-details">
                    <p>ID ผู้ใช้งาน: <strong><?php echo $user_id; ?></strong></p>
                    <p>จำนวนเงิน: <strong><?php echo $amount; ?> บาท</strong></p>
                </div>
                
                <a href="index.php" class="action-button primary">กลับสู่หน้าเติมเงิน</a>
            </section>
        </div>
    </main>
</body>
</html>
