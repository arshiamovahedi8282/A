<?php require __DIR__.'/includes/bootstrap.php';
// Run once, then DELETE this file. Change these credentials before running.
$username='admin';$password='ChangeThisPassword123!';
$count=(int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn();
if($count){exit('مدیر از قبل ساخته شده است. این فایل را حذف کنید.');}
$s=$pdo->prepare('INSERT INTO admins(username,password_hash) VALUES(?,?)');$s->execute([$username,password_hash($password,PASSWORD_DEFAULT)]);
echo 'مدیر ساخته شد. نام کاربری: '.e($username).' | رمز عبور: '.e($password).'<br>اکنون فوراً این فایل را حذف کنید و رمز را از طریق دیتابیس تغییر دهید.';
