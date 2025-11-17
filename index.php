<?php
// กำหนดตัวแปรสำหรับสถานะการทำงาน (เช่น 'form', 'qr', 'success', 'error')
$step = 'form';
$user_id = '';
$amount = '';

// ตรวจสอบว่ามีการส่งข้อมูลจากฟอร์มมาก่อนหรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'generate_qr') {
    // กรองและรับข้อมูลจากฟอร์ม
    $user_id = htmlspecialchars($_POST['user_id']);
    $amount = filter_input(INPUT_POST, 'amount', FILTER_VALIDATE_INT);

    if ($user_id && $amount) {
        $step = 'qr'; // เปลี่ยนสถานะไปที่หน้าแสดง QR Code
        // **ในระบบจริง: ณ จุดนี้จะต้องเรียก API เพื่อสร้าง Dynamic QR Code ที่ฝังยอดเงิน**
        
    } else {
        $step = 'form';
        $error_message = "กรุณากรอกข้อมูลให้ครบถ้วนและเลือกจำนวนเงินที่ถูกต้อง.";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบเติมเงิน PHP & QR</title>
    <link rel="stylesheet" href="style.css"> 
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <main class="main-container">
        <div class="content-wrapper">

            <?php if (isset($error_message)): ?>
                <div class="alert error-alert"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <?php if ($step === 'form'): ?>
            <section id="topup" class="card topup-section active">
                <h2 class="card-title">1. กรอกข้อมูลเพื่อดำเนินการ</h2>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="generate_qr">
                    <div class="input-group">
                        <label for="user_id">รหัสผู้ใช้งาน (ID):</label>
                        <input type="text" id="user_id" name="user_id" placeholder="กรุณากรอก ID ของคุณ" value="<?php echo htmlspecialchars($user_id); ?>" required>
                    </div>

                    <div class="input-group">
                        <label for="amount">เลือกจำนวนเงิน:</label>
                        <select id="amount" name="amount" required>
                            <option value="">เลือกจำนวนเงิน</option>
                            <option value="100" <?php echo ($amount == 100) ? 'selected' : ''; ?>>100 บาท</option>
                            <option value="300" <?php echo ($amount == 300) ? 'selected' : ''; ?>>300 บาท</option>
                            <option value="500" <?php echo ($amount == 500) ? 'selected' : ''; ?>>500 บาท</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="action-button primary">สร้าง QR Code &gt;</button>
                </form>
            </section>
            <?php endif; ?>

            <?php if ($step === 'qr'): ?>
            <section id="qr-display" class="card qr-section active">
                <h2 class="card-title">2. สแกนเพื่อชำระเงิน</h2>
                <p class="instruction">ยอดชำระ: <span class="amount-highlight"><?php echo $amount; ?></span> บาท</p>
                
                <div class="qr-image-box">
                    <img src="1000000739.jpg" alt="Thai QR Payment PromptPay" class="qr-code-image">
                </div>
                
                <div class="payment-details">
                    <p><strong>รหัสผู้ใช้งาน:</strong> <?php echo $user_id; ?></p>
                    <p><strong>ผู้รับ:</strong> นาย วุฒิชัย ชูบัณฑิตย์</p>
                    <p><strong>Ref (สำคัญ):</strong> 004999227407904</p>
                    <p class="note">กรุณาโอนให้ตรงตามยอดเงินที่ระบุไว้เท่านั้น</p>
                </div>

                <form method="POST" action="process_payment.php">
                    <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_id); ?>">
                    <input type="hidden" name="amount" value="<?php echo $amount; ?>">
                    <input type="hidden" name="ref_no" value="004999227407904"> <button type="submit" class="action-button secondary">ตรวจสอบการชำระเงิน</button>
                </form>
                
                <a href="index.php" class="action-button tertiary">ย้อนกลับ</a>
            </section>
            <?php endif; ?>

        </div>
    </main>
</body>
</html>
