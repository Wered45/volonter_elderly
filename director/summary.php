<?php
include '../temp/head.php';
if($_SESSION['id_role'] != 5){
    header('Location: /auto.php');
    exit;
}


if (isset($_GET['filtr'])) {
  $date_one = $_GET['date_one'];
  $date_two = $_GET['date_two'];

  if ($date_one != "" && $date_two != "") {
    $sql_requests = 'select requests.id_reques, DATE_FORMAT(requests.created_at, "%d.%m.%Y") as date_from, user_elderly.full_name as full_name_elderly, user_volonter.full_name as full_name_volonter, DATE_FORMAT(requests.completed_date, "%d.%m.%Y") as date_to, categories.name_categor,
reviews.comment from requests
left join volunteer on requests.id_volunteer = volunteer.id_volunteer
left join elderly on requests.id_elderly = elderly.id_elderly
left join users as user_elderly on elderly.id_user = user_elderly.id_user
left join users as user_volonter on volunteer.id_user = user_volonter.id_user
left join categories on requests.id_categor = categories.id_categor
left join reviews on requests.id_reques = reviews.id_requst
where requests.completed_date >= "'.$date_one.'" and requests.completed_date <= "'.$date_two.'"
order by requests.created_at desc

';    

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

  }else{
    echo '<p class="alert alert-danger text-center" role="alert">Выберите диапозон!</p>';
  }
}
?>
<section class="py-5 bg-soft-green" style="min-height: 80vh;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3 class="fw-bold mb-3">Сводный отчет</h3>
        <form method="get">
          <div class="d-flex gap-3 justify-content-center align-items-center">
            <div class="">
                <label for="exampleInputEmail1" class="form-label">Выбрать дату с</label>
                <input type="date" name="date_one" value="<?= (isset($_GET['date_one'])?$_GET['date_one']:'') ?>" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
            </div>
            <div class="">
                <label for="exampleInputEmail1" class="form-label">Выбрать дату по</label>
                <input type="date" name="date_two" value="<?= (isset($_GET['date_two'])?$_GET['date_two']:'') ?>" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
            </div>
        <button type="submit" name="filtr" class="btn btn-success">Показать</button>
        </div>
        </form>
        <?php if(isset($_GET['date_one']) && isset($_GET['date_two']) && $_GET['date_one'] != "" && $_GET['date_two'] != ""){ ?>
        <div class="text-center mt-3">
          <p class="alert alert-success" role="alert">
            Вы выбрали периуд с <?= date('d.m.Y', strtotime($_GET['date_one'])) ?> по <?= date('d.m.Y', strtotime($_GET['date_two'])) ?>
          </p> 
        </div>
        <?php } ?>
        <!-- ТАБЛИЦА ЗАЯВОК -->
        <div class="table-responsive mt-3" style = "overflow: auto">
          <table class="table table-requests" id="requestsTable">
            <thead>
              <tr>
                <th scope="col">№ заявки</th>
                <th scope="col">Дата создания</th>
                <th scope="col">ФИО пожилого клиента</th>
                <th scope="col">Название категории помощи</th>
                <th scope="col">ФИО волонтера</th>
                <th scope="col">Дата выполнения</th>
                <th scope="col">Срок (дней)</th>
                <th scope="col">Отзыв</th>
              </tr>
            </thead>
            <?php if(isset($_GET['date_one']) && isset($_GET['date_two']) && $_GET['date_one'] != "" && $_GET['date_two'] != ""){ ?>
            <tbody id="tableBody">
              <!-- Строка 1 - Ожидает назначения -->
               <?php while($row = $requests->fetch_assoc()){?>
            <tr data-status="waiting">
              <td scope="row"><?=$row['id_reques']?></td>
              <td scope="row"><?=$row['date_from']?></td>
              <td scope="row"><?=$row['full_name_elderly']?></td>
              <td scope="row"><?=$row['name_categor']?></td>
              <td scope="row"><?=$row['full_name_volonter']?></td>
              <td scope="row"><?=$row['date_to']?></td>
              <td scope="row">
                <?php 
                    if($row['date_from'] != '' && $row['date_to'] != ''){
                        $date1 = new DateTime($row['date_from']);
                        $date2 = new DateTime($row['date_to']);

                        $days = $date1->diff($date2)->days;
                        echo $days;
                    }
                ?>
              </td>
              <td scope="row"><?=$row['comment']?></td>
            </tr>
            <?php }?>
            </tbody>
            <?php } ?>
          </table>
          
        </div>
        <?php if(isset($_GET['date_one']) && isset($_GET['date_two']) && $_GET['date_one'] != "" && $_GET['date_two'] != ""){ ?>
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
<?php } ?>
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