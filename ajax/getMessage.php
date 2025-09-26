<?php
include("../config/dbcon.php");
header('Content-Type: application/json');

if (!isset($_GET["token"]) || !isset($_GET["receiver_id"])) {
    echo json_encode(["status"=>"error","message"=>"Invalid request"]);
    exit;
}

$token = $_GET["token"];
$userQ = mysqli_query($con, "SELECT * FROM users WHERE token='$token'");
if (mysqli_num_rows($userQ) == 0) {
    echo json_encode(["status"=>"error","message"=>"Invalid token"]);
    exit;
}
$user = mysqli_fetch_assoc($userQ);
mysqli_query($con, "UPDATE users SET last_active=NOW() WHERE id=" . $user['id']);
$sender_id = $user['id'];
$receiver_id = intval($_GET["receiver_id"]);


$stmt = $con->prepare("
    SELECT m.*, u.username, u.profile_pic
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE (m.sender_id=? AND m.receiver_id=?) 
       OR (m.sender_id=? AND m.receiver_id=?)
    ORDER BY m.created_at ASC
");
$stmt->bind_param("iiii", $sender_id, $receiver_id, $receiver_id, $sender_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];

$encryption_key = 'my_secret_key_1234';
foreach ($result as $row) {
    // Decrypt message
    $enc = base64_decode($row['message']);
    if ($enc !== false && strpos($enc, '::') !== false) {
        list($iv, $encrypted_data) = explode('::', $enc, 2);
        $decrypted = openssl_decrypt($encrypted_data, 'AES-128-CBC', $encryption_key, 0, $iv);
        $row['message'] = $decrypted !== false ? $decrypted : '[decryption error]';
    }
    $messages[] = $row;
}

$update = $con->prepare("UPDATE messages SET is_read=1 WHERE sender_id=? AND receiver_id=? AND is_read=0");
$update->bind_param("ii", $receiver_id, $sender_id);
$update->execute();

echo json_encode($messages);
?>