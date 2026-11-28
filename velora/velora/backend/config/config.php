<?php
// Баптаулар орта айнымалыларынан оқылады (Render-де Environment бөлімінде беріледі)
return [
  'db_host' => getenv('DB_HOST') ?: '127.0.0.1',
  'db_port' => getenv('DB_PORT') ?: '3306',
  'db_name' => getenv('DB_NAME') ?: 'velora',
  'db_user' => getenv('DB_USER') ?: 'root',
  'db_pass' => getenv('DB_PASS') ?: '',
  'db_ssl'  => getenv('DB_SSL') === '1',   // бұлттық MySQL үшін 1 қойыңыз
];
