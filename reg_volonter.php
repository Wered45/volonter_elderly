<?php
include 'temp/head.php';

if (isset($_POST['reg']) && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $fio = $_POST['fio'];
    $phone = $_POST['phone'];
    $date_birth = $_POST['date_birth'];
    
    $passport_data = $_POST['passport_data'];
    $email = $_POST['email'];
    $login = $_POST['login'];
    $adres = $_POST['adres'];
    $password = $_POST['password'];
    $work_district = $_POST['work_district'];
    $availability = $_POST['availability'];
    $skills = $_POST['skills'];
    $passport_data = $_POST['passport_data'];
    $passport_vudan = $_POST['passport_vudan'];

    $date_start = new DateTime($date_birth);
    $date_end = new DateTime(date('Y-m-d'));
    $interval = $date_start->diff($date_end);
    $year = $interval->y;
    



    if (preg_match('/^[А-Яа-я]+\s[А-Яа-я]+\s[А-Яа-я]+$/u',$fio)) {
        if (preg_match('/^8\([0-9]{3}\)[0-9]{3}-[0-9]{2}-[0-9]{2}$/',$phone)) {
            if (preg_match('/^[A-Za-z0-9]{6,}$/', $login)) {
                $sql_login = 'select * from users where login = "'.$login.'"';
                $user_login = $conect->query($sql_login)->fetch_assoc();
                if ($user_login) {
                    echo '<p class ="alert alert-danger">Такой логин уже занет!';
                }else{
                    if (strlen($password) >= 8){
                      if($year >= 18){
                            
                            $passport_data = aes_encrypt($passport_data, $key_passport, $method_shifr);
                            
                            $sql = 'insert into users (full_name, phone, email, adres, login, password, id_role) values ("'.$fio.'", "'.$phone.'", "'.$email.'", "'.$adres.'", "'.$login.'", "'.password_hash($password, PASSWORD_DEFAULT).'", 2)';
                            $conect->query($sql);
                            $id_user = $conect->insert_id;
                            $sql = 'insert into volunteer (id_user, date_birth, skills, work_district, availability, passport_data, passport_vudan) values ("'.$id_user.'", "'.$date_birth.'", "'.$skills.'", "'.$work_district.'", "'.$availability.'", "'.$passport_data.'", "'.$passport_vudan.'")';
                            $conect->query($sql);
                            header('Location: auto.php');
                      }else{
                        echo '<p class ="alert alert-danger">Вам нету 18 лет!';
                      }

                    }else{
                        echo '<p class ="alert alert-danger">Пароль маленький!';
                    }
                }
            }else{
                echo '<p class ="alert alert-danger">Логин не на латинице и маленький!</p>';
            }
        }else{
             echo '<p class ="alert alert-danger">Телефон не правельно заполнен 8(999)999-99-99!</p>';    
        }
    }else{
        echo '<p class ="alert alert-danger">ФИО не на кирилице!</p>'; 
    }

   
}
?>

<section class="py-5 bg-soft-green" style="min-height: 80vh; display: flex; align-items: center;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10 col-lg-8 col-xl-7">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
          <!-- Заголовок -->
          <div class="bg-success text-white text-center p-4" style="background: linear-gradient(135deg, #2c7a4d 0%, #1e5a3a 100%);">
           
            <h2 class="fw-bold mb-0">Регистрация волонтёра</h2>
            <p class="mb-0 mt-1 opacity-75">Присоединяйтесь к команде «Забота рядом»</p>
          </div>
          
          <div class="card-body p-4">
            <form action="#" method="POST" enctype="multipart/form-data">
              <!-- ОБЩИЕ ПОЛЯ -->
              <div class="mb-3">
                <label for="fullname" class="form-label fw-semibold">
                  <i class="fas fa-user text-success me-2"></i>ФИО
                </label>
                <input required type="text" class="form-control form-control-lg rounded-pill" name="fio" required placeholder="Иванов Иван Иванович">
              </div>
              
              <div class="mb-3">
                <label for="birthdate" class="form-label fw-semibold">
                  <i class="fas fa-calendar-alt text-success me-2"></i>Дата рождения
                </label>
                <input required type="date" class="form-control form-control-lg rounded-pill" name="date_birth" required>
              </div>
              
              <div class="mb-3">
                <label for="phone" class="form-label fw-semibold">
                  <i class="fas fa-phone text-success me-2"></i>Телефон
                </label>
                <input required type="tel" class="form-control form-control-lg rounded-pill" name="phone" required placeholder="8(XXX)XXX-XX-XX">
              </div>
              
              <div class="mb-3">
                <label for="email" class="form-label fw-semibold">
                  <i class="fas fa-envelope text-success me-2"></i>Email
                </label>
                <input required type="email" class="form-control form-control-lg rounded-pill" name="email" required placeholder="example@mail.ru">
              </div> 
              
              <div class="mb-3">
                <label for="address" class="form-label fw-semibold">
                  <i class="fas fa-map-marker-alt text-success me-2"></i>Адрес проживания
                </label>
                <input required type="text" class="form-control form-control-lg rounded-pill" name="adres" required placeholder="г. Ростов-на-Дону, ул. Пушкина, д. 10">
              </div>
              
              <!-- ПОЛЯ ДЛЯ ВОЛОНТЁРА (ТЕКСТОВЫЕ) -->
              <div class="border-top pt-3 mt-2 mb-3">
                <h6 class="fw-bold text-success mb-3"><i class="fas fa-info-circle me-2"></i>Информация для волонтёра</h6>
                
                <div class="mb-3">
                  <label for="skills" class="form-label fw-semibold">
                    <i class="fas fa-tools text-success me-2"></i>Навыки / Категории помощи
                  </label>
                  <input required type="text" class="form-control form-control-lg rounded-pill" id="skills" name="skills" placeholder="Например: доставка продуктов, уборка, сопровождение">
                  <small class="text-muted">Перечислите через запятую, что умеете делать</small>
                </div>
                
                <div class="mb-3">
                  <label for="work_district" class="form-label fw-semibold">
                    <i class="fas fa-map-marker-alt text-success me-2"></i>Район работы
                  </label>
                  <input required type="text" class="form-control form-control-lg rounded-pill" id="work_district" name="work_district" placeholder="Например: Ворошиловский, Ленинский, Кировский">
                </div>
                
                <div class="mb-3">
                  <label for="availability" class="form-label fw-semibold">
                    <i class="fas fa-calendar-week text-success me-2"></i>График доступности
                  </label>
                  <input required type="text" class="form-control form-control-lg rounded-pill" id="availability" name="availability" placeholder="Например: Пн-Ср 14:00-18:00, Сб 10:00-15:00">
                </div>
                
                <div class="mb-3">
                  <label for="documents" class="form-label fw-semibold">
                    <i class="fas fa-id-card text-success me-2"></i>Паспортные данные для верификации
                  </label>
                  <input required type="text" class="form-control form-control-lg rounded-pill" name="passport_data" placeholder="7175 8928">
                </div>
              

              <div class="mb-3">
                  <label for="documents" class="form-label fw-semibold">
                    <i class="fas fa-id-card text-success me-2"></i>Кем выдан пасспорт
                  </label>
                  <input required type="text" class="form-control form-control-lg rounded-pill" name="passport_vudan" placeholder="ГУ МВД РОССИИ РОСТОВ-НА-ДОНУ">
                </div>
              
              <div class="mb-3">
                <label for="password" class="form-label fw-semibold">
                  <i class="fas fa-lock text-success me-2"></i>Логин
                </label>
                <input required type="text" class="form-control form-control-lg rounded-pill" name="login" required placeholder="Придумайте логин">
              </div>

              <!-- ПАРОЛЬ -->
              <div class="mb-3">
                <label for="password" class="form-label fw-semibold">
                  <i class="fas fa-lock text-success me-2"></i>Пароль
                </label>
                <input required type="password" class="form-control form-control-lg rounded-pill" name="password" id="password" required placeholder="Придумайте пароль">
              </div>
              
              <div class="text-center">
                <button type="submit" name="reg" class="btn btn-success-custom text-light rounded-pill px-5 py-2 w-100">
                  <i class="fas fa-user-plus me-2"></i>Зарегистрироваться
                </button>
              </div>
            </form>
            
            <div class="text-center mt-4 pt-3 border-top">
              <p class="mb-0">
                Уже есть аккаунт? 
                <a href="auto.php" class="text-success fw-bold text-decoration-none">Войдите в систему</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php
include 'temp/footer.php';
?>