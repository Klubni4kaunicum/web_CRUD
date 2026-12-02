<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Страны</title>
  <link href="<?= BASE_URL ?>css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container mt-5">
    <h2>Управление странами</h2>
    <a href="<?= BASE_URL ?>index.php?route=children" class="btn btn-secondary mb-3">← К детям</a>
    <a href="<?= BASE_URL ?>index.php?route=countries/add" class="btn btn-success mb-3">Добавить страну</a>

    <table class="table table-bordered table-striped w-50">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Название</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($countries as $country): ?>
          <tr>
            <td><?= $country['id'] ?></td>
            <td><?= htmlspecialchars($country['name']) ?></td>
            <td>
              <a href="<?= BASE_URL ?>index.php?route=countries/<?= $country['id'] ?>/edit" class="btn btn-warning btn-sm">Редактировать</a>
              <a href="<?= BASE_URL ?>index.php?route=countries/<?= $country['id'] ?>/delete" class="btn btn-danger btn-sm" onclick="return confirm('Удалить страну?');">Удалить</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>