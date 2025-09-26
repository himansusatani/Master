<?php
include("../config/dbcon.php");
header('Content-Type: application/json');
if (!isset($_POST["token"]) || !isset($_POST["msg_id"])) {
    echo json_encode(["status"=>"error","message"=>"Invalid request"]);
    exit;
}
$token = $_POST["token"];
$userQ = mysqli_query($con, "SELECT * FROM users WHERE token='$token'");
if (mysqli_num_rows($userQ) == 0) {
    echo json_encode(["status"=>"error","message"=>"Invalid token"]);
    exit;
}
$user = mysqli_fetch_assoc($userQ);
$user_id = $user['id'];
$msg_id = intval($_POST["msg_id"]);

mysqli_query($con, "DELETE FROM messages WHERE id=$msg_id AND sender_id=$user_id");
echo json_encode(["status"=>"success"]);
?>