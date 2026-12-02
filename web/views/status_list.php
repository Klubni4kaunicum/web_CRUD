<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Статусы</title><link href="<?= BASE_URL ?>css/bootstrap.min.css" rel="stylesheet"></head>
<body>
  <div class="container mt-5">
    <h2>Управление статусами</h2>
    <a href="<?= BASE_URL ?>index.php?route=children" class="btn btn-secondary mb-3">← К детям</a>
    <a href="<?= BASE_URL ?>index.php?route=statuses/add" class="btn btn-success mb-3">Добавить статус</a>
    <table class="table table-bordered w-50">
      <thead class="table-dark"><tr><th>ID</th><th>Название</th><th>Действия</th></tr></thead>
      <tbody>
        <?php foreach ($statuses as $status): ?>
          <tr>
            <td><?= $status['id'] ?></td>
            <td><?= htmlspecialchars($status['name']) ?></td>
            <td>
              <a href="<?= BASE_URL ?>index.php?route=statuses/<?= $status['id'] ?>/edit" class="btn btn-warning btn-sm">Редактировать</a>
              <a href="<?= BASE_URL ?>index.php?route=statuses/<?= $status['id'] ?>/delete" class="btn btn-danger btn-sm" onclick="return confirm('Удалить?');">Удалить</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body></html>