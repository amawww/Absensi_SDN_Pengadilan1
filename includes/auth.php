<?php
require_once __DIR__ . '/helpers.php';
function login_user(string $username, string $password): bool {
    $s=db()->prepare("SELECT u.*, t.name AS teacher_name FROM users u LEFT JOIN teachers t ON t.id=u.teacher_id WHERE u.username=? AND u.is_active=1 LIMIT 1");
    $s->execute([$username]); $u=$s->fetch();
    if (!$u || !password_verify($password,$u['password_hash'])) return false;
    session_regenerate_id(true);
    $_SESSION['user']=['id'=>(int)$u['id'],'name'=>$u['name'],'username'=>$u['username'],'role'=>$u['role'],'teacher_id'=>$u['teacher_id']];
    log_activity('Login berhasil'); return true;
}
