<?php require __DIR__ . '/../includes/auth.php';
if (user()) redirect('/menu.php');
$err = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_csrf();
  $email = strtolower(trim($_POST['email'] ?? '')); $p = $_POST['password'] ?? '';
  $s = db()->prepare('SELECT id,password_hash FROM users WHERE email=?'); $s->execute([$email]); $r = $s->fetch();
  if ($r && password_verify($p, $r['password_hash'])) {
    session_regenerate_id(true); $_SESSION['uid'] = (int)$r['id'];
    flash('Сәтті кірдіңіз'); redirect('/reservations.php');
  }
  usleep(300000); $err = 'Email немесе құпиясөз қате';
}
$title = 'Кіру'; require __DIR__ . '/../includes/header.php'; ?>
<h2>Кіру</h2>
<?php if ($err): ?><div class="fl err"><?= e($err) ?></div><?php endif; ?>
<form class="f" method="post"><?= csrf_field() ?>
<label>Email</label><input type="email" name="email" required value="<?= e($email) ?>">
<label>Құпиясөз</label><input type="password" name="password" required>
<p></p><button class="btn">Кіру</button> <a href="/register.php">Тіркелу</a></form>
<?php require __DIR__ . '/../includes/footer.php'; ?>
