<?php require __DIR__ . '/../includes/auth.php';
// Сервер жағында іздеу, санат бойынша сүзу, сұрыптау, пагинация
$q = trim($_GET['q'] ?? ''); $cat = $_GET['cat'] ?? ''; $sort = $_GET['sort'] ?? 'new'; $page = page_no(); $per = 6;
$w = []; $p = [];
if ($q !== '') { $w[] = '(name LIKE ? OR description LIKE ?)'; $p[] = "%$q%"; $p[] = "%$q%"; }
if (in_array($cat, CATS, true)) { $w[] = 'category=?'; $p[] = $cat; }
$order = ['new' => 'id DESC', 'price_asc' => 'price ASC', 'price_desc' => 'price DESC', 'name' => 'name ASC'][$sort] ?? 'id DESC';
$wh = $w ? 'WHERE ' . implode(' AND ', $w) : '';
$c = db()->prepare("SELECT COUNT(*) FROM dishes $wh"); $c->execute($p); $total = (int)$c->fetchColumn();
$s = db()->prepare("SELECT * FROM dishes $wh ORDER BY $order LIMIT $per OFFSET " . (($page - 1) * $per)); $s->execute($p); $rows = $s->fetchAll();
$title = 'Мәзір'; require __DIR__ . '/../includes/header.php'; ?>
<h2>Мәзір <span class="mut" style="font-size:16px">(<?= $total ?>)</span></h2>
<form class="bar" method="get">
<input name="q" placeholder="Тағам іздеу…" value="<?= e($q) ?>">
<select name="cat"><option value="">Барлық санат</option><?php foreach (CATS as $x): ?><option <?= $cat === $x ? 'selected' : '' ?>><?= e($x) ?></option><?php endforeach; ?></select>
<select name="sort"><?php foreach (['new' => 'Жаңалары', 'price_asc' => 'Баға ↑', 'price_desc' => 'Баға ↓', 'name' => 'Аты А–Я'] as $k => $l): ?><option value="<?= $k ?>" <?= $sort === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select>
<button class="btn s">Іздеу</button></form>
<?php if (!$rows): ?><p class="mut">Ештеңе табылмады. Іздеуді өзгертіп көріңіз.</p><?php endif; ?>
<div class="grid"><?php foreach ($rows as $d): ?><a class="card dish" href="/dish.php?id=<?= (int)$d['id'] ?>">
<?php if ($d['image']): ?><img class="pl" src="/uploads/dishes/<?= e($d['image']) ?>" alt="<?= e($d['name']) ?>"><?php else: ?><div class="pl"><?= emoji($d['category']) ?></div><?php endif; ?>
<div class="db"><b><?= e($d['name']) ?></b><span class="mut"><?= e($d['category']) ?> · <?= e($d['description']) ?></span><div class="pr"><?= money($d['price']) ?></div></div></a><?php endforeach; ?></div>
<?php pager($total, $per, $page); require __DIR__ . '/../includes/footer.php'; ?>
