<?php
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$u_id = $_SESSION['user_id'];
$r_id = $_POST['rumour_id'];
$type = $_POST['type'];

$check = mysqli_query($conn, "SELECT id FROM Reports WHERE user_id=$u_id AND rumour_id='$r_id'");

if(mysqli_num_rows($check) == 0) {
    mysqli_query($conn, "INSERT INTO Reports (user_id, rumour_id, report_type) VALUES ($u_id, '$r_id', '$type')");
    mysqli_query($conn, "UPDATE Rumours SET credibility_score = GREATEST(0, credibility_score - 5) WHERE id = '$r_id'");

    $res = mysqli_query($conn, "SELECT credibility_score, (SELECT COUNT(*) FROM Reports WHERE rumour_id = '$r_id') as total FROM Rumours WHERE id = '$r_id'");
    $data = mysqli_fetch_assoc($res);

    if($data['total'] >= 5 || $data['credibility_score'] <= 20) {
        mysqli_query($conn, "UPDATE Rumours SET status = 'panic' WHERE id = '$r_id' AND status = 'normal'");
    }
}

header("Location: index.php");
exit();
?>