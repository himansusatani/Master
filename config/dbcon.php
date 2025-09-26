<?php

$server="localhost";
$username_db="root";
$password_db= "";
$db="chat_app";

$con = mysqli_connect($server,$username_db,$password_db,$db);

if(!$con)
{
    echo "Connection Failed".mysqli_connect_error();
    die();
}


?>