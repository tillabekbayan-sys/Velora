<?php /* $title және (қалау бойынша) $noBack беттен беріледі */
$u = user(); $fl = flash(); ?>
<!DOCTYPE html><html lang="kk"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? 'Velora') ?> — Velora</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Playfair+Display:ital,wght@0,500;0,700;1,500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/style.css"><script src="/assets/js/main.js" defer></script></head><body>
<header class="top"><div class="in"><a class="logo" href="/">VELORA</a>
<nav><a href="/">Басты бет</a><a href="/menu.php">Мәзір</a>
<?php if ($u): ?><a href="/reservations.php">Брондауларым</a><a href="/profile.php"><?= e($u['name']) ?></a>
<?php if ($u['role'] === 'admin'): ?><a href="/admin/dishes.php">Админ</a><?php endif; ?>
<form method="post" action="/logout.php" style="display:inline"><?= csrf_field() ?><button class="lk">Шығу</button></form>
<?php else: ?><a href="/login.php">Кіру</a><a href="/register.php">Тіркелу</a><?php endif; ?></nav></div></header>
<main class="wrap">
<?php if (empty($noBack)): ?><a href="/" class="back" data-back>← Артқа</a><?php endif; ?>
<?php if ($fl): ?><div class="fl <?= e($fl[1]) ?>"><?= e($fl[0]) ?></div><?php endif; ?>
