<?php
include("../config/dbcon.php");
header('Content-Type: application/json');

if (!isset($_POST["token"]) || !isset($_POST["receiver_id"]) || !isset($_POST["message"])) {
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
mysqli_query($con, "UPDATE users SET last_active=NOW() WHERE id=" . $user['id']);
$sender_id = $user['id'];
$receiver_id = intval($_POST["receiver_id"]);

$message = trim($_POST["message"]);

$encryption_key = 'my_secret_key_1234';
$iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('AES-128-CBC'));
$encrypted = openssl_encrypt($message, 'AES-128-CBC', $encryption_key, 0, $iv);
$encrypted_message = base64_encode($iv . '::' . $encrypted);

if ($message === "") {
    echo json_encode(["status"=>"error","message"=>"Message cannot be empty"]);
    exit;
}


$stmt = $con->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $sender_id, $receiver_id, $encrypted_message);

if ($stmt->execute()) {
    echo json_encode(["status"=>"success"]);
} else {
    echo json_encode(["status"=>"error","message"=>$stmt->error]);
}
?>