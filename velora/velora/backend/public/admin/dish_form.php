<?php require __DIR__ . '/../../includes/auth.php';
require_admin();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0); $v = ['name' => '', 'category' => 'Main', 'description' => '', 'price' => '', 'image' => null];
if ($id) { $s = db()->prepare('SELECT * FROM dishes WHERE id=?'); $s->execute([$id]); $row = $s->fetch(); if (!$row) { http_response_code(404); exit('Табылмады'); } $v = $row; }
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf();
  $v['name'] = trim($_POST['name'] ?? ''); $v['category'] = $_POST['category'] ?? ''; $v['description'] = trim($_POST['description'] ?? ''); $v['price'] = $_POST['price'] ?? '';
  if (mb_strlen($v['name']) < 2 || mb_strlen($v['name']) > 80) $err[] = 'Аты 2–80 таңба';
  if (!in_array($v['category'], CATS, true)) $err[] = 'Санат қате';
  if (!ctype_digit((string)$v['price']) || (int)$v['price'] < 100 || (int)$v['price'] > 1000000) $err[] = 'Баға 100–1 000 000 ₸ аралығында болуы керек';
  if (mb_strlen($v['description']) > 255) $err[] = 'Сипаттама 255 таңбадан аспасын';
  $new = null;
  if (!$err) { try { $new = save_image($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE], 'dishes'); } catch (RuntimeException $x) { $err[] = $x->getMessage(); } }
  if (!$err) {
    $img = $new ?: $v['image'];
    if ($id) { db()->prepare('UPDATE dishes SET name=?,category=?,description=?,price=?,image=? WHERE id=?')->execute([$v['name'], $v['category'], $v['description'], (int)$v['price'], $img, $id]); if ($new) del_image($row['image'], 'dishes'); }
    else db()->prepare('INSERT INTO dishes(name,category,description,price,image) VALUES(?,?,?,?,?)')->execute([$v['name'], $v['category'], $v['description'], (int)$v['price'], $img]);
    flash($id ? 'Тағам жаңартылды' : 'Тағам қосылды'); redirect('/admin/dishes.php');
  }
}
$title = $id ? 'Тағамды өзгерту' : 'Тағам қосу'; require __DIR__ . '/../../includes/header.php'; ?>
<h2><?= e($title) ?></h2>
<?php foreach ($err as $x): ?><div class="fl err"><?= e($x) ?></div><?php endforeach; ?>
<form class="f" method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
<label>Аты</label><input name="name" required value="<?= e($v['name']) ?>">
<label>Санаты</label><select name="category"><?php foreach (CATS as $c): ?><option <?= $v['category'] === $c ? 'selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select>
<label>Сипаттама</label><input name="description" maxlength="255" value="<?= e($v['description']) ?>">
<label>Бағасы (₸)</label><input type="number" name="price" min="100" required value="<?= e($v['price']) ?>">
<label>Суреті (JPG/PNG/WEBP, ≤2 МБ)</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp">
<p></p><button class="btn">Сақтау</button> <a href="/admin/dishes.php">Бас тарту</a></form>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
