<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Поиск ребенка</title>
  <link href="<?= BASE_URL ?>css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>css/main.css" rel="stylesheet">
</head>
<body>
    <div class="blue-line">
        <div class="container-fluid">
            <div class="row align-item-center text-center">
                <div class="col-4"></div>
                <div class="col-3 fs-3 ps-2 white-text">
                    Найди свое счастье
                </div>
            </div>
        </div>
    </div>

    <div class="main py-5">
        <div class="container text-center">
            <a href="<?= BASE_URL ?>index.php?route=children/add" class="btn btn-success mb-3">Добавить ребенка</a>
            <div class="container text-center mt-3">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Фото</th>
                            <th scope="col">ФИО</th>
                            <th scope="col">Страна</th>
                            <th scope="col">Возраст</th>
                            <th scope="col">Биография</th>
                            <th scope="col">Усыновитель</th>
                            <th scope="col">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($children as $item): ?>
                        <?php   
                            $birth_date = new DateTime($item['birth_date']);
                            $today = new DateTime();
                            $age = $birth_date->diff($today)->y;
                        ?>
                        <tr>
                            <td><img src="<?= BASE_URL . $item['photo'] ?>" style="max-width:100px; height: auto;"></td>
                            <td><?= htmlspecialchars($item['full_name']) ?></td>
                            <td><?= htmlspecialchars($item['country_name']) ?></td>
                            <td><?= $age ?> лет</td>
                            <td><?= htmlspecialchars(mb_substr($item['biography'], 0, 100, 'UTF-8')) ?>...</td>
                            <td><?= !empty($item['adopter_name']) ? htmlspecialchars($item['adopter_name']) : 'Нет' ?></td>
                            <td><a href="<?= BASE_URL ?>index.php?route=children/<?= $item['id'] ?>/edit" class="btn btn-warning btn-sm">Редактировать</a>
                            <a href="<?= BASE_URL ?>index.php?route=children/<?= $item['id'] ?>/delete" class="btn btn-danger btn-sm" 
                            onclick="return confirm('Вы уверены, что хотите удалить анкету этого ребенка?');">Удалить</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row" style="padding-bottom: 150px;"></div>

    <div class="blue-line" style="background-color: rgb(31, 54, 132)">
        <div class="row align-items-center" style="padding-top: 30px;">
            <div class="col-2 text-end">
                <img src="<?= BASE_URL ?>inc/image/Minzdrav.jpg">
            </div>
            <div class="col-3 text-start fs-6 ps-2" style="max-width: 300px;">МИНИСТЕРСТВО ПРОСВЕЩЕНИЯ РОССИЙСКОЙ ФЕДЕРАЦИИ</div>
            <div class="col-7 text-end fs-6">Вопросы по технической поддержке</div>
        </div>
    </div>

  <script src="<?= BASE_URL ?>js/bootstrap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>