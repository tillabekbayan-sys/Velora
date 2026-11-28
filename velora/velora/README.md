# Velora — мейрамхана сайты (HTML/CSS/JS + PHP + MySQL)

## Құрылым
```
velora/
├─ frontend/                 # Статикалық беттер (макет) + ортақ CSS/JS
│  ├─ index.html, login.html, menu.html
│  ├─ css/style.css
│  └─ js/main.js             # Артқа батырмасы, мәзір сүзгісі, форма тексеру
├─ backend/                  # PHP қолданбасы
│  ├─ config/config.php      # DB баптаулары (орта айнымалылары)
│  ├─ database/schema.sql    # users, dishes, reservations, reviews
│  ├─ includes/              # db.php (PDO), auth.php, header.php, footer.php
│  └─ public/                # Веб-түбір: index, register, login, logout, menu, dish,
│     │                      #   reservations, reservation_form, reservation_delete, profile
│     ├─ admin/              # dishes, dish_form, dish_delete (тек admin)
│     └─ uploads/            # Жүктелген суреттер
├─ docker/  Dockerfile  render.yaml
```

## Жергілікті іске қосу
1. MySQL-де бос база құрыңыз: `CREATE DATABASE velora CHARACTER SET utf8mb4;`
2. Ортаны беріңіз (қажет болса): `DB_HOST DB_NAME DB_USER DB_PASS` (әдепкі: 127.0.0.1 / velora / root / бос).
3. CSS пен JS-ті веб-түбірге көшіріңіз:
   `mkdir -p backend/public/assets && cp -r frontend/css frontend/js backend/public/assets/`
4. `php -S localhost:8000 -t backend/public` және http://localhost:8000 ашыңыз.
Кестелер мен бастапқы деректер бірінші сұраныста өзі құрылады.
**Admin:** admin@velora.kz / admin12345 (орналастырған соң міндетті түрде ауыстырыңыз).

## Render-ге орналастыру
Render-де PHP бірден жоқ, сондықтан Docker қолданылады; MySQL — сыртқы (Render тек Postgres береді).
1. Тегін бұлттық MySQL алыңыз (мысалы Aiven for MySQL, Railway) — host, port, user, password, db аты.
2. Жобаны GitHub-қа салыңыз.
3. Render → New → Blueprint (render.yaml) немесе Web Service → Docker.
4. Environment: `DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS`, `DB_SSL=1` (SSL қажет болса; жергілікті MySQL үшін 0).
5. Deploy. Тегін жоспарда файл жүйесі уақытша: жүктелген суреттер қайта іске қосылғанда өшеді (деректер MySQL-де сақталады).

## Тапсырма талаптары
- 3 статикалық бет: frontend/index.html, login.html, menu.html (адаптивті).
- PHP, include (header/footer), $_GET/$_POST, серверде тексеру: backend/public/*.php.
- MySQL + PDO, password_hash/password_verify, session, logout, жабық беттер: register/login/logout, require_login()/require_admin().
- CRUD: брондаулар (user) және тағамдар (admin), prepared statements.
- Іздеу, сүзу (санат; күн; кеш түрі), сұрыптау, пагинация: menu.php, reservations.php, admin/dishes.php.
- Қосымша: пікірлер (dish.php), профиль + аватар жүктеу, рөлдер user/admin.
- Қауіпсіздік: htmlspecialchars (e()), prepared statements, CSRF токен, суретті MIME/өлшем/getimagesize арқылы тексеру, uploads ішінде PHP тыйым, session_regenerate_id.
- "Артқа" батырмасы: includes/header.php (барлық PHP беттер) және статикалық беттерде.
