<?php
// PDO қосылымы. Кестелер жоқ болса, бірінші сұраныста өзі құрылады (schema.sql + бастапқы деректер).
function db(): PDO {
  static $pdo = null;
  if ($pdo) return $pdo;
  $c = require __DIR__ . '/../config/config.php';
  $dsn = "mysql:host={$c['db_host']};port={$c['db_port']};dbname={$c['db_name']};charset=utf8mb4";
  $opt = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false];
  if ($c['db_ssl']) { $opt[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt'; $opt[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false; }
  $pdo = new PDO($dsn, $c['db_user'], $c['db_pass'], $opt);
  migrate($pdo);
  return $pdo;
}
function migrate(PDO $p): void {
  if ($p->query("SHOW TABLES LIKE 'users'")->fetch()) return;
  foreach (array_filter(array_map('trim', explode(';', file_get_contents(__DIR__ . '/../database/schema.sql')))) as $sql) $p->exec($sql);
  // Admin: admin@velora.kz / admin12345  (орналастырғаннан кейін міндетті түрде ауыстырыңыз)
  $p->prepare("INSERT INTO users(name,email,password_hash,role) VALUES(?,?,?,'admin')")
    ->execute(['Admin', 'admin@velora.kz', password_hash('admin12345', PASSWORD_DEFAULT)]);
  $ins = $p->prepare('INSERT INTO dishes(name,category,description,price) VALUES(?,?,?,?)');
  foreach ([
    ['Beef tartare','Starters','Сиыр тартары, бөдене жұмыртқасы',7400],['Qazy salad','Starters','Қазы, қияр, рукола',4800],
    ['Burrata','Starters','Бурата, қызанақ, райхан',5200],['Shorpa','Soups','Қою қозы шұрпасы',3900],
    ['Mushroom soup','Soups','Кремді саңырауқұлақ сорпасы',3600],['Beshbarmak','Main','Ұлттық тағам, қолмен жайған қамыр',6800],
    ['Duck breast','Main','Шие тұздығымен',11200],['Salmon fillet','Main','Грильдегі лосось',10500],
    ['Manti','Main','Бумен пісірілген',4500],['Ribeye steak','Grill','Мәрмәр еттен стейк',16500],
    ['Lula kebab','Grill','Көмірде піскен',5900],['Tiramisu','Desserts','Маскарпоне, эспрессо',3200],
    ['Chak-chak','Desserts','Бал және жаңғақ',2800],['Green tea','Drinks','Шәйнек, 500 мл',1500],
    ['Lemonade','Drinks','Жалбызбен',1900],['Kumis','Drinks','Дәстүрлі сусын',1700],
  ] as $d) $ins->execute($d);
}
