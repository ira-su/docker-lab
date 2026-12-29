<?php
declare(strict_types=1);

function people(string $dsn, string $password, string $sql): ?array
{
    try {
        $db = new PDO($dsn, 'student', $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 4,
        ]);
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(503);
        return null;
    }
}

$tables = [
    'MySQL' => people('mysql:host=db;dbname=myDb;charset=utf8mb4',
        getenv('MYSQL_PASSWORD'), 'SELECT id, name FROM Person ORDER BY id'),
    'PostgreSQL' => people('pgsql:host=postgresql;dbname=people',
        getenv('POSTGRES_PASSWORD'), 'SELECT id, name FROM person ORDER BY id'),
];
?>
<!doctype html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Список пользователей · MySQL и PostgreSQL</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#f3f6fa;color:#192e44;font:16px/1.5 system-ui,sans-serif}
main{width:min(92%,940px);margin:10vh auto}
small{font-weight:700;letter-spacing:.14em;color:#376080}
h1{font-size:clamp(28px,5vw,44px);letter-spacing:-.04em;margin:8px 0 32px}
div{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(310px,100%),1fr));gap:22px}
section{background:white;border:1px solid #dfe6ef;border-radius:16px;padding:24px}
h2{display:flex;align-items:center;justify-content:space-between;margin:0 0 18px;font-size:23px}
span{font-size:13px;font-weight:600;color:#11684e;background:#e4f7ed;padding:4px 10px;border-radius:18px}
table{width:100%;border-collapse:collapse;text-align:left}
td,th{border-top:1px solid #e6ecf3;padding:12px 4px}
th,td:first-child{color:#546b80;font-variant-numeric:tabular-nums;width:24%}
th:last-child{width:auto}
</style>
</head>
<body>
<main>
<small>DOCKER COMPOSE / PHP</small>
<h1>Список пользователей</h1>
<div>
<?php foreach ($tables as $source => $rows): ?>
<section>
<h2><?= $source ?><?php if ($rows !== null): ?><span>Записей · <?= count($rows) ?></span><?php endif ?></h2>
<?php if ($rows === null): ?>
<p>Не удалось получить данные.</p>
<?php else: ?>
<table>
<thead><tr><th>ID</th><th>Имя</th></tr></thead>
<tbody>
<?php foreach ($rows as $row): ?>
<tr><td><?= (int)$row['id'] ?></td><td><?= htmlspecialchars($row['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td></tr>
<?php endforeach ?>
</tbody>
</table>
<?php endif ?>
</section>
<?php endforeach ?>
</div>
</main>
</body>
</html>
