<?php require __DIR__ . '/../includes/auth.php';
if (user()) redirect('/menu.php');
$err = []; $v = ['name' => '', 'email' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf();
  $v['name'] = trim($_POST['name'] ?? ''); $v['email'] = strtolower(trim($_POST['email'] ?? ''));
  $p = $_POST['password'] ?? ''; $p2 = $_POST['password2'] ?? '';
  if (mb_strlen($v['name']) < 2 || mb_strlen($v['name']) > 60) $err[] = 'Аты 2–60 таңба болуы керек';
  if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Email дұрыс емес';
  if (strlen($p) < 8) $err[] = 'Құпиясөз кемінде 8 таңба болуы керек';
  if ($p !== $p2) $err[] = 'Құпиясөздер сәйкес емес';
  if (!$err) { $s = db()->prepare('SELECT id FROM users WHERE email=?'); $s->execute([$v['email']]); if ($s->fetch()) $err[] = 'Бұл email бұрын тіркелген'; }
  if (!$err) {
    db()->prepare('INSERT INTO users(name,email,password_hash) VALUES(?,?,?)')
      ->execute([$v['name'], $v['email'], password_hash($p, PASSWORD_DEFAULT)]);
    session_regenerate_id(true); $_SESSION['uid'] = (int)db()->lastInsertId();
    flash('Тіркелу сәтті өтті. Қош келдіңіз!'); redirect('/menu.php');
  }
}
$title = 'Тіркелу'; require __DIR__ . '/../includes/header.php'; ?>
<h2>Тіркелу</h2>
<?php foreach ($err as $x): ?><div class="fl err"><?= e($x) ?></div><?php endforeach; ?>
<form class="f" method="post" data-v="1"><?= csrf_field() ?>
<label>Аты-жөні</label><input name="name" required value="<?= e($v['name']) ?>">
<label>Email</label><input type="email" name="email" required value="<?= e($v['email']) ?>">
<label>Құпиясөз</label><input type="password" name="password" required minlength="8">
<label>Құпиясөзді қайталаңыз</label><input type="password" name="password2" required>
<p class="msg"></p><button class="btn">Тіркелу</button> <a href="/login.php">Аккаунт бар ма? Кіру</a></form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
