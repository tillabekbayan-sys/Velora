<?php require __DIR__ . '/../includes/auth.php';
$title = 'Басты бет'; $noBack = true;
$latest = db()->query('SELECT * FROM dishes ORDER BY id DESC LIMIT 3')->fetchAll();
require __DIR__ . '/../includes/header.php'; ?>
<div class="hero"><h1><i>Discover the Art of Dining.</i></h1>
<p>Velora — Алматыдағы мейрамхана. Үстелді онлайн брондаңыз, мәзірді алдын ала қараңыз.</p>
<div class="row"><a class="btn" href="/reservation_form.php">Үстел брондау</a><a class="btn g" href="/menu.php">Мәзір</a></div></div>
<h2>Жаңа тағамдар</h2><div class="grid">
<?php foreach ($latest as $d): ?><a class="card dish" href="/dish.php?id=<?= (int)$d['id'] ?>">
<?php if ($d['image']): ?><img class="pl" src="/uploads/dishes/<?= e($d['image']) ?>" alt="<?= e($d['name']) ?>"><?php else: ?><div class="pl"><?= emoji($d['category']) ?></div><?php endif; ?>
<div class="db"><b><?= e($d['name']) ?></b><span class="mut"><?= e($d['description']) ?></span><div class="pr"><?= money($d['price']) ?></div></div></a><?php endforeach; ?></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
