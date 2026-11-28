<?php require __DIR__ . '/../../includes/auth.php';
require_admin();   // жабық бет: тек admin рөлі
$q = trim($_GET['q'] ?? ''); $page = page_no(); $per = 8; $w = ''; $p = [];
if ($q !== '') { $w = 'WHERE name LIKE ? OR category LIKE ?'; $p = ["%$q%", "%$q%"]; }
$c = db()->prepare("SELECT COUNT(*) FROM dishes $w"); $c->execute($p); $total = (int)$c->fetchColumn();
$s = db()->prepare("SELECT * FROM dishes $w ORDER BY id DESC LIMIT $per OFFSET " . (($page - 1) * $per)); $s->execute($p); $rows = $s->fetchAll();
$title = 'Админ: тағамдар'; require __DIR__ . '/../../includes/header.php'; ?>
<div class="row" style="justify-content:space-between"><h2>Тағамдар (<?= $total ?>)</h2><a class="btn" href="/admin/dish_form.php">+ Тағам қосу</a></div>
<form class="bar" method="get"><input name="q" placeholder="Аты немесе санат…" value="<?= e($q) ?>"><button class="btn s">Іздеу</button></form>
<div class="tw"><table class="t"><tr><th></th><th>Аты</th><th>Санат</th><th>Бағасы</th><th></th></tr>
<?php foreach ($rows as $d): ?><tr><td><?= $d['image'] ? '<img class="av" style="width:40px;height:40px" src="/uploads/dishes/' . e($d['image']) . '" alt="">' : emoji($d['category']) ?></td><td><?= e($d['name']) ?></td><td><?= e($d['category']) ?></td><td><?= money($d['price']) ?></td>
<td><a class="btn g s" href="/admin/dish_form.php?id=<?= (int)$d['id'] ?>">Өзгерту</a>
<form method="post" action="/admin/dish_delete.php" style="display:inline" onsubmit="return confirm('Тағамды жою керек пе?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$d['id'] ?>"><button class="btn d s">Жою</button></form></td></tr><?php endforeach; ?></table></div>
<?php pager($total, $per, $page); require __DIR__ . '/../../includes/footer.php'; ?>
