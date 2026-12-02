<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Добавить пользователя</title>
  <link href="<?= BASE_URL ?>css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-5">
    <h2>Добавление нового пользователя</h2>
    <a href="<?= BASE_URL ?>index.php?route=users" class="btn btn-secondary mb-3">← Назад к списку</a>

    <form action="<?= BASE_URL ?>index.php?route=users/add" method="POST">
      
      <div class="mb-3">
        <label>Email *</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>ФИО *</label>
        <input type="text" name="fullname" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Дата рождения *</label>
        <input type="date" name="birth_date" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Адрес</label>
        <input type="text" name="address" class="form-control">
      </div>

      <div class="mb-3">
        <label>Пароль *</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-success">Сохранить</button>
    </form>
  </div>

</body>
</html>