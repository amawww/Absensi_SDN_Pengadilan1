<?php
require_once __DIR__.'/includes/helpers.php';
$done=false; $error='';
try {
    $count=(int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $done=$count>0;
} catch(Throwable $e) { $error='Database belum tersedia. Buat database dan import database.sql terlebih dahulu.'; }
if($_SERVER['REQUEST_METHOD']==='POST' && !$done && !$error) {
    verify_csrf();
    $name=trim($_POST['name']??''); $username=trim($_POST['username']??''); $password=$_POST['password']??'';
    if($name==='' || $username==='' || strlen($password)<8) $error='Nama dan username wajib diisi. Password minimal 8 karakter.';
    else {
        $st=db()->prepare("INSERT INTO users(name,username,password_hash,role,is_active) VALUES(?,?,?,'admin',1)");
        $st->execute([$name,$username,password_hash($password,PASSWORD_DEFAULT)]);
        $done=true;
    }
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Instalasi Absensi</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"></head><body class="login-wrap"><div class="card login-card p-4"><h1 class="h4 fw-bold">Instalasi awal</h1><p class="text-secondary">Buat akun administrator pertama.</p><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?><?php if($done):?><div class="alert alert-success">Administrator sudah dibuat. Demi keamanan, hapus atau ubah nama file install.php setelah instalasi. <a href="login.php">Masuk ke aplikasi</a>.</div><?php else:?><form method="post"><?=csrf_field()?><label class="form-label">Nama administrator</label><input class="form-control mb-3" name="name" required><label class="form-label">Username</label><input class="form-control mb-3" name="username" required><label class="form-label">Password (minimal 8 karakter)</label><input type="password" class="form-control mb-3" name="password" minlength="8" required><button class="btn btn-primary w-100">Buat administrator</button></form><?php endif;?></div></body></html>