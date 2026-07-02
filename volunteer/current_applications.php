<?php
include '../temp/head.php';

if($_SESSION['id_role'] != 2){
    header('Location: /auto.php');
    exit;
}

$sql_volunter = 'select * from volunteer where id_user = "'.$_SESSION['id_user'].'"';
$volunter = $conect->query($sql_volunter)->fetch_assoc();

if ($volunter['status_verif'] == "новый") {
  echo '<p class ="alert alert-danger text-center">Дождитесь верификации. Пока не прошли верефикацию у вас все будет закрыто!</p>';
  include '../temp/footer.php';
  exit; 
}

if ($volunter['status_verif'] == "отклонена") {
  echo '<p class ="alert alert-danger text-center">Вы не прошли верификацию!</p>';
  include '../temp/footer.php';
  exit; 
}

$sql_appli = 'select * from requests
join categories on requests.id_categor = categories.id_categor
left join volunteer on requests.id_volunteer = volunteer.id_volunteer 
left join users as users_volunteer on volunteer.id_user = users_volunteer.id_user
left join elderly on requests.id_elderly = elderly.id_elderly 
left join users as users_elderly on elderly.id_user = users_elderly.id_user
where requests.status in ("Волонтер назначен", "Принято в работу", "Выполняется") and requests.id_volunteer = "'.$volunter['id_volunteer'].'"';
$aplli = $conect->query($sql_appli);

if (isset($_POST['update_status'])) {
  $id_reques = $_POST['id_reques'];

  $sql = 'update requests set status = "Принято в работу" where id_reques = "'.$id_reques.'"';
  $conect->query($sql);

    push_notifications_elderly($id_reques, 4);

  header('Location: current_applications.php');
  exit;
}

if (isset($_POST['update_status_volonter'])) {
  $id_reques = $_POST['id_reques'];

  $sql = 'update requests set status = "Выполняется" where id_reques = "'.$id_reques.'"';
  $conect->query($sql);


  push_notifications_elderly($id_reques, 3);

  header('Location: current_applications.php');
  exit;
}

if (isset($_POST['status_finish'])) {
  $id_reques = $_POST['id_reques'];

  $sql = 'update requests set status = "Выполнено" where id_reques = "'.$id_reques.'"';
  $conect->query($sql);

  push_notifications_elderly($id_reques, 2);
  push_notifications_cordinator($id_reques, 2);

  header('Location: current_applications.php');
  exit;
}
?>

<section class="py-5 bg-soft-green" style="min-height: 80vh;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3 class="fw-bold mb-3"></i>Мои текущие заявки</h3>
        
        <!-- ТАБЛИЦА ЗАЯВОК -->
        <div class="table-responsive" style = "overflow: auto">
          <table class="table table-requests" id="requestsTable">
            <thead>
              <tr>
                <th>№ заявки</th>
                <th>ФИО пожилого человека</th>
                <th>Категория</th>
                <th>Чат</th>
                <th>Статус</th>
                <th></th>
              </tr>
            </thead>
            <tbody id="tableBody">
              <!-- Строка 1 - Ожидает назначения -->
               <?php while($row = $aplli->fetch_assoc()){?>
               <?php 
               $status = '';
               $status_icon = '';
               $icon = '';

               if ($row['status'] =='Ожидает назначения') {
                $status = 'waiting';
                $status_icon = 'waiting';
                $icon = 'clock';
               }elseif($row['status'] =='Волонтёр назначен') {
                $status = 'assigned';
                $status_icon = 'assigned';
                $icon = 'user-check';
               }elseif($row['status'] =='Принято в работу'){
                $status = 'accepted';
                $status_icon = 'assigned';
                $icon = 'check-circle';
               }elseif($row['status'] =='Выполняется'){
                $status = 'in_progress';
                $status_icon = 'progress';
                $icon = 'spinner fa-pulse';
               }elseif($row['status'] =='Выполнено'){
                $status = 'completed';
                $status_icon = 'completed';
                $icon = 'check';
               }else{
                $status = 'cancelled';
                $status_icon = 'cancelled';
                $icon = 'times';
               }?>

              <tr data-status="waiting">
                <td><?=$row['id_reques']?></td>
                <td><?=$row['full_name']?></td>
                <td><?=$row['name_categor']?></td>
               <td class="text-center"><?php if ($row['status'] != "Выполняется") {?>
                  <button class="btn btn-sm btn-success rounded-pill btn-chat" 
                          data-bs-toggle="modal" 
                          data-bs-target="#chatModal" 
                          data-request-id="<?=$row['id_reques']?>" 
                          data-volunteer-id="<?=$row['id_volunteer']?>"
                          data-elderly-id="<?=$row['id_elderly']?>">
                    <i class="fas fa-comment-dots me-1"></i>Чат
                  </button><?php }?>
                </td>
                <td><span class="status-badge status-<?=$status_icon?>"><i class="fas fa-<?=$icon?> me-1"></i><?=$row['status']?></span></td>
                <td>
                  <?php if ($row['status'] == "Волонтёр назначен") {?>
                  <form method="post">
                    <input type="hidden" name="id_reques" value="<?=$row['id_reques']?>">
                  <button name="update_status" class="btn btn-sm btn-outline-success rounded-pill btn-action cancel-btn"><i class="bi bi-check2"></i> Принять</button>
                  </form>
                  <?php }elseif($row['status'] == "Принято в работу"){?>
                  <form method="post">
                    <input type="hidden" name="id_reques" value="<?=$row['id_reques']?>">
                  <button name="update_status_volonter" class="btn btn-sm btn-outline-success rounded-pill btn-action cancel-btn"><i class="bi bi-check2"></i> Начать выполнение заявки</button>
                  </form>
                  <?php }elseif($row['status'] == "Выполняется"){?>
                    <input type="hidden" name="id_reques" value="<?=$row['id_reques']?>">
                  <button onclick="id_reques_open(<?=$row['id_reques']?>)" class="btn btn-sm btn-outline-success rounded-pill btn-action cancel-btn" data-bs-toggle="modal" data-bs-target="#open_finish"><i class="bi bi-check2"></i> Завершить заявки</button>
                  <?php }?>
                  <button onclick="podrobno_volonter('<?=$row['description']?>', '<?=$row['address']?>', '<?= date('d.m.Y  H:i', strtotime($row['preferred_time'])) ?>', '<?=$row['photos']?>', '<?=$row['entrance']?>','<?=$row['floor']?>','<?=$row['intercom']?>')" class="btn btn-sm btn-outline-secondary rounded-pill btn-action view-btn" data-bs-toggle="modal" data-bs-target="#podrobno_volonter"><i class="fas fa-eye"></i></button>
                </td>
               </tr>
               <?php }?>
            </tbody>
          </table>
        </div>
        
        <!-- Сообщение при отсутствии заявок -->
        <div id="emptyState" class="text-center py-5 d-none">
          <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
          <p class="text-muted">У вас пока нет заявок с выбранным статусом</p>
        </div>
      </div>
    </div>
  </div>
</section>
<?php
include '../temp/footer.php';
?>