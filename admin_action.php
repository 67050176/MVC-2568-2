<?php
include 'db.php';

$r_id = $_POST['rumour_id'];
$new_status = $_POST['new_status'];

$score = 50;
if ($new_status == 'verified - true') $score = 100; 
else if ($new_status == 'verified - fake') $score = 0;
else if ($new_status == 'panic') $score = 10;

$sql = "UPDATE Rumours SET status = '$new_status', credibility_score = $score WHERE id = '$r_id'";
mysqli_query($conn, $sql);

header("Location: detail.php?id=$r_id");
exit();
?>