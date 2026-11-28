<?php require __DIR__ . '/../includes/auth.php';
$u = require_login(); $err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf(); $name = trim($_POST['name'] ?? '');
  if (mb_strlen($name) < 2 || mb_strlen($name) > 60) $err[] = 'Аты 2–60 таңба болуы керек';
  $new = $_POST['new_password'] ?? '';
  if ($new !== '') {
    $h = db()->prepare('SELECT password_hash FROM users WHERE id=?'); $h->execute([$u['id']]);
    if (!password_verify($_POST['old_password'] ?? '', $h->fetchColumn())) $err[] = 'Ағымдағы құпиясөз қате';
    if (strlen($new) < 8) $err[] = 'Жаңа құпиясөз кемінде 8 таңба';
  }
  $av = null;
  if (!$err) { try { $av = save_image($_FILES['avatar'] ?? ['error' => UPLOAD_ERR_NO_FILE], 'avatars'); } catch (RuntimeException $x) { $err[] = $x->getMessage(); } }
  if (!$err) {
    if ($av) { del_image($u['avatar'], 'avatars'); db()->prepare('UPDATE users SET avatar=? WHERE id=?')->execute([$av, $u['id']]); }
    db()->prepare('UPDATE users SET name=? WHERE id=?')->execute([$name, $u['id']]);
    if ($new !== '') db()->prepare('UPDATE users SET password_hash=? WHERE id=?')->execute([password_hash($new, PASSWORD_DEFAULT), $u['id']]);
    flash('Профиль жаңартылды'); redirect('/profile.php');
  }
}
$n = db()->prepare('SELECT COUNT(*) FROM reservations WHERE user_id=?'); $n->execute([$u['id']]);
$title = 'Профиль'; require __DIR__ . '/../includes/header.php'; ?>
<h2>Профиль</h2>
<?php foreach ($err as $x): ?><div class="fl err"><?= e($x) ?></div><?php endforeach; ?>
<div class="row"><?php if ($u['avatar']): ?><img class="av" src="/uploads/avatars/<?= e($u['avatar']) ?>" alt=""><?php else: ?><div class="av" style="display:grid;place-items:center;font-size:30px">👤</div><?php endif; ?>
<div><b><?= e($u['name']) ?></b><br><span class="mut"><?= e($u['email']) ?> · рөлі: <?= e($u['role']) ?> · брондау: <?= (int)$n->fetchColumn() ?></span></div></div>
<form class="f" method="post" enctype="multipart/form-data" style="margin-top:20px"><?= csrf_field() ?>
<label>Аты-жөні</label><input name="name" required value="<?= e($u['name']) ?>">
<label>Аватар (JPG/PNG/WEBP, ≤2 МБ)</label><input type="file" name="avatar" accept="image/jpeg,image/png,image/webp">
<label>Ағымдағы құпиясөз (ауыстырсаңыз)</label><input type="password" name="old_password">
<label>Жаңа құпиясөз</label><input type="password" name="new_password" minlength="8">
<p></p><button class="btn">Сақтау</button></form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
