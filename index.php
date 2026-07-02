<?php
include 'temp/head.php';

$sql_categories = 'select * from categories limit 4';
$categories = $conect->query($sql_categories);
$sql_reviews = 'select users.full_name, reviews.comment, reviews.rating, elderly.age  from reviews
join users on reviews.id_user_from = users.id_user
join elderly on users.id_user = elderly.id_user
group by users.full_name
 limit 3';
$reviews = $conect->query($sql_reviews);
?>
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/f.jpg" class="d-block w-100" alt="Помощь продуктами">
      <div class="carousel-caption d-none d-md-block">
        <h3>Помощь рядом в любой момент</h3>
        <p>Доставим продукты, лекарства, предметы первой необходимости</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="img/i.png" class="d-block w-100" alt="Уборка квартиры">
      <div class="carousel-caption d-none d-md-block">
        <h3>Чистота и забота в каждом деле</h3>
        <p>Уборка квартиры, сопровождение к врачу, помощь с документами</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="img/foto3.png" class="d-block w-100" alt="Волонтеры">
      <div class="carousel-caption d-none d-md-block">
        <h3>Обученные волонтеры Ростова</h3>
        <p>Бесплатная помощь ростовчанам старше 65 лет в трудной ситуации</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Предыдущий</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Следующий</span>
  </button>
</div>


<!-- Блок с описанием-->
<section class="py-5 bg-white">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <span class="hero-badge mb-2"><i class="fas fa-heart me-1"></i> Миссия</span>
        <h2 class="display-6 fw-bold mb-3">Обученные волонтеры бесплатно помогут ростовчанам <span class="text-success">старше 65 лет</span></h2>
        <p class="lead">Мы поддерживаем тех, кто оказался в трудной жизненной ситуации. Наши волонтеры проходят инструктаж и строго соблюдают меры безопасности.</p>
        <div class="row mt-4">
          <div class="col-md-6 mb-3">
            <div class="d-flex gap-2"><i class="fas fa-check-circle text-success fs-4"></i> <span>Доставим продукты, лекарства, предметы первой необходимости</span></div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="d-flex gap-2"><i class="fas fa-check-circle text-success fs-4"></i> <span>Проведём уборку квартиры и сопроводим в соцучреждения</span></div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="d-flex gap-2"><i class="fas fa-receipt text-success fs-4"></i> <span>Предоставляем чеки о покупках (полная прозрачность)</span></div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="d-flex gap-2"><i class="fas fa-head-side-mask text-success fs-4"></i> <span>Используем средства индивидуальной защиты</span></div>
          </div>
        </div>
        <div class="mt-3">
          <a href="auto.php" class="btn btn-success-custom rounded-pill text-light px-4 py-2 me-2"><i class="fas fa-hands"></i> Оставить заявку</a>
          
        </div>
      </div>
      <div class="col-lg-5">
<div class="bg-soft-main p-4 rounded-4 shadow-sm text-center">
  <img src="img/foto1.png" class="img-fluid rounded-4 mb-3" alt="Волонтёр помогает пожилому человеку">
  <p class="fst-italic mt-2 small">«Когда помогаешь другим — чувствуешь, что живёшь не зря»</p>
  <hr>
  <i class="fas fa-quote-left text-main me-1"></i> <strong>Наталья, волонтёр «Заботы рядом»</strong>
</div>

      </div>
    </div>
  </div>
</section>

<!-- Блок с иконками -->
<section id="services" class="py-5 bg-soft-green">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title text-center d-inline-block" style="border-bottom: none;">Наши основные услуги</h2>
      <p class="text-muted">Просто выберите то, что нужно — волонтер придет на помощь</p>
    </div>
    <div class="row g-4">
          <div class="row g-4">
        <?php while($row = $categories->fetch_assoc()){?>
      <div class="col-md-6 col-lg-3">
        <div class="card-service">
          <div class="icon-circle mx-auto"><i class="bi <?=$row['img']?>"></i></div>
          <h5><?=$row['name_categor']?></h5>
          <p class="small text-muted"><?=$row['opic']?></p>
        </div>
      </div>
      <?php }?>
    </div>
    </div>
  </div>
</section>

<!-- Блок "Как это работает" -->
<section id="howitworks" class="py-5 bg-white">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title d-inline-block text-center" style="border-bottom: none;">Как это работает</h2>
      <p class="text-muted">Всего 4 шага, и помощь уже в пути</p>
    </div>
    <div class="row g-4 text-center">
      <div class="col-md-3">
        <div class="p-3"><span class="badge bg-success rounded-circle p-3 fs-5 me-2">1</span>
          <h5 class="mt-3">Создайте заявку</h5>
          <p class="small">Укажите адрес, время и что нужно сделать. Приложите фото, если требуется.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="p-3"><span class="badge bg-success rounded-circle p-3 fs-5 me-2">2</span>
          <h5 class="mt-3">Координатор назначит волонтера</h5>
          <p class="small">Подберем помощника по навыкам и району проживания.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="p-3"><span class="badge bg-success rounded-circle p-3 fs-5 me-2">3</span>
          <h5 class="mt-3">Выполнение и отчет</h5>
          <p class="small">Волонтер сделает дело, пришлет фотоотчет и чек.</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="p-3"><span class="badge bg-success rounded-circle p-3 fs-5 me-2">4</span>
          <h5 class="mt-3">Оцените помощь</h5>
          <p class="small">Подтвердите выполнение, поставьте оценку — это мотивирует волонтеров.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Истории успеха (Было/Стало)  -->
<section id="stories" class="py-5 bg-soft-green">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="section-title d-inline-block">Истории успеха</h2>
      <p class="text-muted">Реальные результаты помощи</p>
    </div>
    <div class="row g-4">
      <!-- 1 -->
      <div class="col-md-6 col-lg-4">
        <div class="success-card h-100">
          <div class="before-after d-flex gap-2 p-2 bg-light">
            <img src="img/foto2.jpg" class="img-fluid rounded w-50" alt="пустой холодильник">
            <img src="img/foto2.png" class="img-fluid rounded w-50" alt="полный холодильник">
          </div>
          <div class="p-3">
            <h6>Доставка продуктов пенсионеркам, март 2026</h6>
            <p class="small text-muted">Быстро, с чеками и теплыми словами. Бабушки накормлены.</p>
          </div>
        </div>
      </div>
      <!-- 2 -->
      <div class="col-md-6 col-lg-4">
        <div class="success-card h-100">
          <div class="before-after d-flex gap-2 p-2 bg-light">
            <img src="img/foto5.jpg" class="img-fluid rounded w-50" alt="грязная кухня">
            <img src="img/f1.png" class="img-fluid rounded w-50" alt="чистая кухня">
          </div>
          <div class="p-3">
            <h6>Уборка квартир, февраль 2026</h6>
            <p class="small text-muted">Волонтеры убрали в комнатах полы, протерли пыль — пожилые люди счастливы.</p>
          </div>
        </div>
      </div>
      <!-- 3 -->
      <div class="col-md-6 col-lg-4">
        <div class="success-card h-100">
          <div class="before-after d-flex gap-2 p-2 bg-light">
            <img src="img/3f.png" class="img-fluid rounded w-50" alt="рецепт">
            <img src="img/ff.png" class="img-fluid rounded w-50" alt="лекарства">
          </div>
          <div class="p-3">
            <h6>Срочная доставка лекарств</h6>
            <p class="small text-muted">Волонтер привез жизненно важные препараты за 40 минут.</p>
          </div>
        </div>
      </div>
  
    </div>
    <div class="text-center mt-4"><a href="#" class="text-success fw-bold">Смотреть все истории →</a></div>
  </div>
</section>

<!-- Блок "Отзывы" — последние отзывы пожилых о волонтерах -->
<section id="reviews" class="py-5 bg-white" data-aos="fade-up" data-aos-delay="400">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title d-inline-block">Отзывы благополучателей</h2>
      <p class="text-muted">Пожилые люди делятся впечатлениями о помощи волонтеров</p>
    </div>
    <div class="row g-4">
        <?php while($row = $reviews->fetch_assoc()){?>
      <div class="col-md-6 col-lg-4">
        <div class="testimonial-card">
          <div class="rating mb-2"
          
          >
          <?php for($i=0;$i<=$row['rating'];$i++){ ?>
            <i class="fas fa-star"></i>
            <?php }?>
          </div>
          <p class="fst-italic"><?=$row['comment']?></p>
          <div class="d-flex align-items-center mt-3"><i class="fas fa-user-circle fs-3 me-2 text-secondary"></i><strong><?=$row['full_name']?>, <?=$row['age']?> года</strong></div>
        </div>
      </div>
      <?php }?>
    </div>
  </div>
</section>


<!-- Блок "Контакты" + соцсети -->
<section id="contacts" class="py-5 bg-soft-green">
  <div class="container">
    <div class="row justify-content-between align-items-center">
      <div class="col-lg-5 mb-4 mb-lg-0">
        <h3 class="fw-bold">Свяжитесь с нами</h3>
        <p>Остались вопросы? Мы всегда на связи. Офис в Ростове на Дону и горячая линия для пенсионеров.</p>
        <div class="mt-4">
          <div class="d-flex mb-3"><i class="fas fa-map-marker-alt contact-icon"></i> <div><strong>Центральный офис</strong><br>г. Ростов-на-Дону, ул. Добровольческая, д. 12, стр. 1</div></div>
          <div class="d-flex mb-3"><i class="fas fa-phone-alt contact-icon"></i> <div><strong>Телефон горячей линии</strong><br>+7 (863) 123-45-67 (ежедневно 9:00–21:00)</div></div>
          <div class="d-flex mb-3"><i class="fas fa-envelope contact-icon"></i> <div><strong>Email</strong><br>help@zabotaryadom.ru</div></div>
          <div class="d-flex gap-3 mt-3">
            <a href="#" class="text-success fs-2"><i class="fab fa-vk"></i></a>
            <a href="#" class="text-success fs-2"><i class="fab fa-telegram"></i></a>
            <a href="#" class="text-success fs-2"><i class="fab fa-odnoklassniki"></i></a>
          </div>
        </div>
      </div>
      
      <!-- КАРТА -->
      <div class="col-lg-6">
        <div class="bg-white p-2 rounded-4 shadow overflow-hidden" style="height: 350px;">
          <iframe 
            src="https://yandex.ru/map-widget/v1/?ll=39.723339%2C47.227151&z=16&pt=39.723339,47.227151,flag&what=map-marker&mode=search&text=Ростов-на-Дону%20Добровольческая%2012" 
            width="100%" 
            height="100%" 
            frameborder="0"
            allowfullscreen="true"
            style="border:0; border-radius: 2px;">
          </iframe>
        </div>
        <p class="small text-muted mt-2 text-center">
          <i class="fas fa-location-dot text-success me-1"></i> г. Ростов-на-Дону, ул. Добровольческая, 12
        </p>
      </div>
    </div>
  </div>
</section>
<?php
include 'temp/footer.php';
?>
