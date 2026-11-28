<?php require __DIR__ . '/../includes/auth.php';
$u = require_login();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0); $v = ['res_date' => '', 'res_time' => '19:00', 'guests' => 2, 'table_no' => '1', 'occasion' => 'Романтика', 'note' => ''];
if ($id) {   // UPDATE режимі: жазбаны алу және рұқсатты тексеру
  $s = db()->prepare('SELECT * FROM reservations WHERE id=?'); $s->execute([$id]); $row = $s->fetch();
  if (!$row) { http_response_code(404); exit('Брондау табылмады'); }
  if ($row['user_id'] != $u['id'] && $u['role'] !== 'admin') { http_response_code(403); exit('Рұқсат жоқ'); }
  $v = array_merge($v, $row); $v['res_time'] = substr($row['res_time'], 0, 5);
}
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf();
  foreach (['res_date', 'res_time', 'table_no', 'occasion', 'note'] as $k) $v[$k] = trim($_POST[$k] ?? '');
  $v['guests'] = (int)($_POST['guests'] ?? 0);
  $dt = DateTime::createFromFormat('Y-m-d', $v['res_date']);
  if (!$dt || $dt->format('Y-m-d') !== $v['res_date']) $err[] = 'Күні дұрыс емес';
  elseif ($v['res_date'] < date('Y-m-d')) $err[] = 'Өткен күнге брондауға болмайды';
  if (!preg_match('/^(1[2-9]|2[0-2]):[0-5]\d$/', $v['res_time'])) $err[] = 'Уақыт 12:00–22:59 аралығында болуы керек';
  if ($v['guests'] < 1 || $v['guests'] > ($v['table_no'] === 'K' ? 10 : 6)) $err[] = 'Адам саны дұрыс емес (үстел 1–6, караоке 1–10)';
  if (!in_array($v['table_no'], TABLES, true)) $err[] = 'Үстел қате';
  if (!in_array($v['occasion'], OCCS, true)) $err[] = 'Кеш түрін таңдаңыз';
  if (mb_strlen($v['note']) > 255) $err[] = 'Тілек 255 таңбадан аспауы керек';
  if (!$err) {   // бір үстелді бір уақытқа екі рет брондауға болмайды
    $c = db()->prepare('SELECT id FROM reservations WHERE table_no=? AND res_date=? AND res_time=? AND id<>?');
    $c->execute([$v['table_no'], $v['res_date'], $v['res_time'], $id]);
    if ($c->fetch()) $err[] = 'Бұл үстел сол уақытқа брондалған. Басқа уақыт немесе үстел таңдаңыз';
  }
  if (!$err) {
    if ($id) db()->prepare('UPDATE reservations SET res_date=?,res_time=?,guests=?,table_no=?,occasion=?,note=? WHERE id=?')
      ->execute([$v['res_date'], $v['res_time'], $v['guests'], $v['table_no'], $v['occasion'], $v['note'], $id]);
    else db()->prepare('INSERT INTO reservations(user_id,res_date,res_time,guests,table_no,occasion,note) VALUES(?,?,?,?,?,?,?)')
      ->execute([$u['id'], $v['res_date'], $v['res_time'], $v['guests'], $v['table_no'], $v['occasion'], $v['note']]);
    flash($id ? 'Брондау жаңартылды' : 'Брондау сақталды'); redirect('/reservations.php');
  }
}
$title = $id ? 'Брондауды өзгерту' : 'Жаңа брондау'; require __DIR__ . '/../includes/header.php'; ?>
<h2><?= e($title) ?></h2>
<?php foreach ($err as $x): ?><div class="fl err"><?= e($x) ?></div><?php endforeach; ?>
<form class="f" method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
<div class="two"><div><label>Күні</label><input type="date" name="res_date" required min="<?= date('Y-m-d') ?>" value="<?= e($v['res_date']) ?>"></div>
<div><label>Уақыты</label><input type="time" name="res_time" required min="12:00" max="22:59" value="<?= e($v['res_time']) ?>"></div></div>
<div class="two"><div><label>Үстел</label><select name="table_no"><?php foreach (TABLES as $t): ?><option value="<?= $t ?>" <?= $v['table_no'] === $t ? 'selected' : '' ?>><?= $t === 'K' ? 'Караоке кабина' : "Үстел $t" ?></option><?php endforeach; ?></select></div>
<div><label>Адам саны</label><input type="number" name="guests" min="1" max="10" required value="<?= (int)$v['guests'] ?>"></div></div>
<label>Қандай кеш?</label><select name="occasion"><?php foreach (OCCS as $o): ?><option <?= $v['occasion'] === $o ? 'selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?></select>
<label>Қосымша тілек (торт, гүл…)</label><input name="note" maxlength="255" value="<?= e($v['note']) ?>">
<p></p><button class="btn">Сақтау</button> <a href="/reservations.php">Бас тарту</a></form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
