<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Редактировать ребенка</title>
  <link href="<?= BASE_URL ?>css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>css/main.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-5">
    <h2>Редактирование анкеты: <?= htmlspecialchars($child['full_name']) ?></h2>
    <a href="<?= BASE_URL ?>index.php?route=children" class="btn btn-secondary mb-3">← Назад к списку</a>

    <form action="<?= BASE_URL ?>index.php?route=children/<?= $child['id'] ?>/edit" method="POST" enctype="multipart/form-data">
      
      <div class="mb-3">
        <label>ФИО ребенка *</label>
        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($child['full_name']) ?>" required>
      </div>

      <div class="mb-3">
        <label>Дата рождения *</label>
        <input type="date" name="birth_date" class="form-control" value="<?= $child['birth_date'] ?>" required>
      </div>

      <div class="mb-3">
        <label>Биография *</label>
        <textarea name="biography" class="form-control" rows="4" required><?= htmlspecialchars($child['biography']) ?></textarea>
      </div>

      <div class="mb-3">
        <label>Текущее фото:</label><br>
        <img src="<?= BASE_URL . $child['photo'] ?>" style="max-width: 150px; border-radius: 5px;" class="mb-2">
        <br>
        <label>Заменить фотографию (если не выбрать, останется текущая):</label>
        <input type="file" name="photo" class="form-control" accept="image/*">
      </div>

      <div class="mb-3">
        <label>Страна *</label>
        <select name="country_id" class="form-control" required>
          <option value="">Выберите страну</option>
          <?php foreach ($countries as $country): ?>
            <option value="<?= $country['id'] ?>" <?= ($country['id'] == $child['country_id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($country['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Статус *</label>
        <select name="status_id" class="form-control" required>
          <option value="">Выберите статус</option>
          <?php foreach ($statuses as $status): ?>
            <option value="<?= $status['id'] ?>" <?= ($status['id'] == $child['status_id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($status['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Формат устройства *</label>
        <select name="format_id" class="form-control" required>
          <option value="">Выберите формат</option>
          <?php foreach ($formats as $format): ?>
            <option value="<?= $format['id'] ?>" <?= ($format['id'] == $child['format_id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($format['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Усыновитель</label>
        <select name="adopter_id" class="form-control">
          <option value="">Ребенок не забронирован</option>
          <?php foreach ($users as $user): ?>
            <option value="<?= $user['id'] ?>" <?= ($user['id'] == $child['adopter_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($user['fullname']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <button type="submit" class="btn btn-primary">Сохранить изменения</button>
    </form>
  </div>

</body>
</html>