<?php
include '../temp/head.php';
if($_SESSION['id_role'] != 1){
    header('Location: /auto.php');
    exit;
}

$sql_categories = 'select * from categories';
$categories = $conect->query($sql_categories);

$sql_elderly = 'select * from elderly where id_user ='.$_SESSION['id_user'];
$elderly = $conect->query($sql_elderly)->fetch_assoc();

if (isset($_POST['orders'])) {
  $id_categor = $_POST['id_categor'];
  $id_elderly = $_POST['id_elderly'];
  $description = $_POST['description'];
  $address = $_POST['address'];
  $preferred_time = $_POST['preferred_time'];
  $contact_phone = $_POST['contact_phone'];
  $entrance = $_POST['entrance'];
  $floor = $_POST['floor'];
  $intercom = $_POST['intercom'];
  $target_dir = '/uploads/';
  if(!file_exists($_SERVER['DOCUMENT_ROOT'].$target_dir)){
    mkdir($_SERVER['DOCUMENT_ROOT'].$target_dir, 0777, true);
  }
  $photo_path = $_FILES['photo_path'];
  $filename = '';

  if($photo_path['name'] != ''){
    $filename = $target_dir.time().'_'.basename($photo_path['name']);
    $imageFileType = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'png', 'webp', 'jpeg', 'gif'];
    if(in_array($imageFileType, $allowed_types)){
      if($photo_path['size'] <= 20 * 1024 * 1024){
        if(move_uploaded_file($photo_path['tmp_name'], $_SERVER['DOCUMENT_ROOT'].$filename)){

        }else{
          echo '<p class ="alert alert-danger">Ошибка загрузки изображения!</p>';
        }
      }
    }else{
                echo '<p class ="alert alert-danger">Размер изображения превышает 2 Мб!</p>';

    }
  }
  
   $sql = 'insert into requests (id_categor, id_elderly, description, address, preferred_time, contact_phone, entrance, floor, intercom, photos) 
          values ("'.$id_categor.'", "'.$id_elderly.'", "'.$description.'", "'.$address.'", "'.$preferred_time.'", "'.$contact_phone.'", "'.$entrance.'", "'.$floor.'", "'.$intercom.'", "'.$filename.'")';
      
          
          $conect->query($sql);

push_notifications_cordinator($conect->insert_id,1);

$_SESSION['request_suc'] = 1;

          header('Location: /elderly/submit_application.php');
          exit;
}

if(isset($_SESSION['request_suc']) && $_SESSION['request_suc'] == 1){
  echo '<p class="alert alert-success" role="alert">Заявка успешна создана!</p>';
  unset($_SESSION['request_suc']);
}

?>

<section class="py-5 bg-soft-green" style="min-height: 80vh; display: flex; align-items: center;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10 col-lg-8 col-xl-7">
        <div class="form-card">
          <div class="form-header">
            <i class="fas fa-hands-helping fa-2x mb-2"></i>
            <h2>Новая заявка на помощь</h2>
            <p>Заполните форму — координатор назначит волонтёра</p>
          </div>
          
          <div class="form-body">
            <form method="POST" enctype="multipart/form-data">
              <!-- Категория помощи -->
              <div class="mb-3">
                <label for="category" class="form-label">
                  <i class="fas fa-tag text-success me-2"></i>Категория помощи <span class="required-star">*</span>
                </label>
                <select class="form-select" name="id_categor" required>
                  <option value="" disabled selected>Выберите категорию</option>
                 <?php while($row = $categories->fetch_assoc()){?>
                  <option value="<?=$row['id_categor']?>"><?=$row['name_categor']?></option>
                  <?php }?>
                </select>
              </div>
              
              <!-- Описание задачи -->
              <div class="mb-3">
                <label for="description" class="form-label">
                  <i class="fas fa-align-left text-success me-2"></i>Что нужно сделать? <span class="required-star">*</span>
                </label>
                <textarea class="form-control" id="description" name="description" rows="3" required placeholder="Опишите, какая помощь требуется. Например: купить продукты (хлеб, молоко, масло), сходить в аптеку..."></textarea>
                <small class="text-muted">Подробно опишите задачу, чтобы волонтёру было понятно</small>
              </div>
              
              <!-- Адрес -->
              <div class="mb-3">
                <label for="address" class="form-label">
                  <i class="fas fa-map-marker-alt text-success me-2"></i>Адрес <span class="required-star">*</span>
                </label>
                <input type="text" class="form-control" id="address" name="address" required placeholder="г. Ростов-на-Дону, ул. Пушкина, д. 10, кв. 5">
              </div>
              
              <!-- Подъезд/этаж/домофон -->
              <div class="row g-2 mb-3">
                <div class="col-4">
                  <label for="entrance" class="form-label small">Подъезд</label>
                  <input type="text" class="form-control" id="entrance" name="entrance" placeholder="№">
                </div>
                <div class="col-4">
                  <label for="floor" class="form-label small">Этаж</label>
                  <input type="text" class="form-control" id="floor" name="floor" placeholder="№">
                </div>
                <div class="col-4">
                  <label for="intercom" class="form-label small">Домофон</label>
                  <input type="text" class="form-control" id="intercom" name="intercom" placeholder="код">
                </div>
              </div>
              
              <!-- Удобное время -->
              <div class="mb-3">
                <div class="col-4">
                  <label for="intercom" class="form-label small">Выбрать дату время</label>
                  <input type="datetime-local" class="form-control" name="preferred_time" placeholder="код">
                </div>
              </div>
              
              <!-- Контактный телефон -->
              <div class="mb-3">
                <label for="phone" class="form-label">
                  <i class="fas fa-phone text-success me-2"></i>Контактный телефон <span class="required-star">*</span>
                </label>
                <input type="tel" class="form-control" name="contact_phone" required placeholder="8(XXX)XXX-XX-XX">
                <small class="text-muted">По этому номеру с вами свяжется волонтёр</small>
              </div>
              
              <!-- Прикрепить фото -->
              <div class="mb-3">
                <label for="photos" class="form-label">
                  <i class="fas fa-camera text-success me-2"></i>Фото (при необходимости)
                </label>
                <input type="file" class="form-control" name="photo_path" accept="image/*">
                <small class="text-muted">Можно прикрепить рецепт, список продуктов или фотографию проблемы</small>
                <div id="photo_preview" class="photo-preview"></div>
              </div>
              
              <hr class="my-4">
              <input type="hidden" name="id_elderly" value="<?=$elderly['id_elderly']?>">
              <!-- Кнопка отправки -->
              <button type="submit" name="orders" class="text-light btn btn-submit">
                <i class="fas fa-paper-plane me-2"></i>Создать заявку
              </button>
              </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
include '../temp/footer.php';
?>