<div class="headr">
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top py-2">
  <div class="container">
    <a class="navbar-brand" href="/index.php">
      <img src="/img/logo.png" alt="Логотип" height="40">
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarMain">
      <!-- Основное меню -->
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-semibold">
        <li class="nav-item"><a class="nav-link <?= ($_SERVER['REQUEST_URI'] == '/volunteer/current_applications.php')?'active':'' ?>" href="current_applications.php">МОИ ТЕКУЩИЕ ЗАЯВКИ</a></li>
        <li class="nav-item"><a class="nav-link <?= ($_SERVER['REQUEST_URI'] == '/volunteer/application_history.php')?'active':'' ?>" href="application_history.php">ИСТОРИЯ ЗАЯВОК</a></li>
        <li class="nav-item"><a class="nav-link <?= ($_SERVER['REQUEST_URI'] == '/volunteer/personal.php')?'active':'' ?>" href="personal.php">ПРОФИЛЬ</a></li>
        <li class="nav-item"><a class="nav-link <?= ($_SERVER['REQUEST_URI'] == '/volunteer/notifications.php')?'active':'' ?>" href="notifications.php">УВЕДОМЛЕНИЯ</a></li>
        <li class="nav-item"><a class="nav-link" href="/logout.php">ВЫХОД</a></li>
      </ul>
    
      <!-- Информация о пользователе -->
      <div class="user-info d-flex gap-3">
        <div>
          <a class="nav-link" href="notifications.php">
          <i class="bi bi-bell-fill"></i><span><?= get_notitifications_count($_SESSION['id_user']) ?></span>
          </a>
        </div>
        <div>
          <?php
            $avatar = get_avatar_volunter($_SESSION['id_user']);
            if($avatar){
              ?>
              <img src='<?= $avatar ?>' width="20px" height="20px" class="rounded-circle ">
              <?php
            }else{
          ?>
          <i class="fas fa-user-circle fa-lg text-success"></i>
          <?php } ?>
          <?php if (isset($_SESSION['id_user']) && $_SESSION['id_role'] == 2) {?>
            <span class="d-none d-sm-inline"><?=$_SESSION['name_role']?> - <?=$_SESSION['full_name']?></span>
            <?php }?>
        </div>
       
      </div>
  </div>
</nav>
</div>