<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title>Добавить ребенка</title>
  <link href="<?= BASE_URL ?>css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>css/main.css" rel="stylesheet">
</head>
<body>

  <div class="container mt-5">
    <h2>Добавление новой анкеты</h2>
    <a href="<?= BASE_URL ?>index.php?route=children" class="btn btn-secondary mb-3">← Назад к списку</a>

    <form action="<?= BASE_URL ?>index.php?route=children/add" method="POST" enctype="multipart/form-data">
      
      <div class="mb-3">
        <label>ФИО ребенка *</label>
        <input type="text" name="full_name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Дата рождения *</label>
        <input type="date" name="birth_date" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Биография *</label>
        <textarea name="biography" class="form-control" rows="4" required></textarea>
      </div>

      <div class="mb-3">
        <label>Фотография (файл) *</label>
        <input type="file" name="photo" class="form-control" accept="image/*" required>
      </div>

      <div class="mb-3">
        <label>Страна *</label>
        <select name="country_id" class="form-control" required>
          <option value="">Выберите страну</option>
          <?php foreach ($countries as $country): ?>
            <option value="<?= $country['id'] ?>"><?= htmlspecialchars($country['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Статус *</label>
        <select name="status_id" class="form-control" required>
          <option value="">Выберите статус</option>
          <?php foreach ($statuses as $status): ?>
            <option value="<?= $status['id'] ?>"><?= htmlspecialchars($status['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Формат устройства *</label>
        <select name="format_id" class="form-control" required>
          <option value="">Выберите формат</option>
          <?php foreach ($formats as $format): ?>
            <option value="<?= $format['id'] ?>"><?= htmlspecialchars($format['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Выбрать усыновителя (опционально)</label>
        <select name="adopter_id" class="form-control">
          <option value="">-- Ребенок не забронирован --</option>
          <?php foreach ($users as $user): ?>
            <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['fullname']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <button type="submit" class="btn btn-success">Сохранить анкету</button>
    </form>
  </div>

</body>
</html>