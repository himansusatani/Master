<?php
include("../config/dbcon.php");
header('Content-Type: application/json');

if (!isset($_GET["token"])) {
    echo json_encode(["status" => "error", "message" => "No token"]);
    exit;
}
$token = $_GET["token"];
$userQ = mysqli_query($con, "SELECT * FROM users WHERE token='$token'");
if (mysqli_num_rows($userQ) == 0) {
    echo json_encode(["status" => "error", "message" => "Invalid token"]);
    exit;
}

$user = mysqli_fetch_assoc($userQ);
$current_id = $user['id'];
$result = mysqli_query($con, "
    SELECT 
        id, username, last_active, profile_pic,
        (SELECT COUNT(*) FROM messages WHERE sender_id = users.id AND receiver_id = $current_id AND is_read = 0) AS unread_count
    FROM users
    WHERE id != $current_id
");
$users = [];
$now = time();
while ($row = mysqli_fetch_assoc($result)) {
    $lastActive = strtotime($row['last_active']);

    $row['online'] = ($lastActive && ($now - $lastActive) < 60) ? 1 : 0;
    $users[] = $row;
}
echo json_encode($users);
?>