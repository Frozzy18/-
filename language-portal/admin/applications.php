<?php
require __DIR__ . '/../api/config.php';
$rows = getPDO()->query("
  SELECT a.id, c.full_name, c.phone, c.email, k.title AS course, a.status, a.created_at
  FROM applications a
  JOIN clients c ON c.id = a.client_id
  JOIN courses k ON k.id = a.course_id
  ORDER BY a.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <title>Заявки — админ</title>
  <style>
    body{font-family:system-ui,sans-serif; padding:32px; background:#f7f7f7;}
    h1{margin-bottom:20px;}
    table{width:100%; border-collapse:collapse; background:#fff; box-shadow:0 2px 10px rgba(0,0,0,.06);}
    th,td{padding:12px 14px; border-bottom:1px solid #eee; text-align:left; font-size:.95rem;}
    th{background:#ff5a36; color:#fff;}
    tr:hover{background:#fff8f5;}
  </style>
</head>
<body>
  <h1>Заявки на бесплатный урок</h1>
  <table>
    <thead>
      <tr>
        <th>№</th><th>ФИО</th><th>Телефон</th><th>Email</th>
        <th>Курс</th><th>Статус</th><th>Дата</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><?= (int)$r['id'] ?></td>
          <td><?= htmlspecialchars($r['full_name']) ?></td>
          <td><?= htmlspecialchars($r['phone']) ?></td>
          <td><?= htmlspecialchars($r['email']) ?></td>
          <td><?= htmlspecialchars($r['course']) ?></td>
          <td><?= htmlspecialchars($r['status']) ?></td>
          <td><?= htmlspecialchars($r['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="7" style="text-align:center; color:#888">Заявок пока нет</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>