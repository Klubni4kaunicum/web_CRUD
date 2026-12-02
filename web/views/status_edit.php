<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Редактировать статус</title><link href="<?= BASE_URL ?>css/bootstrap.min.css" rel="stylesheet"></head>
<body>
  <div class="container mt-5">
    <h2>Редактирование: <?= htmlspecialchars($status['name']) ?></h2>
    <a href="<?= BASE_URL ?>index.php?route=statuses" class="btn btn-secondary mb-3">← Назад</a>
    <form action="<?= BASE_URL ?>index.php?route=statuses/<?= $status['id'] ?>/edit" method="POST">
      <div class="mb-3"><label>Название *</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($status['name']) ?>" required></div>
      <button type="submit" class="btn btn-primary">Сохранить</button>
    </form>
  </div>
</body></html>