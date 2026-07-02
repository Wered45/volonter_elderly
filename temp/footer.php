
<div class="footer mt-5">
<div class="container">
    <div class="row gy-4">
      <div class="col-md-4 text-light"><h5><i class="fas fa-hands-helping me-2"></i>Забота рядом</h5><p class="small">Благотворительный проект помощи пожилым людям в Ростове.</p></div>
      <div class="col-md-4 text-light"><h6>Разделы</h6><ul class="list-unstyled"><li><a href="#howitworks" class="text-light">Как это работает</a></li><li><a href="#services" class="text-light">Услуги</a></li><li><a href="#stories" class="text-light">Истории</a></li><li><a href="#reviews" class="text-light">Отзывы</a></li></ul></div>
      <div class="col-md-4 text-light"><h6>Контакты</h6><p><i class="fas fa-phone me-2"></i>+7 (495) 123-45-67<br><i class="fas fa-envelope me-2"></i>help@zabotaryadom.ru</p></div>
    </div>
    <hr class="opacity-25">
    <div class="text-center small text-light">&copy; 2026 «Забота рядом». Вместе мы сила.</div>
  </div>
</div>


<!-- Modal -->
<div class="modal fade" id="comit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Оставить коментарий</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="post" action="/action/add_comit.php">
          <input type="hidden" name="id_reques" id="id_reques">
          <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Введите коментарий</label>
            <textarea name="comment" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"></textarea>
            <!--<input type="text" name="comment" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">-->
          </div>
          <select class="form-select mb-3" name="rating" aria-label="Default select example">
            <option selected>Поставить оченку</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
          </select>
          <button type="submit" name="comit" class="btn btn-success">Оставить</button>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>

<div class="modal" id="podrobno_volonter" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Подробнее</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id='body_content_detail'>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="update_catigore" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Изменить категорию</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="post" action="/action/update_catigore.php">
          <input type="hidden" name="id_categor" id="id_categor">
          <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Введите название категории</label>
            <input type="text" name="name_categor" class="form-control" id="name_categor" aria-describedby="emailHelp">
          </div>
          <button type="submit" name="update" class="btn btn-success">Изменить</button>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="pricena_elderly" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Причина отказа</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="post" action="/action/reason_cancellation.php">
          <input type="hidden" name="id_reques" id="otmena_requests">
          <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Описать причина отказа</label>
            <input type="text" name="reason_cancellation" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
          </div>
          <button type="submit" name="otmena" class="btn btn-danger">Отправить</button>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>

<div class="modal" id="otmena" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Причина отмены</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id='otmenaBody'>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="verif_otmena" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Отмена в вирификации</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="post" action="/action/verif_volonter.php">
          <input type="hidden" name="id_volunteer" id="verif_volonter">
          <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Описать причину отзака в вирификации</label>
            <input type="text" name="verif_volonter" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
          </div>
          <button type="submit" name="otmena" class="btn btn-danger">Отправить</button>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="open_finish" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Отчет о выполненой заявки</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="post" action="/action/add_comment_photo.php" enctype="multipart/form-data">
          <input type="hidden" name="id_reques" id="id_reques_open">
          <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">
              Коментарий к заявке
            </label>
            <input type="text" name="report_text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
          </div>
          <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Фото отчет</label>
          <input type="file" name="photos_itog" accept="image/*"  class="form-control" >
          </div>
          <button type="submit" name="coment_pfoto" class="btn btn-success">Отправить</button>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>

<!-- МОДАЛЬНОЕ ОКНО ЧАТА -->
<div class="modal fade" id="chatModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">
          <i class="fas fa-comment-dots me-2"></i>Чат по заявке №<span id="chatRequestId"></span>
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body p-3" style="min-height: 450px;">
        <div id="chatMessages" style="min-height: 350px; max-height: 420px; overflow-y: auto;">
          <div class="text-center text-muted py-5">
            <i class="fas fa-spinner fa-pulse me-1"></i> Загрузка сообщений...
          </div>
        </div>
      </div>
      
      <div class="modal-footer bg-light">
        <div class="input-group w-100">
          <input type="text" class="form-control" id="chatMessageInput" placeholder="Введите сообщение...">
          <button class="btn btn-success" id="chatSendBtn">
            <i class="fas fa-paper-plane me-1"></i> Отправить
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="/js/bootstrap.bundle.min.js"></script>
<script src='/js/jquery-4.0.0.min.js'></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script src="/js/app.js"></script>
<script>
  AOS.init();
</script>
</body>
</html>