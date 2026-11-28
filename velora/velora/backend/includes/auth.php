<?php
// Сессия, қауіпсіздік және ортақ функциялар
if (session_status() === PHP_SESSION_NONE) {
  session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax',
    'secure' => (!empty($_SERVER['HTTPS']) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')]);
  session_start();
}
require_once __DIR__ . '/db.php';

const CATS   = ['Starters', 'Soups', 'Main', 'Grill', 'Desserts', 'Drinks'];
const OCCS   = ['Туған күн', 'Романтика', 'Мерейтой', 'Іскерлік', 'Отбасы', 'Караоке кеші', 'Басқа'];
const TABLES = ['1', '2', '3', '4', '5', '6', '7', '8', 'K'];

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }   // XSS қорғанысы
function redirect(string $u): never { header('Location: ' . $u); exit; }
function flash(?string $m = null, string $t = 'ok') {
  if ($m !== null) { $_SESSION['fl'] = [$m, $t]; return null; }
  $f = $_SESSION['fl'] ?? null; unset($_SESSION['fl']); return $f;
}
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf()) . '">'; }
function check_csrf(): void {
  if (!hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) { http_response_code(400); exit('CSRF тексеруі сәтсіз'); }
}
function user(): ?array {
  static $u = false;
  if ($u !== false) return $u;
  if (empty($_SESSION['uid'])) return $u = null;
  $s = db()->prepare('SELECT id,name,email,role,avatar FROM users WHERE id=?');
  $s->execute([$_SESSION['uid']]);
  return $u = ($s->fetch() ?: null);
}
function require_login(): array {
  $u = user();
  if (!$u) { flash('Алдымен жүйеге кіріңіз', 'err'); redirect('/login.php'); }
  return $u;
}
function require_admin(): array {
  $u = require_login();
  if ($u['role'] !== 'admin') { http_response_code(403); exit('Рұқсат жоқ: тек админ үшін'); }
  return $u;
}
function emoji(string $c): string { return ['Starters'=>'🥗','Soups'=>'🍲','Main'=>'🍖','Grill'=>'🥩','Desserts'=>'🍰','Drinks'=>'🍵'][$c] ?? '🍽'; }
function money($n): string { return number_format((int)$n, 0, '', ' ') . ' ₸'; }
function page_no(): int { return max(1, (int)($_GET['page'] ?? 1)); }
function pager(int $total, int $per, int $page): void {
  $n = (int)ceil($total / $per);
  if ($n <= 1) return;
  echo '<div class="pager">';
  for ($i = 1; $i <= $n; $i++) {
    echo $i === $page ? "<b>$i</b>" : '<a href="?' . e(http_build_query(array_merge($_GET, ['page' => $i]))) . '">' . $i . '</a>';
  }
  echo '</div>';
}
// Жүктелетін суретті тексеру: қате коды, өлшемі, MIME (finfo), кеңейтімі, getimagesize, кездейсоқ атау
function save_image(array $f, string $sub): ?string {
  if (($f['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
  if ($f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Файл жүктеу қатесі');
  if ($f['size'] > 2 * 1024 * 1024) throw new RuntimeException('Файл 2 МБ-тан үлкен');
  $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
  $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
  if (!$ext || !@getimagesize($f['tmp_name'])) throw new RuntimeException('Тек JPG, PNG, WEBP суреттері рұқсат');
  $name = bin2hex(random_bytes(12)) . '.' . $ext;
  $dir = __DIR__ . '/../public/uploads/' . $sub;
  if (!is_dir($dir)) mkdir($dir, 0755, true);
  if (!move_uploaded_file($f['tmp_name'], "$dir/$name")) throw new RuntimeException('Файлды сақтау мүмкін болмады');
  return $name;
}
function del_image(?string $n, string $sub): void {
  if ($n && preg_match('/^[a-f0-9]{24}\.(jpg|png|webp)$/', $n)) @unlink(__DIR__ . "/../public/uploads/$sub/$n");
}
