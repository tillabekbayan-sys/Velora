<?php require __DIR__ . '/../includes/auth.php';
$u = require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/reservations.php');
check_csrf(); $id = (int)($_POST['id'] ?? 0);
$s = db()->prepare('SELECT user_id FROM reservations WHERE id=?'); $s->execute([$id]); $r = $s->fetch();
if ($r && ($r['user_id'] == $u['id'] || $u['role'] === 'admin')) { db()->prepare('DELETE FROM reservations WHERE id=?')->execute([$id]); flash('Брондау жойылды'); }
else flash('Брондау табылмады немесе рұқсат жоқ', 'err');
redirect('/reservations.php');
