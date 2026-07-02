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
        <li class="nav-item"><a class="nav-link <?= ($_SERVER['REQUEST_URI'] == '/director/relevance.php')?'active':'' ?>" href="relevance.php">ВОСТРЕБОВАННЫЕ КАТЕГОРИИ</a></li>
        <li class="nav-item"><a class="nav-link <?= ($_SERVER['REQUEST_URI'] == '/director/summary.php')?'active':'' ?>" href="summary.php">СВОДНЫЙ ОТЧЁТ</a></li>
        <li class="nav-item"><a class="nav-link" href="/logout.php">ВЫХОД</a></li>
      </ul>
    
      <!-- Информация о пользователе -->
      <div class="user-info d-flex gap-3">
        <div>

          <?php if (isset($_SESSION['id_user']) && $_SESSION['id_role'] == 5) {?>
            <span class="d-none d-sm-inline"><?=$_SESSION['name_role']?> - <?=$_SESSION['full_name']?></span>
            <?php }?>
        </div>
       
      </div>
  </div>
</nav>
</div>