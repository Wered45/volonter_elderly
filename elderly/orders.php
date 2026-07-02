<?php
include '../temp/head.php';
if($_SESSION['id_role'] != 1){
    header('Location: /auto.php');
    exit;
}
 $sql_requests = 'select 
    categories.name_categor,
    requests.preferred_time,
    uv.full_name as fio_volonter,
    requests.status,
    reviews.comment,
    requests.id_reques,
    requests.id_volunteer,
    DATE_FORMAT(requests.created_at, "%d.%m.%Y") as date,
    requests.address,
    reviews.rating,
    requests.reason_cancellation,
    requests.id_elderly 
    from requests 
    join categories on requests.id_categor = categories.id_categor
    left join volunteer on requests.id_volunteer = volunteer.id_volunteer
    left join users uv on volunteer.id_user = uv.id_user
    left join elderly on requests.id_elderly  = elderly.id_elderly 
    left join users ue on elderly.id_user = ue.id_user
    left join reviews  on requests.id_reques  = reviews.id_requst


    where ue.id_user = "'.$_SESSION['id_user'].'"';

if (isset($_GET['status'])) {
  $status = $_GET['status'];

  if ($status != 'all') {
      $sql_requests = 'select 
    categories.name_categor,
    requests.preferred_time,
    uv.full_name as fio_volonter,
    requests.status,
    reviews.comment,
    requests.id_reques,
    requests.id_volunteer,
    DATE_FORMAT(requests.created_at, "%d.%m.%Y") as date,
    requests.address,
    reviews.rating,
    requests.reason_cancellation,
    requests.id_elderly 
    from requests 
    join categories on requests.id_categor = categories.id_categor
    left join volunteer on requests.id_volunteer = volunteer.id_volunteer
    left join users uv on volunteer.id_user = uv.id_user
    left join elderly on requests.id_elderly  = elderly.id_elderly 
    left join users ue on elderly.id_user = ue.id_user
    left join reviews  on requests.id_reques  = reviews.id_requst

    where ue.id_user = "'.$_SESSION['id_user'].'" and requests.status = "'.$status.'"';
  }
}

if(isset($_GET['page'])){
  $page = $_GET['page'];
}else{
  $page = 1;
}
$limit = 5;
$offseet = ($page - 1)  *$limit;//4-1*2=6
$total = $conect->query($sql_requests)->num_rows;
$count_pages = ceil($total / $limit);

$sql_requests .= 'limit '.$limit.' offset '.$offseet;
$requests = $conect->query($sql_requests);

?>

<section class="py-5 bg-soft-green" style="min-height: 80vh;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3 class="fw-bold mb-3"></i>Мои заявки</h3>
        
        <!-- ФИЛЬТР ПО СТАТУСАМ -->
        <div class="filter-bar">
          <form method="GET" class="d-flex gap-2 flex-wrap align-items-center">
            <label class="fw-semibold me-2">Фильтр по статусу:</label>
            
            <select name="status" class="form-select" style="width: auto;" id="statusFilter">
              <option value="all">Все статусы</option>
              <option value="Ожидает назначения">Ожидает назначения</option>
              <option value="Волонтёр назначен">Волонтёр назначен</option>
              <option value="Принято в работу">Принято в работу</option>
              <option value="Выполняется">Выполняется</option>
              <option value="Выполнено">Выполнено</option>
              <option value="Отменена">Отменена</option>
            </select>
            
            <button type="submit" class="btn btn-success rounded-pill px-3">
              <i class="fas fa-filter me-1"></i>Применить
            </button>
            
            <a href="/elderly/orders.php" class="btn btn-outline-secondary rounded-pill px-3">
              <i class="fas fa-undo me-1"></i>Сбросить
            </a>
          </form>
        </div>
        
        <!-- ТАБЛИЦА ЗАЯВОК -->
        <div class="table-responsive">
          <table class="table table-requests" id="requestsTable">
            <thead>
              <tr>
                <th>№ заявки</th>
                <th>Дата создания</th>
                <th>Категория</th>
                <th>Адрес</th>
                <th>Волонтёр</th>
                <th>Статус</th>
                <th>Оценка</th>
                <th>Чат</th>
                <th>Действия</th>
              </tr>
            </thead>
            <tbody id="tableBody">
              <!-- Строка 1 - Ожидает назначения -->
               <?php while($row = $requests->fetch_assoc()){?>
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
               }
               ?>
              <tr data-status="<?=$status?>">
                <td><?=$row['id_reques']?></td>
                <td><?=$row['date']?></td>
                <td><?=$row['name_categor']?></td>
                <td><?=$row['address']?></td>
                <td><?=$row['fio_volonter']?></td>
                <td><span class="status-badge status-<?=$status_icon?>"><i class="fas fa-<?=$icon?> me-1"></i><?=$row['status']?></span></td>
                
                <td><span class="review-star"><?
                for ($i=1; $i <= $row['rating']; $i++) { 
                 echo  '★';
                }
                ?></span></td>
                <td class="text-center"><?if ($row['status'] == 'Волонтёр назначен' || $row['status'] == 'Принято в работу') {?>
                  <button class="btn btn-sm btn-success rounded-pill btn-chat" 
                          data-bs-toggle="modal" 
                          data-bs-target="#chatModal" 
                          data-request-id="<?=$row['id_reques']?>" 
                          data-volunteer-id="<?=$row['id_volunteer']?>"
                          data-elderly-id="<?=$row['id_elderly']?>">
                    <i class="fas fa-comment-dots me-1"></i>Чат
                  </button><?php }?>
                </td>
                <td>
                  <?php if ($row['status'] == 'Ожидает назначения') {?>
                  <?php }elseif($row['status'] == 'Выполнено' && !isset($row['comment'])){?>
                   <button onclick="requestId(<?= $row['id_reques'] ?>)"  class="btn btn-sm btn-success rounded-pill btn-action review-btn" data-bs-toggle="modal" data-bs-target="#comit"><i class="fas fa-star"></i> Отзыв</button>
                  <?php }elseif($row['status'] == 'Отменена' && !isset($row['comment'])){?>
                  <button onclick="otmena('<?= $row['reason_cancellation'] ?>')" class="btn btn-sm btn-outline-secondary rounded-pill btn-action view-btn" data-bs-toggle="modal" data-bs-target="#otmena"><i class="fas fa-eye"></i></button>
                  <?php }?>
                </td>
               </tr>
               <?php }?>
            </tbody>
          </table>
        </div>
        
                <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center">
    <?php 
      if($page != 1){
    ?>
    <li class="page-item"><a class="page-link" href="?<?=http_build_query(array_merge($_GET, ['page' => $page - 1]))?>">Предыдущая</a></li>
    <?php } ?>

    <? for($i=1;$i<=$count_pages;$i++){ ?>

    <li class="page-item  <?= ($i == $page ? 'active': '') ?>"><a <?= ($i == $page ? "style='background-color: #198754'": '') ?> class="page-link" 
      
    href="?<?=http_build_query(array_merge($_GET, ['page' => $i]))?>"><?= $i ?></a></li>
    <? } ?>
    <?php 
      if($page < $count_pages){
    ?>
    <li class="page-item"><a class="page-link" href="?<?=http_build_query(array_merge($_GET, ['page' => $page+1]))?>">Следующая</a></li>
    <?php } ?>
  </ul>
</nav>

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