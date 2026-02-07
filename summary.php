<?php 
include 'db.php'; 
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT r.*, (SELECT COUNT(*) FROM Reports WHERE rumour_id = r.id) as total_reports
        FROM Rumours r 
        WHERE r.status LIKE 'verified%' 
        OR r.status = 'panic'
        ORDER BY total_reports DESC, r.credibility_score ASC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Summary - Rumor Tracking System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h2>สรุปผลการติดตามข่าวลือ</h2>
            <p style="color: #666; margin: 5px 0 0; font-size: 0.9rem;">แสดงเฉพาะข่าวที่ตรวจสอบแล้วหรือน่าจับตามอง</p>
        </div>
        <div style="margin-bottom: 20px;">
            <a href="index.php" class="btn-back">กลับหน้าหลัก</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>รหัสข่าว</th>
                <th style="text-align: left;">หัวข้อข่าว</th>
                <th>สถานะการตรวจสอบ</th>
                <th>ความน่าเชื่อถือ</th>
                <th>จำนวนการรายงาน</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): 
                    $status_class = 'status-normal';
                    if($row['status'] == 'verified - true') $status_class = 'status-true';
                    else if($row['status'] == 'verified - fake') $status_class = 'status-fake';
                    else if($row['status'] == 'panic') $status_class = 'status-panic';
                ?>
                <tr>
                    <td><code>#<?php echo $row['id']; ?></code></td>
                    <td style="text-align: left; font-weight: 500;"><?php echo $row['topic']; ?></td>
                    <td>
                        <span class="badge <?php echo $status_class; ?>">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                    <td><b><?php echo $row['credibility_score']; ?></b></td>
                    <td><b><?php echo $row['total_reports']; ?></b> ครั้ง</td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="padding: 60px; color: #aaa;">
                        <div style="font-size: 3rem; margin-bottom: 10px;">🍃</div>
                        ยังไม่มีข้อมูลข่าวลือที่เข้าเงื่อนไขสรุปผลในขณะนี้
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>