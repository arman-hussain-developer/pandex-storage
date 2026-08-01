<?php
//error_reporting(0);
@ob_start();
session_start();
date_default_timezone_set("Asia/Calcutta");
$host = getenv("DB_HOST") ?: "127.0.0.1";
$user = getenv("DB_USERNAME") ?: "root";
$password = getenv("DB_PASSWORD") ?: "";
$database_name = getenv("DB_DATABASE") ?: "pandex_admin";

$pdo = new PDO("mysql:host=$host;dbname=$database_name;charset=utf8", $user, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
$date=date('d-m-Y h:i:s A');
//mysqli_set_charset( $db, 'utf8');
?>


