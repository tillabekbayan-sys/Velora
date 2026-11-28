<?php require __DIR__ . '/../includes/auth.php';
$id = (int)($_GET['id'] ?? 0);
$s = db()->prepare('SELECT * FROM dishes WHERE id=?'); $s->execute([$id]); $d = $s->fetch();
if (!$d) { http_response_code(404); exit('Тағам табылмады'); }
$u = user();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf(); $u = require_login();
  if (isset($_POST['del_review'])) {   // пікірді жою: иесі немесе админ
    $r = db()->prepare('SELECT user_id FROM reviews WHERE id=?'); $r->execute([(int)$_POST['del_review']]); $x = $r->fetch();
    if ($x && ($x['user_id'] == $u['id'] || $u['role'] === 'admin')) { db()->prepare('DELETE FROM reviews WHERE id=?')->execute([(int)$_POST['del_review']]); flash('Пікір жойылды'); }
  } else {
    $rate = (int)($_POST['rating'] ?? 0); $cm = trim($_POST['comment'] ?? '');
    if ($rate < 1 || $rate > 5 || mb_strlen($cm) < 3 || mb_strlen($cm) > 500) flash('Рейтинг 1–5 және пікір 3–500 таңба болуы керек', 'err');
    else { db()->prepare('INSERT INTO reviews(dish_id,user_id,rating,comment) VALUES(?,?,?,?)')->execute([$id, $u['id'], $rate, $cm]); flash('Пікір қосылды'); }
  }
  redirect('/dish.php?id=' . $id);
}
$rv = db()->prepare('SELECT r.*,u.name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.dish_id=? ORDER BY r.id DESC'); $rv->execute([$id]); $rv = $rv->fetchAll();
$avg = $rv ? round(array_sum(array_column($rv, 'rating')) / count($rv), 1) : null;
$title = $d['name']; require __DIR__ . '/../includes/header.php'; ?>
<div class="two" style="align-items:start"><div class="card dish">
<?php if ($d['image']): ?><img class="pl" style="height:280px" src="/uploads/dishes/<?= e($d['image']) ?>" alt="<?= e($d['name']) ?>"><?php else: ?><div class="pl" style="height:280px;font-size:110px"><?= emoji($d['category']) ?></div><?php endif; ?></div>
<div><h2><?= e($d['name']) ?></h2><p class="mut"><?= e($d['category']) ?></p><p><?= e($d['description']) ?></p>
<p class="pr" style="font-size:22px"><?= money($d['price']) ?></p>
<p class="star"><?= $avg ? str_repeat('★', (int)round($avg)) . " $avg / 5 (" . count($rv) . ')' : 'Әлі пікір жоқ' ?></p>
<a class="btn" href="/reservation_form.php">Үстел брондау</a></div></div>
<h3 style="margin-top:34px">Пікірлер</h3>
<?php if ($u): ?><form class="f" method="post"><?= csrf_field() ?>
<label>Рейтинг</label><select name="rating"><?php for ($i = 5; $i >= 1; $i--) echo "<option value=\"$i\">$i ★</option>"; ?></select>
<label>Пікіріңіз</label><textarea name="comment" rows="3" maxlength="500" required></textarea><p></p><button class="btn s">Жіберу</button></form>
<?php else: ?><p class="mut"><a href="/login.php">Кіріңіз</a>, пікір қалдыру үшін.</p><?php endif; ?>
<?php foreach ($rv as $r): ?><div class="rv"><b><?= e($r['name']) ?></b> <span class="star"><?= str_repeat('★', (int)$r['rating']) ?></span> <span class="mut"><?= e($r['created_at']) ?></span>
<p style="margin:4px 0"><?= e($r['comment']) ?></p>
<?php if ($u && ($u['id'] == $r['user_id'] || $u['role'] === 'admin')): ?><form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="del_review" value="<?= (int)$r['id'] ?>"><button class="btn d s">Жою</button></form><?php endif; ?></div><?php endforeach; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
