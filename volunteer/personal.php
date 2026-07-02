<?php
include '../temp/head.php';

if($_SESSION['id_role'] != 2){
    header('Location: /auto.php');
    exit;
}

if(isset($_POST['change_avatar_btn']) && isset($_FILES['avatar'])){
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $max_size = 5 * 1024 * 1024;
    
    $file = $_FILES['avatar'];
    $error = null;
    
    if($file['error'] !== UPLOAD_ERR_OK){
        $error = 'Ошибка загрузки файла';
    } elseif($file['size'] > $max_size){
        $error = 'Файл слишком большой (макс. 5MB)';
    } else {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if(!in_array($mime, $allowed_types) || !in_array($ext, $allowed_ext)){
            $error = 'Недопустимый формат изображения';
        } elseif(!getimagesize($file['tmp_name'])){
            $error = 'Файл не является изображением';
        } else {
            $user_id = $_SESSION['user_id'] ?? time();
            $filename = 'avatar_' . $user_id . '_' . time() . '.' . $ext;
            $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/avatars/';
            
            if(!is_dir($upload_dir)){
                mkdir($upload_dir, 0755, true);
            }
            
            $upload_path = $upload_dir . $filename;
            
            if(move_uploaded_file($file['tmp_name'], $upload_path)){                
                $avatar_path = '/uploads/avatars/' . $filename;

                $sql = 'update volunteer set avatar = "'.$avatar_path.'" where id_user = '.$_SESSION['id_user'];
                $conect->query($sql);
                header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
                exit;
            } else {
                $error = 'Ошибка сохранения файла';
            }
        }
    }
    
    if($error){
        header("Location: " . $_SERVER['PHP_SELF'] . "?error=" . urlencode($error));
        exit;
    }
}

$sql_user = 'select * from volunteer where id_user = '.$_SESSION['id_user'];
$avatar_user = $conect->query($sql_user)->fetch_assoc();
$current_avatar = $avatar_user['avatar'] ?? '/img/avatar.jpg';

$sql_volunteery = 'select * from volunteer
join users on volunteer.id_user = users.id_user
where volunteer.id_user = '.$_SESSION['id_user'];
$volunteery = $conect->query($sql_volunteery)->fetch_array();

if ($volunteery['status_verif'] == "отклонена") {
  echo '<p class ="alert alert-danger text-center">Вы не прошли верификацию!</p>';
  include '../temp/footer.php';
  exit; 
}

if (isset($_POST['update'])) {
    $fio = $_POST['fio'];
    $phone = $_POST['phone'];
    $adres = $_POST['adres'];
    $skills = $_POST['skills'];
    $availability = $_POST['availability'];
    $work_district = $_POST['work_district'];
    $passport_data = $_POST['passport_data'];
    $passport_vudan = $_POST['passport_vudan'];
    if(isset($_POST['status_vol'])){
          $status_vol = 0;

    }else{
          $status_vol = 1;

    }
    
    $passport_data = aes_encrypt($passport_data, $key_passport, $method_shifr);

    $sql_update = 'update volunteer set skills = "'.$skills.'", availability = "'.$availability.'", work_district = "'.$work_district.'", passport_data = "'.$passport_data.'", passport_vudan = "'.$passport_vudan.'", status_vol = "'.$status_vol.'" where id_user = '.$_SESSION['id_user'];
    $conect->query($sql_update);

    $sql_update = 'update users set full_name = "'.$fio.'", adres = "'.$adres.'", phone = "'.$phone.'"  where id_user = '.$_SESSION['id_user'];
    $conect->query($sql_update);
    header('Location: /volunteer/personal.php');
    exit;
}
?>

<?php if(isset($_GET['error'])){ ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
<?php } ?>

<?php if(isset($_GET['success'])){ ?>
    <div class="alert alert-success">Аватар успешно обновлён</div>
<?php } ?>

<div class="row m-4">
<section class="py-5 bg-soft-green" style="min-height: 80vh; display: flex; align-items: center;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10 col-lg-8 col-xl-7">
        <div class="profile-card">
          <div class="profile-header">
           
             <form method="POST" enctype="multipart/form-data">
                <p class="text-center">
                  
                <label for="avatar" style="cursor: pointer;" class="avatar_image ">
                  <?php if($current_avatar != ''){ ?>
                    <img  src="<?php echo htmlspecialchars($current_avatar); ?>" class="rounded-circle " width="100px" height="100px" style="object-fit: cover;">
                  <?php }else {
                    echo '<i class="fas fa-user-circle fa-3x mb-2"></i>';
                  } ?>
                  </label>   
                </p>    
                <input type="file" name="avatar" id="avatar" style="display: none;" accept="image/*">
                <p class="text-center"><button type="submit" name="change_avatar_btn" class="btn btn-primary mt-2">Изменить</button></p>
            </form>   
            <h2>Мои данные</h2>
          </div>
          <div class="profile-body">
            <form method="POST">
              <!-- Личные данные -->
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-user text-success me-2"></i>ФИО</label>
                <input type="text" class="form-control" value="<?= $volunteery['full_name'] ?>" name="fio" value="Иван Иванов">
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-phone text-success me-2"></i>Телефон</label>
                <input type="tel" class="form-control" value="<?= $volunteery['phone'] ?>" name="phone" value="+7 (909) 123-45-67">
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-envelope text-success me-2"></i>Email</label>
                <input type="email" class="form-control" value="<?= $volunteery['email'] ?>" name="email" value="ivan@example.ru">
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-map-marker-alt text-success me-2"></i>Адрес</label>
                <input type="text" class="form-control" value="<?= $volunteery['adres'] ?>" name="adres" value="г. Ростов-на-Дону, ул. Ленина, д. 5">
              </div>
              
              <!-- Навыки волонтёра -->
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-tools text-success me-2"></i>Навыки</label>
                <input type="text" class="form-control" value="<?= $volunteery['skills'] ?>" name="skills" value="доставка продуктов, уборка, сопровождение">
                <small class="text-muted">Перечислите через запятую, что умеете делать</small>
              </div>
              
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-map-marker-alt text-success me-2"></i>Район работы</label>
                <input type="text" class="form-control" value="<?= $volunteery['work_district'] ?>" name="work_district" value="Центральный">
              </div>
              
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-calendar-week text-success me-2"></i>График доступности</label>
                <input type="text" class="form-control" value="<?= $volunteery['availability'] ?>"  name="availability">
              </div>
              
              <!-- СТАТУС ДОСТУПНОСТИ (СВОБОДЕН/ЗАНЯТ) -->
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-toggle-on text-success me-2"></i>Моя доступность</label>
                <div class="d-flex align-items-center gap-3 mt-2">
                  <?php 
                    $checked_status = '';
                    if($volunteery['status_vol'] == 0){
                      $checked_status = 'checked';
                    }
                  ?>
              <input class="input" type="checkbox" name="status_vol" value="1" id='availableSwitch'<?= $checked_status ?>>
              <label for="availableSwitch" class="fw-semibold">Я свободен и готов помогать</label>
            </div>
                
              </div>
              
              <!-- Документы для верификации -->
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-id-card text-success me-2"></i>Паспорт (серия и номер)</label>
                <input type="text" class="form-control" value="<?= aes_decrypt($volunteery['passport_data'],$key_passport,$method_shifr) ?>" name="passport_data" value="60 12 345678">
              </div>
              
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-building text-success me-2"></i>Кем выдан</label>
                <input type="text" class="form-control" value="<?= $volunteery['passport_vudan'] ?>" name="passport_vudan" value="УФМС России по РО">
              </div>
              
              <hr>
              <button type="submit" name="update" class="btn btn-save w-100 text-light"><i class="fas fa-save me-2"></i>Сохранить изменения</button>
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