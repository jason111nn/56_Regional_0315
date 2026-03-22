<?php
session_start();
header("Content-Type: image/png");

$img = imagecreatetruecolor(100, 40);
$white = imagecolorallocate($img, 255, 255, 255);
$black = imagecolorallocate($img, 0, 0, 0);
$gray  = imagecolorallocate($img, 200, 200, 200);

imagefill($img, 0, 0, $white);

$code = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyz"), 0, 4);
$_SESSION['ans'] = $code;

for($i=0; $i<5; $i++) {
    imageline($img, rand(0,100), rand(0,40), rand(0,100), rand(0,40), $gray);
}

for($i=0; $i<4; $i++) {
    imagestring($img, 5, 15 + ($i * 20), 12, $code[$i], $black);
}

imagepng($img);