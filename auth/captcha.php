<?php 

session_start();

$code = bin2hex(random_bytes(3));
$_SESSION["captchacode"] = $code;

$width = 60;
$height = 20;
$image = imagecreate($width, $height);

$black_bg = imagecolorallocate($image, 240, 240, 240);
$white_text = imagecolorallocate($image, rand(0,100), rand(0,100), rand(0,100));

$font_size = 5; //max 5
$x = 4;
$y= 2;
imagestring($image, $font_size, $x, $y, $code, $white_text);
imagejpeg($image);

?>