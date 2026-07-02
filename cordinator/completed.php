<?php
include '../temp/head.php';
if($_SESSION['id_role'] != 3){
    header('Location: /auto.php');
    exit;
}

$sql_requests = 'select 
requests.id_reques, requests.created_at, user_elderly.full_name as full_name_elderly, user_volonter.full_name as full_name_volonter, requests.completed_date, categories.name_categor,
requests.report_text, requests.photos_itog, requests.description, requests.created_at, requests.status from requests
left join volunteer on requests.id_volunteer = volunteer.id_volunteer
left join elderly on requests.id_elderly = elderly.id_elderly
left join users as user_elderly on elderly.id_user = user_elderly.id_user
left join users as user_volonter on volunteer.id_user = user_volonter.id_user
left join categories on requests.id_categor = categories.id_categor
where requests.status = "Выполнено"';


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
        <h3 class="fw-bold mb-3">Выполненые заявки</h3>
        
        <!-- ТАБЛИЦА ЗАЯВОК -->
        <div class="table-responsive" style = "overflow: auto">
          <table class="table table-requests" id="requestsTable">
            <thead>
              <tr>
                <th scope="col">№ заявки</th>
                <th scope="col">Дата</th>
                <th scope="col">Название категории</th>
                <th scope="col">Пожилой человек</th>
                <th scope="col">Что нужно было сделать</th>
                <th scope="col">Волонтёр</th>
                <th scope="col">Что выполнено</th>
                <th scope="col">Фото отчет</th>
                <th scope="col">Плановое дата</th>
                <th scope="col">Фактическое дата</th>
                <th scope="col">Статус</th>
              </tr>
            </thead>
            <tbody id="tableBody">
              <!-- Строка 1 - Ожидает назначения -->
               <?php while($row = $requests->fetch_assoc()){?>
            <tr data-status="waiting">
              <td scope="row"><?=$row['id_reques']?></td>
              <td scope="row"><?= date('d.m.Y  H:i', strtotime($row['created_at'])) ?></td>
              <td scope="row"><?=$row['name_categor']?></td>
              <td scope="row"><?=$row['full_name_elderly']?></td>
              <td scope="row"><?=$row['description']?></td>
              <td scope="row"><?=$row['full_name_volonter']?></td>
              <td scope="row"><?=$row['report_text']?></td>
              <td scope="row"><img src="<?=$row['photos_itog']?>" width="80px"></td>
              <td scope="row"><?= date('d.m.Y  H:i', strtotime($row['created_at'])) ?></td>
              <td scope="row"><?= date('d.m.Y  H:i', strtotime($row['completed_date'])) ?></td>
              <td scope="row"><?=$row['status']?></td>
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