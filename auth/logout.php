<?php
include("../config/dbcon.php");
header('Content-Type: application/json');
if (!isset($_POST["token"])) {
    echo json_encode(["status"=>"error","message"=>"No token"]);
    exit;
}
$token = $_POST["token"];
mysqli_query($con, "UPDATE users SET token=NULL WHERE token='$token'");
echo json_encode(["status"=>"success"]);
?>