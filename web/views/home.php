<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Усыновление в РФ</title>
  <!-- ВОТ ТЕПЕРЬ ТУТ BASE_URL -->
  <link href="<?= BASE_URL ?>css/bootstrap.min.css" rel="stylesheet"> 
  <link href="<?= BASE_URL ?>css/main.css" rel="stylesheet">
</head>
<body>

  <div class="blue-line">
    <div class = "container-fluid">
      <div class="row align-items-center">
        <div class="col-1"> </div>
        <div class="col-3 fs-6 ps-2" style="max-width: 250px;">
          УСЫНОВЛЕНИЕ В РОССИЙСКОЙ ФЕДЕРАЦИИ
        </div>
        <div class="col-1"> </div>
        <div class="col-auto fs-6 ps-0 hover-primary me-3">
          Банк данных
        </div>
        <div class="col-auto fs-6 ps-0">
          <div class="dropdown">
            <span class="dropdown-toggle custom-dropdown hover-primary me-3" data-bs-toggle="dropdown" aria-expanded="false">
              Приемным родителям
            </span>
            <ul class="dropdown-menu" style="width: 300px;">
              <li><a class="dropdown-item hover-primary text-wrap" href="#">Куда обратиться усыновителю</a></li>
              <li><a class="dropdown-item hover-primary text-wrap" href="#">Запись на прием</a></li> 
              <li><a class="dropdown-item hover-primary text-wrap" href="#">Часто задаваемые вопросы</a></li>
              <li><a class="dropdown-item hover-primary text-wrap" href="#">Образцы заявлений и анкет</a></li>
              <li><a class="dropdown-item hover-primary text-wrap" href="#">Формы семейного устройства</a></li>
            </ul>
          </div>
        </div>
        <div class="col-auto fs-6 ps-0">
          <div class="dropdown">
            <span class="dropdown-toggle custom-dropdown hover-primary me-3" data-bs-toggle="dropdown" aria-expanded="false">
              Законодательство
            </span>
            <ul class="dropdown-menu" style="width: 300px;">
              <li><a class="dropdown-item hover-primary text-wrap" href="#">Федеральные законы</a></li>
              <li><a class="dropdown-item hover-primary text-wrap" href="#">Кодексы</a></li>
              <li><a class="dropdown-item hover-primary text-wrap" href="#">Указы Президента Российской Федерации</a></li>
              <li><a class="dropdown-item hover-primary text-wrap" href="#">Постановления Правительства Российской Федерации</a></li>
              <li><a class="dropdown-item hover-primary text-wrap" href="#">Приказы Министерства</a></li>
            </ul>
          </div>
        </div>
        <div class="col-auto fs-6 ps-0 hover-primary me-3">
          Контакты
        </div>
        <div class="col-2 fs-6 ps-0 text-center">
          <button type="button" class="btn btn-light custom-appoint">Запись на прием</button>
        </div>
      </div>
    </div>
  </div>

  <div class="row align-items-center" style="margin-top: 30px;">
    <div class="col-4">
    <h1 class="display-1 blue-text fw-bolder text-end" style="font-size: 6rem;padding-top: 75px;padding-right: 20px;">30 391</h1>
    <h3 class="orange-text text-center display-4 fw-semibold" style="padding-left: 150px;">ждут семью</h3>
    </div>
    <div class="col-1 text-start">
      <h3 class="display-4 fw-semibold blue-text">детей</h3>
    </div>
    <div class="col-7 text-center">
      <img src="<?= BASE_URL ?>inc/image/Аист.png" class="w-50 h-25">
    </div>
  </div>

  <div class="row" style="padding-bottom: 150px;"></div>

  <div class="container">
    <div class="row">
    <div class="col-4">
      <div class="card custom-card" style="width: 25rem; background-color: #f7f7f7; height: 27rem; border-radius: 20px;">
        <div class="card-body text-center">
          <h4 class="card-title grey-text fs-3 fw-bolder">КУДА ОБРАТИТЬСЯ УСЫНОВИТЕЛЮ</h4>
           <img src="<?= BASE_URL ?>inc/image/ForFirstCard.png" class="card-img-custom">
           <a href="#" class="btn custom-more" style="padding-top: 8px;">УЗНАТЬ ></a>
        </div>
      </div>
    </div>

    <div class="col-4">
      <div class="card custom-card" style="width: 25rem; background-color: #f7f7f7; height: 27rem; border-radius: 20px;">
        <div class="card-body text-center">
          <h4 class="card-title grey-text fs-3 fw-bolder">БАНК ДАННЫХ</h4>
           <img src="<?= BASE_URL ?>inc/image/ForSecondCard.png" class="card-img-custom">
           <!-- ВАЖНО: так как .htaccess выключен, ссылку делаем через index.php -->
           <a href="<?= BASE_URL ?>index.php?route=children" class="btn custom-more" style="padding-top: 8px;">ПЕРЕЙТИ ></a>
        </div>
      </div>
    </div>

    <div class="col-4">
      <div class="card custom-card" style="width: 25rem; background-color: #f7f7f7; height: 27rem; border-radius: 20px;">
        <div class="card-body text-center">
          <h4 class="card-title grey-text fs-3 fw-bolder">ЗАПИСЬ НА ПРИЕМ</h4>
           <img src="<?= BASE_URL ?>inc/image/Third.jpg" class="card-img-custom">
           <a href="#" class="btn custom-more" style="padding-top: 8px;">ЗАПИСАТЬСЯ ></a>
        </div>
      </div>
    </div>
  </div>
  </div>

  <div class="row" style="padding-top: 100px;">
    <div class="col-1 text-end fw-bold black-text" style="font-size: 100px;padding-left: 100px;">
      <h2>АНКЕТЫ</h2>
    </div>
    <div class="col-8"></div>
    <div class="col-3 text-center fw-bold black-text" style="padding-top: 20px;">
      <a href="<?= BASE_URL ?>index.php?route=children" style="text-decoration: underline;color: #000000;">ВСЕ АНКЕТЫ</a> 
    </div>
  </div>
  <div class="row" style="padding-top: 80px;">

    <div id="carouselExampleCaptions" class="carousel carousel-dark slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    
    <div class="carousel-item active" style="padding-left: 130px">
      <div class="row align-items-start">
        <img src="<?= BASE_URL ?>inc/image/МКН.jpg" class="d-block w-25 h-25">
        <div class="col ms-4 d-flex flex-column">
        <h5>Мария, 15 лет</h5>
        <p>Добрая, отзывчивая, спокойная, любит общение, хорошо ладит со сверстниками</p>
      </div>
      </div>
    </div>

    <div class="carousel-item" style="padding-left: 130px">
      <div class="row align-items-start">
        <img src="<?= BASE_URL ?>inc/image/ВРА.jpg" class="d-block w-25 h-25">
          <div class="col d-block ms-4 d-flex flex-column">
          <h5>Виктория, 17 лет</h5>
          <p>Общительная, доброжелательная, отзывчивая</p>
        </div>
        </div>
    </div>

    <div class="carousel-item" style="padding-left: 130px">
        <div class="row align-items-start">
          <img src="<?= BASE_URL ?>inc/image/ЯКА.jpg" class="d-block w-25 h-25">
        <div class="col d-block ms-4 d-flex flex-column">
        <h5>Ярослав, 17 лет</h5>
        <p>Доброжелательный, трудолюбивый, общительный, отзывчивый</p>
      </div>
      </div>
    </div>

  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
</div>

<div class="row" style="padding-bottom: 150px;"></div>

<div class="blue-line" style="background-color: rgb(31, 54, 132)">
  <div class="row align-items-center"style="padding-top: 30px;">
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