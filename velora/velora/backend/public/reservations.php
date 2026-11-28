<?php require __DIR__ . '/../includes/auth.php';
$u = require_login();
// READ: сүзу (күн, кеш түрі), сұрыптау, пагинация. Админ барлығын көреді, қолданушы тек өзінікін
$w = []; $p = [];
if ($u['role'] !== 'admin') { $w[] = 'r.user_id=?'; $p[] = $u['id']; }
$d = $_GET['date'] ?? ''; if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) { $w[] = 'r.res_date>=?'; $p[] = $d; } else $d = '';
$oc = $_GET['occ'] ?? ''; if (in_array($oc, OCCS, true)) { $w[] = 'r.occasion=?'; $p[] = $oc; } else $oc = '';
$sort = ($_GET['sort'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC'; $page = page_no(); $per = 5;
$wh = $w ? 'WHERE ' . implode(' AND ', $w) : '';
$c = db()->prepare("SELECT COUNT(*) FROM reservations r $wh"); $c->execute($p); $total = (int)$c->fetchColumn();
$s = db()->prepare("SELECT r.*,u.name FROM reservations r JOIN users u ON u.id=r.user_id $wh ORDER BY r.res_date $sort, r.res_time $sort LIMIT $per OFFSET " . (($page - 1) * $per));
$s->execute($p); $rows = $s->fetchAll();
$title = 'Брондауларым'; require __DIR__ . '/../includes/header.php'; ?>
<div class="row" style="justify-content:space-between"><h2>Брондаулар (<?= $total ?>)</h2><a class="btn" href="/reservation_form.php">+ Жаңа брондау</a></div>
<form class="bar" method="get"><input type="date" name="date" value="<?= e($d) ?>" title="Осы күннен бастап">
<select name="occ"><option value="">Барлық кеш</option><?php foreach (OCCS as $x): ?><option <?= $oc === $x ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach; ?></select>
<select name="sort"><option value="asc">Күні ↑</option><option value="desc" <?= $sort === 'DESC' ? 'selected' : '' ?>>Күні ↓</option></select><button class="btn s">Сүзу</button></form>
<?php if (!$rows): ?><p class="mut">Брондау жоқ.</p><?php else: ?>
<div class="tw"><table class="t"><tr><th>Күні</th><th>Уақыты</th><th>Үстел</th><th>Адам</th><th>Кеш</th><?php if ($u['role'] === 'admin'): ?><th>Клиент</th><?php endif; ?><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['res_date']) ?></td><td><?= e(substr($r['res_time'], 0, 5)) ?></td><td><?= $r['table_no'] === 'K' ? 'Караоке' : '№' . e($r['table_no']) ?></td><td><?= (int)$r['guests'] ?></td><td><?= e($r['occasion']) ?></td>
<?php if ($u['role'] === 'admin'): ?><td><?= e($r['name']) ?></td><?php endif; ?>
<td><a class="btn g s" href="/reservation_form.php?id=<?= (int)$r['id'] ?>">Өзгерту</a>
<form method="post" action="/reservation_delete.php" style="display:inline" onsubmit="return confirm('Брондауды жою керек пе?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn d s">Жою</button></form></td></tr><?php endforeach; ?></table></div><?php endif; ?>
<?php pager($total, $per, $page); require __DIR__ . '/../includes/footer.php'; ?>
