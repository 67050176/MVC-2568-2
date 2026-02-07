<?php 
include 'db.php'; 
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ดึงข้อมูลข่าวและนับจำนวนรายงาน โดยเรียงจากจำนวนรายงานมากไปน้อย
$sql = "SELECT r.*, (SELECT COUNT(*) FROM Reports WHERE rumour_id = r.id) as report_count 
        FROM Rumours r ORDER BY report_count DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Rumor Tracking System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="header">
        <h1>🚨 ระบบติดตามข่าวลือ</h1>
        <div class="user-meta">
            สวัสดี: <b><?php echo $_SESSION['user_name']; ?></b> 
            <small>(<?php echo $_SESSION['role']; ?>)</small>
            <div class="nav-buttons">
                <a href="summary.php" class="btn-summary">หน้าสรุปผล</a>
                <a href="logout.php" class="btn-logout">ออกจากระบบ</a>
            </div>
        </div>
    </div>

    <div class="criteria-card">
        <div class="criteria-title">เกณฑ์คะแนนและสถานะการตรวจสอบ</div>
        <div class="criteria-flex">
            <div class="criteria-item">
                <span class="badge status-normal">Normal</span>
                <p>คะแนน > 20 และ<br>รายงาน < 5 ครั้ง</p>
            </div>
            <div class="criteria-item">
                <span class="badge status-panic">Panic</span>
                <p>คะแนน ≤ 20 หรือ<br>รายงาน ≥ 5 ครั้ง</p>
            </div>
            <div class="divider"></div>
            <div class="criteria-item">
                <span class="badge status-true">Verified - True</span>
                <p>แอดมินยืนยัน<br>ว่าเป็นข่าวจริง</p>
            </div>
            <div class="criteria-item">
                <span class="badge status-fake">Verified - Fake</span>
                <p>แอดมินยืนยัน<br>ว่าเป็นข่าวเท็จ</p>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>รหัสข่าว</th>
                <th style="text-align: left;">หัวข้อ</th>
                <th>สถานะ</th>
                <th>ความเชื่อถือ</th>
                <th>การรายงาน</th>
                <th>จัดการ</th>
            </tr>
        </thead>
        <tbody>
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
                <td><b><?php echo $row['report_count']; ?></b> ครั้ง</td>
                <td><a href="detail.php?id=<?php echo $row['id']; ?>" class="btn-view">ดูรายละเอียด</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>