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
left join reviews  on requests.id_reques  = reviews.id_requst
left join users as users_elderly on elderly.id_user = users_elderly.id_user
where requests.status = "Выполнено" and requests.id_volunteer = "'.$volunter['id_volunteer'].'"';
$aplli = $conect->query($sql_appli);
?>

<section class="py-5 bg-soft-green" style="min-height: 80vh;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3 class="fw-bold mb-3"></i>История заявок</h3>
        
        <!-- ТАБЛИЦА ЗАЯВОК -->
        <div class="table-responsive" style = "overflow: auto">
          <table class="table table-requests" id="requestsTable">
            <thead>
              <tr>
                <th>№ заявки</th>
                <th>ФИО пожилого человека</th>
                <th>Категория</th>
                <th>Отзыв</th>
                <th>Оценка</th>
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
                <td><?=$row['comment']?></td>
                <td><span class="review-star"><?
                for ($i=1; $i <= $row['rating']; $i++) { 
                 echo  '★';
                }
                ?></span></td>
                <td><span class="status-badge status-<?=$status_icon?>"><i class="fas fa-<?=$icon?> me-1"></i><?=$row['status']?></span></td>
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