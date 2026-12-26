<?php
session_start();
define('DB_HOST','localhost'); define('DB_NAME','eventflow'); define('DB_USER','root'); define('DB_PASS','');
function db(){static $p=null;if(!$p)$p=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);return $p;}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');} function logged_in(){return isset($_SESSION['user']);} function require_login(){if(!logged_in()){header('Location: login.php');exit;}} function user(){return $_SESSION['user']??[];} function money($v){return '₦'.number_format((float)$v,2);} function flash($m,$t='success'){$_SESSION['flash']=[$m,$t];} function show_flash(){if(isset($_SESSION['flash'])){[$m,$t]=$_SESSION['flash'];unset($_SESSION['flash']);echo '<div class="alert '.e($t).'">'.e($m).'</div>';}}
