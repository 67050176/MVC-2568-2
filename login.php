<?php 
include 'db.php';

// เช็คว่าถ้า Login แล้วให้กระโดดไปหน้า Index
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_query = mysqli_query($conn, "SELECT * FROM Users");

if(isset($_POST['login'])){
    $id = $_POST['user_id'];
    $user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM Users WHERE user_id=$id"));
    
    if($user) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Login - Rumor Tracking System</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        body { 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); 
            display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0;
        }
        .login-container { 
            background: white; padding: 50px; border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; 
        }
        .logo { font-size: 3.5rem; margin-bottom: 15px; }
        select { width: 100%; padding: 14px; border-radius: 10px; border: 2px solid #eee; margin-bottom: 25px; cursor: pointer; }
    </style>
</head>
<body>

<div class="login-container">
    <div class="logo">🚨</div>
    <h2>เข้าสู่ระบบ</h2>
    <p>ระบบติดตามและตรวจสอบข่าวลือ</p>
    
    <form method="POST">
        <select name="user_id" required>
            <option value="" disabled selected>-- เลือกผู้ใช้งานเพื่อทดสอบ --</option>
            <?php while($user_row = mysqli_fetch_assoc($user_query)): ?>
                <option value="<?php echo $user_row['user_id']; ?>">
                    <?php echo $user_row['name']; ?> (<?php echo $user_row['role']; ?>)
                </option>
            <?php endwhile; ?>
        </select>
        
        <button type="submit" name="login" class="btn-submit" style="box-shadow: 0 4px 10px rgba(0,123,255,0.2);">ยืนยันตัวตน</button>
    </form>
</div>

</body>
</html>