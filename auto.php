<?php
include 'temp/head.php';

if (isset($_POST['auto'])) {
    $login = $_POST['login'];
    $password = $_POST['password'];

    $sql = 'select * from users
    join role on users.id_role = role.id_role
    where login = "'.$login.'" or phone = "'.$login.'" or email = "'.$login.'"';
    $user = $conect->query($sql)->fetch_assoc();
    if($user){
        if(password_verify($password, $user['password'])){
            
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['id_role'] = $user['id_role'];
            $_SESSION['name_role'] = $user['name_role'];
            $_SESSION['full_name'] = $user['full_name'];

            if ($user['id_role'] == 1) {
                header('Location: elderly/personal.php');
                exit;
            }elseif($user['id_role'] == 2){
                header('Location: volunteer/personal.php');
                exit;
            }elseif($user['id_role'] == 3){
                header('Location: cordinator/purpose.php');
                exit;
            }elseif($user['id_role'] == 4){
                header('Location: admin/verification.php');
                exit;
            }else{
                header('Location: director/relevance.php');
                exit;
            }
        }else{
            echo '<p class ="alert alert-danger">Не верный пароль!</p>';
        }
    }else{
        echo '<p class ="alert alert-danger">Не верный логин или телефон или почта!</p>';
    }
    


}
?>

<section class="py-5 bg-soft-green" style="min-height: 80vh; display: flex; align-items: center;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6 col-xl-5">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
          <!-- Заголовок карточки в стиле вашего дизайна -->
          <div class="bg-success text-white text-center p-4" style="background: linear-gradient(135deg, #2c7a4d 0%, #1e5a3a 100%);">
           
            <h2 class="mb-0 mt-1 opacity-75">Войдите в свой аккаунт</h2>
          </div>
          
          <div class="card-body p-4">
            <!-- Сообщение об ошибке (будет выводиться из PHP) -->
            <?php if(isset($message) && !empty($message)): ?>
              <div class="alert rounded-pill text-center mb-4" style="background-color: white; border: 1px solid #198754; color: #dc3545;">
               <?php echo $message; ?>
              </div>
            <?php endif; ?>
            
            <form method="POST" action="" role="form">
              <div class="mb-4">
                <label for="login" class="form-label fw-semibold">
                  <i class="fas fa-user text-success me-2"></i>Логин / Email
                </label>
                <input type="text" class="form-control form-control-lg rounded-pill" name="login" required placeholder="Введите ваш логин или email">
              </div>
              
              <div class="mb-4">
                <label for="password" class="form-label fw-semibold">
                  <i class="fas fa-lock text-success me-2"></i>Пароль
                </label>
                <input type="password" class="form-control form-control-lg rounded-pill" name="password" required placeholder="Введите пароль">
              </div>
              
              <div class="text-center">
                <button type="submit" name="auto" class="btn text-light btn-success-custom rounded-pill px-5 py-2 w-100">
                  <i class="fas fa-sign-in-alt me-2"></i>Войти
                </button>
              </div>
            </form>
            
            <!-- ССЫЛКИ НА РЕГИСТРАЦИЮ (ДВЕ КНОПКИ) -->
            <div class="text-center mt-4 pt-3 border-top">
              <p class="mb-2 text-muted">Нет аккаунта? Зарегистрируйтесь как:</p>
              <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="reg_elderly.php" class="btn btn-outline-success rounded-pill px-4">
                  <i class="fas fa-user-friends me-2"></i>Пожилой человек
                </a>
                <a href="reg_volonter.php" class="btn btn-outline-success rounded-pill px-4">
                  <i class="fas fa-hands-helping me-2"></i>Волонтёр
                </a>
              </div>
            </div>
          </div>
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