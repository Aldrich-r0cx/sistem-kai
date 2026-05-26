<?php
include("../config/auth.php");
include("../config/database.php");
checkUser();

$id = $_GET['id'];
$user = $_SESSION['user'];

$conn->query("
    UPDATE bookings
    SET status='Cancelled'
    WHERE id=$id AND user_id={$user['id']}
");

header("Location: history.php");
exit;