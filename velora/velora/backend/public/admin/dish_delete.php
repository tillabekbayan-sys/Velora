<?php require __DIR__ . '/../../includes/auth.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('/admin/dishes.php');
check_csrf(); $id = (int)($_POST['id'] ?? 0);
$s = db()->prepare('SELECT image FROM dishes WHERE id=?'); $s->execute([$id]); $r = $s->fetch();
if ($r) { del_image($r['image'], 'dishes'); db()->prepare('DELETE FROM dishes WHERE id=?')->execute([$id]); flash('Тағам жойылды'); }
redirect('/admin/dishes.php');
