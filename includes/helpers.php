<?php
require_once __DIR__ . '/db.php';
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: '.$path); exit; }
function flash(string $type, string $message): void { $_SESSION['flash']=['type'=>$type,'message'=>$message]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f=$_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert alert-'.e($f['type']).' alert-dismissible fade show" role="alert">'.e($f['message']).'<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}
function csrf_token(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        $sent=$_POST['csrf'] ?? '';
        if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) { http_response_code(419); exit('Sesi formulir kedaluwarsa. Muat ulang halaman.'); }
    }
}
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) redirect('login.php'); }
function require_role(array $roles): void { require_login(); if(!in_array(current_user()['role'],$roles,true)){ http_response_code(403); exit('Akses ditolak.'); } }
function is_admin(): bool { return current_user() && current_user()['role']==='admin'; }
function log_activity(string $activity): void {
    try { $s=db()->prepare('INSERT INTO audit_logs(user_id,activity,ip_address) VALUES(?,?,?)'); $s->execute([current_user()['id']??null,$activity,$_SERVER['REMOTE_ADDR']??'']); } catch(Throwable $ex) {}
}
function active_year(): ?array {
    return db()->query("SELECT * FROM academic_years WHERE is_active=1 ORDER BY id DESC LIMIT 1")->fetch() ?: null;
}
