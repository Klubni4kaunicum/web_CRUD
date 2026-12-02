<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Редактировать формат</title><link href="<?= BASE_URL ?>css/bootstrap.min.css" rel="stylesheet"></head>
<body>
  <div class="container mt-5">
    <h2>Редактирование: <?= htmlspecialchars($format['name']) ?></h2>
    <a href="<?= BASE_URL ?>index.php?route=formats" class="btn btn-secondary mb-3">← Назад</a>
    <form action="<?= BASE_URL ?>index.php?route=formats/<?= $format['id'] ?>/edit" method="POST">
      <div class="mb-3"><label>Название *</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($format['name']) ?>" required></div>
      <button type="submit" class="btn btn-primary">Сохранить изменения</button>
    </form>
  </div>
</body></html>