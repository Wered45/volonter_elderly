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
        <li class="nav-item"><a class="nav-link <?= ($_SERVER['REQUEST_URI'] == '/cordinator/purpose.php')?'active':'' ?>" href="purpose.php"></i>НОВЫЕ ЗАЯВКА</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            ОТЧЕТЫ
          </a>
          <ul class="dropdown-menu">
            <li class="nav-item"><a class="nav-link" href="periud.php"></i>ЗАЯВКИ ЗА ПЕРИОД</a></li>
            <li class="nav-item"><a class="nav-link" href="overdue.php"></i>ПРОСРОЧЕННЫЕ ЗАЯВКИ</a></li>
            <li class="nav-item"><a class="nav-link" href="completed.php"></i>ВЫПОЛНЕННЫЕ ЗАЯВКИ</a></li>
            <li class="nav-item"><a class="nav-link" href="activity_volon.php">АКТИВНОСТЬ ВОЛОНТЕРА</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link <?= ($_SERVER['REQUEST_URI'] == '/cordinator/notifications.php')?'active':'' ?>" href="notifications.php">УВЕДОМЛЕНИЯ</a></li>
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
          <i class="fas fa-user-circle fa-lg text-success"></i>
          <?php if (isset($_SESSION['id_user']) && $_SESSION['id_role'] == 3) {?>
            <span class="d-none d-sm-inline"><?=$_SESSION['name_role']?> - <?=$_SESSION['full_name']?></span>
            <?php }?>
        </div>
       
      </div>
    </div>
  </div>
</nav>
</div>