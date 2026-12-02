<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Пользователи</title>
  <link href="<?= BASE_URL ?>css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>css/main.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-5">
    <h2>Управление пользователями</h2>
    <a href="<?= BASE_URL ?>index.php?route=children" class="btn btn-secondary mb-3">← К списку детей</a>
    <a href="<?= BASE_URL ?>index.php?route=users/add" class="btn btn-success mb-3">Добавить пользователя</a>

    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Email</th>
          <th>ФИО</th>
          <th>Дата рождения</th>
          <th>Адрес</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $user): ?>
          <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= htmlspecialchars($user['fullname']) ?></td>
            <td><?= $user['birth_date'] ?></td>
            <td><?= htmlspecialchars($user['address'] ?? 'Не указан') ?></td>
            <td>
              <a href="<?= BASE_URL ?>index.php?route=users/<?= $user['id'] ?>/edit" class="btn btn-warning btn-sm">Редактировать</a>
              <a href="<?= BASE_URL ?>index.php?route=users/<?= $user['id'] ?>/delete" 
                 class="btn btn-danger btn-sm" 
                 onclick="return confirm('Удалить пользователя <?= htmlspecialchars($user['fullname']) ?>?');">
                 Удалить
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <script src="<?= BASE_URL ?>js/bootstrap.min.js"></script>
</body>
</html>