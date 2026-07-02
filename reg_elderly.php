<?php
include 'temp/head.php';

if (isset($_POST['reg'])) {
    $fio = $_POST['fio'];
    $phone = $_POST['phone'];
    $age = $_POST['age'];
    $email = $_POST['email'];
    $login = $_POST['login'];
    $password = $_POST['password'];
    $adres = $_POST['adres'];
    $relative_phone = $_POST['relative_phone'];

    if (preg_match('/^[А-Яа-я]+\s[А-Яа-я]+\s[А-Яа-я]+$/u',$fio)) {
        if (preg_match('/^8\([0-9]{3}\)[0-9]{3}-[0-9]{2}-[0-9]{2}$/',$phone)) {
            if (preg_match('/^[A-Za-z0-9]{6,}$/', $login)) {
                $sql_login = 'select * from users where login = "'.$login.'"';
                $user_login = $conect->query($sql_login)->fetch_assoc();

                if ($user_login) {
                    echo '<p class ="alert alert-danger">Такой логин уже занет!';
                }else{
                    if (strlen($password) >= 8){
                      $sql = 'insert into users (full_name, phone, email, login, password, adres, id_role) values ("'.$fio.'", "'.$phone.'", "'.$email.'", "'.$login.'", "'.password_hash($password, PASSWORD_DEFAULT).'", "'.$adres.'", 1)';
                      $conect->query($sql);
                      $id_user = $conect->insert_id;
                      $sql = 'insert into elderly (id_user, age, relative_phone) values ("'.$id_user.'","'.$age.'", "'.$relative_phone.'")';
                      $conect->query($sql);
                      header('Location: auto.php');
                      exit;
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
           
            <h2 class="fw-bold mb-0">Регистрация</h2>
            <p class="mb-0 mt-1 opacity-75">Пожилой человек / Получатель помощи</p>
          </div>
          
          <div class="card-body p-4">
            <form method="POST">
              <!-- ФИО -->
              <div class="mb-3">
                <label for="fullname" class="form-label fw-semibold">
                  <i class="fas fa-user text-success me-2"></i>ФИО
                </label>
                <input required type="text" class="form-control form-control-lg rounded-pill" name="fio" required placeholder="Иванова Мария Петровна">
              </div>
              
              <!-- Телефон -->
              <div class="mb-3">
                <label for="phone" class="form-label fw-semibold">
                  <i class="fas fa-phone text-success me-2"></i>Телефон
                </label>
                <input required type="tel" class="form-control form-control-lg rounded-pill" name="phone" required placeholder="8(XXX) XXX-XX-XX">
              </div>
              
              <!-- Email (необязательно) -->
              <div class="mb-3">
                <label for="email" class="form-label fw-semibold">
                  <i class="fas fa-envelope text-success me-2"></i>Email
                </label>
                <input required type="email" class="form-control form-control-lg rounded-pill" name="email" placeholder="example@mail.ru (необязательно)">
                <small  class="text-muted">Можно не указывать</small>
              </div>
              
              <!-- Адрес -->
              <div class="mb-3">
                <label for="address" class="form-label fw-semibold">
                  <i class="fas fa-map-marker-alt text-success me-2"></i>Адрес проживания
                </label>
                <input required type="text" class="form-control form-control-lg rounded-pill" name="adres" required placeholder="г. Ростов-на-Дону, ул. Пушкина, д. 10, кв. 5">
              </div>
              
              <!-- Возраст-->
             <div class="mb-3">
  <label for="age" class="form-label fw-semibold">
    <i class="fas fa-calendar-alt text-success me-2"></i>Возраст
  </label>
  <input type="number" required class="form-control form-control-lg rounded-pill" name="age" required placeholder="Например: 72" min="18" max="120">
  <small class="text-muted">Укажите ваш возраст (полных лет)</small>
</div>
              
              <!-- Контакт родственника -->
              <div class="mb-3">
                <label for="relative_phone" class="form-label fw-semibold">
                  <i class="fas fa-users text-success me-2"></i>Телефон родственника (для связи)
                </label>
                <input required type="tel" class="form-control form-control-lg rounded-pill" name="relative_phone" placeholder="8(XXX) XXX-XX-XX">
                <small class="text-muted">На случай экстренной ситуации</small>
              </div>
              
              <div class="mb-3">
                <label for="password" class="form-label fw-semibold">
                  <i class="fas fa-lock text-success me-2"></i>Логин
                </label>
                <input required type="text" class="form-control form-control-lg rounded-pill" name="login" required placeholder="Придумайте пароль">
              </div>

              <!-- Пароль -->
              <div class="mb-3">
                <label for="password" class="form-label fw-semibold">
                  <i class="fas fa-lock text-success me-2"></i>Пароль
                </label>
                <input required type="password" class="form-control form-control-lg rounded-pill" name="password" required placeholder="Придумайте пароль">
              </div>
              
              <div class="text-center">
                <button type="submit" name="reg" class="btn btn-success-custom text-light rounded-pill px-5 py-2 w-100 text-light">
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