<!doctype html>
<html lang="ru">
<head><meta charset="utf-8"><title>Добавить формат</title><link href="<?= BASE_URL ?>css/bootstrap.min.css" rel="stylesheet"></head>
<body>
  <div class="container mt-5">
    <h2>Добавление формата</h2>
    <a href="<?= BASE_URL ?>index.php?route=formats" class="btn btn-secondary mb-3">← Назад</a>
    <form action="<?= BASE_URL ?>index.php?route=formats/add" method="POST">
      <div class="mb-3"><label>Название *</label><input type="text" name="name" class="form-control" required></div>
      <button type="submit" class="btn btn-success">Сохранить</button>
    </form>
  </div>
</body></html>