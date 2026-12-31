<?php
$configFile = __DIR__ . '/../config.php';
if (!file_exists($configFile)) { http_response_code(500); exit('ابتدا config.example.php را به config.php تغییر نام دهید و اطلاعات دیتابیس را وارد کنید.'); }
$config = require $configFile;
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
try {
    $pdo = new PDO('mysql:host='.$config['db_host'].';dbname='.$config['db_name'].';charset=utf8mb4', $config['db_user'], $config['db_pass'], [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
} catch (PDOException $e) { http_response_code(500); exit('اتصال به دیتابیس برقرار نشد. تنظیمات config.php را بررسی کنید.'); }
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($v){ return number_format((int)$v).' تومان'; }
function csrf(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf(){ if(!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(403); exit('درخواست نامعتبر است.'); } }
function admin_required(){ if(empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; } }
function setting($key,$fallback=''){ global $config; return $config[$key] ?? $fallback; }
