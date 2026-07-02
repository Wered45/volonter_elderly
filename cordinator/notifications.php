<?php
include '../temp/head.php';
if($_SESSION['id_role'] != 3){
    header('Location: /auto.php');
    exit;
}


$sql_notif = 'select * from notifications
left join users on notifications.id_user = users.id_user 
where notifications.id_user = '.$_SESSION['id_user'].'
order by notifications.created_at desc';

$notif = $conect->query($sql_notif);

if (isset($_GET['filtr'])) {
  $is_read = $_GET['is_read'];

  if ($is_read != 'all') {
  $sql_filtr = 'select * from notifications
left join users on notifications.id_user = users.id_user

where is_read = "'.$is_read.'" and notifications.id_user = '.$_SESSION['id_user'].' order by created_at desc';
$notif = $conect->query($sql_filtr);
  }
}

if (isset($_POST['update'])) {

  $id_notificat = $_POST['id_notificat'];

  $sql_update = 'update notifications set is_read = 1  where id_notificat = "'.$id_notificat.'"';
  $conect->query($sql_update);
  header('Location: /cordinator/notifications.php');
  exit;
}

if (isset($_POST['delet'])) {
  $id_notificat = $_POST['id_notificat'];

  $sql_delet = 'delete from notifications where id_notificat = "'.$id_notificat.'"';
  $conect->query($sql_delet);
  header('Location: /cordinator/notifications.php');
  exit;
}

if (isset($_POST['all_read'])) {
  $sql_nor = 'update notifications  set is_read = 1  where id_user = "'.$_SESSION['id_user'].'"';
  $conect->query($sql_nor);
  header('Location: /cordinator/notifications.php');
  exit;
}
?>
<section class="py-5 bg-soft-green" style="min-height: 80vh;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h3 class="fw-bold mb-0"></i>Уведомления</h3>
          <form method="post">
          <button name="all_read" class="mark-all-btn" id="markAllBtn">
            <i class="fas fa-check-double me-1"></i>Отметить все как прочитанные
          </button>
          </form>
        </div>
        
        <!-- ФИЛЬТР ПО СТАТУСУ ПРОЧТЕНИЯ -->
        <div class="filter-bar">
          <form method="GET" class="d-flex gap-2 flex-wrap align-items-center">
            <label class="fw-semibold me-2">Фильтр:</label>
            
            <select name="is_read" class="form-select" style="width: auto;" id="readFilter">
              <option value="all">Все уведомления</option>
              <option value="0">Непрочитанные</option>
              <option value="1">Прочитанные</option>
            </select>
            
            <button type="submit" name="filtr" class="btn btn-success rounded-pill px-3">
              <i class="fas fa-filter me-1"></i>Применить
            </button>
            
            <a href="/cordinator/notifications.php" class="btn btn-outline-secondary rounded-pill px-3">
              <i class="fas fa-undo me-1"></i>Сбросить
            </a>
          </form>
        </div>
        
        <!-- ТАБЛИЦА УВЕДОМЛЕНИЙ -->
        <div class="table-responsive">
          <table class="table table-notifications" id="notificationsTable">
            <thead>
              <tr>
                <th>№</th>
                <th>Дата и время</th>
                <th>Заголовок</th>
                <th>Сообщение</th>
                <th>Статус</th>
                <th>Действия</th>
              </tr>
            </thead>
            <tbody id="tableBody">
              <?php while($row = $notif->fetch_assoc()){?>
              <!-- Уведомление 1 - непрочитанное (назначение волонтёра) -->
              <tr data-read="0">
                <td><?=$row['id_notificat']?></td>
                <td><?= date('d.m.Y  H:i', strtotime($row['created_at'])) ?></td>
                <td class="notification-title"><?=$row['title']?></td>
                <td><?=$row['message']?></td>
                <?php if($row['is_read'] == 0){?>
                <td><span class="notification-badge badge-new"><i class="fas fa-envelope me-1"></i>Новое</span></td>
                <?php }else{?>
                <td><span class="notification-badge badge-read"><i class="fas fa-check-circle me-1"></i>Прочитано</span></td>
                <?}?>
                <td>
                  <div class="d-flex">
                  <?php if ($row['is_read'] == 0){?>
                  <form method="post">
                    <input type="hidden" name="id_notificat" value="<?=$row['id_notificat']?>">
                  <button name="update" class="btn btn-sm btn-outline-secondary rounded-pill btn-action mark-read-btn" data-id="1"><i class="fas fa-check"></i> Прочитано</button>
                  </form>
                  <?php }?>
                  <form method="post">
                    <input type="hidden" name="id_notificat" value="<?=$row['id_notificat']?>">
                  <button name="delet" class="btn btn-sm btn-outline-danger rounded-pill btn-action delete-btn" data-id="1"><i class="fas fa-trash"></i></button>
                  </form>
                  </div>
                 </td>
               </tr>
              <?php }?>
            </tbody>
          </table>
        </div>
        
        <!-- Сообщение при отсутствии уведомлений -->
        <div id="emptyState" class="text-center py-5 d-none">
          <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
          <p class="text-muted">У вас нет уведомлений с выбранным фильтром</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
include '../temp/footer.php';
?>