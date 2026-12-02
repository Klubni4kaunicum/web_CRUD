<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Редактировать пользователя</title>
  <link href="<?= BASE_URL ?>css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-5">
    <h2>Редактирование пользователя: <?= htmlspecialchars($user['fullname']) ?></h2>
    <a href="<?= BASE_URL ?>index.php?route=users" class="btn btn-secondary mb-3">← Назад к списку</a>

    <form action="<?= BASE_URL ?>index.php?route=users/<?= $user['id'] ?>/edit" method="POST">
      
      <div class="mb-3">
        <label>Email *</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
      </div>

      <div class="mb-3">
        <label>ФИО *</label>
        <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($user['fullname']) ?>" required>
      </div>

      <div class="mb-3">
        <label>Дата рождения *</label>
        <input type="date" name="birth_date" class="form-control" value="<?= $user['birth_date'] ?>" required>
      </div>

      <div class="mb-3">
        <label>Адрес</label>
        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
      </div>

      <div class="mb-3">
        <label>Новый пароль (оставьте пустым, чтобы не менять)</label>
        <input type="password" name="password" class="form-control">
      </div>

      <button type="submit" class="btn btn-primary">Сохранить изменения</button>
    </form>
  </div>

</body>
</html>