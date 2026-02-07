<?php 
    include 'db.php'; 
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $id = mysqli_real_escape_string($conn, $_GET['id']); 
    $res = mysqli_query($conn, "SELECT * FROM Rumours WHERE id='$id'");
    $news = mysqli_fetch_assoc($res);

    if (!$news) {
        header("Location: index.php");
        exit();
    }

    $res_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM Reports WHERE rumour_id='$id'");
    $count_data = mysqli_fetch_assoc($res_count);
    $u_id = $_SESSION['user_id'];
    $check_report = mysqli_query($conn, "SELECT * FROM Reports WHERE user_id=$u_id AND rumour_id='$id'");
    $has_reported = mysqli_num_rows($check_report) > 0;
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Details - <?php echo $news['topic']; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div style="margin-bottom: 20px;">
        <a href="index.php" class="btn-back">กลับหน้าหลัก</a>
    </div>
    
    <div class="header">
        <h2><?php echo $news['topic']; ?></h2>
    </div>
    
    <div class="info-section">
        <p><strong>รายละเอียดข่าว:</strong></p>
        <div class="content-box">
            <?php echo nl2br($news['content']); ?> 
        </div>
        
        <div class="meta-info">
            <div>
                <strong>รหัสข่าว:</strong> <code>#<?php echo $news['id']; ?></code><br>
                <strong>แหล่งที่มา:</strong> <?php echo $news['source']; ?>
            </div>
            <div>
                <strong>ความน่าเชื่อถือ:</strong> <b><?php echo $news['credibility_score']; ?></b> / 100<br>
                <strong>สถานะ:</strong> 
                <?php 
                    // กำหนด Class ให้ Badge เหมือนหน้า Index
                    $status_class = 'status-normal';
                    if($news['status'] == 'verified - true') $status_class = 'status-true';
                    else if($news['status'] == 'verified - fake') $status_class = 'status-fake';
                    else if($news['status'] == 'panic') $status_class = 'status-fake';
                ?>
                <span class="badge <?php echo $status_class; ?>">
                    <?php echo $news['status']; ?>
                </span>
            </div>
        </div>
        <p style="text-align: right; margin-top: 15px; color: #666; font-size: 0.9rem;">
            📢 จำนวนรายงานขณะนี้: <b><?php echo $count_data['total']; ?></b> ครั้ง
        </p>
    </div>

    <div class="report-form">
        <?php if ($_SESSION['role'] == 'admin'): ?>
            <p style="color: #666; text-align: center; margin: 0;">⚙️ คุณอยู่ในโหมดผู้ตรวจสอบ ไม่สามารถส่งรายงานในฐานะผู้ใช้ทั่วไปได้</p>

        <?php elseif (strpos($news['status'], 'verified') !== false): ?>
            <div class="alert" style="background-color: #f8f9fa; color: #6c757d; border-color: #ddd;">
                📢 ข่าวนี้ได้รับการตรวจสอบโดยเจ้าหน้าที่เรียบร้อยแล้ว ระบบจึงปิดรับการรายงานเพิ่มเติม
            </div>
            
        <?php elseif ($has_reported): ?>
            <div class="alert">คุณได้รายงานข่าวลือนี้ไปแล้ว ขอบคุณสำหรับการแจ้งเบาะแส</div>
            
        <?php else: ?>
            <h3>🚨 ส่งรายงานเพื่อตรวจสอบ</h3>
            <form action="report.php" method="POST">
                <input type="hidden" name="rumour_id" value="<?php echo $news['id']; ?>">
                <label>ระบุประเภทข้อมูลที่พบ:</label>
                <select name="type" style="width: 100%; padding: 10px; margin: 10px 0 20px; border-radius: 6px; border: 1px solid #ddd;">
                    <option value="distort">ข้อมูลบิดเบือน (Distort)</option>
                    <option value="provoking">ปลุกปั่นให้เกิดความแตกแยก (Provoking)</option>
                    <option value="hoax">ข้อมูลเท็จ/ข่าวปลอม (Hoax)</option>
                </select>
                <button type="submit" class="btn-submit">ยืนยันการส่งรายงาน</button>
            </form>
        <?php endif; ?>
    </div>

    <?php if ($_SESSION['role'] == 'admin'): ?>
    <div class="admin-panel">
        <h3 style="color: #007bff; margin-top: 0;">🛠️ ส่วนของผู้ตรวจสอบ: เปลี่ยนประเภทการตรวจสอบ</h3>
        <form action="admin_action.php" method="POST">
            <input type="hidden" name="rumour_id" value="<?php echo $news['id']; ?>">
            <label>เลือกสถานะการตรวจสอบใหม่:</label>
            <select name="new_status" style="padding: 10px; width: 100%; margin: 10px 0 20px; border-radius: 6px; border: 1px solid #ddd;">
                <option value="verified - true">✅ ยืนยันเป็นข่าวจริง (Verified - True)</option>
                <option value="verified - fake">❌ ยืนยันเป็นข่าวเท็จ (Verified - Fake)</option>
                <option value="panic">🚨 ข่าวอันตราย/ปลุกปั่น (Panic)</option>
                <option value="normal">⏳ รอการตรวจสอบ (Normal)</option>
            </select>
            <button type="submit" class="btn-submit" style="background-color: #007bff;">บันทึกผลการตรวจสอบ</button>
        </form>
    </div>
    <?php endif; ?>

</div> </body>
</html>