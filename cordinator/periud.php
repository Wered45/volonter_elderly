<?php
include '../temp/head.php';
if($_SESSION['id_role'] != 3){
    header('Location: /auto.php');
    exit;
}

$date_one = '';
$date_two = '';

if (isset($_GET['filtr'])) {
    $date_one = $_GET['date_one'];
    $date_two = $_GET['date_two'];
    
    $sql_requests = 'select 
    sum(case when requests.status = "волонтер назначен" then 1 else 0 end) as count_1,
        sum(case when requests.status = "Выполнено" then 1 else 0 end) as count_2,
    sum(case when requests.status = "Отменена" then 1 else 0 end) as count_3,
    sum(case when requests.status = "Выполняется" then 1 else 0 end) as count_4,
    count(*) as total_count
    from requests
join elderly on requests.id_elderly = elderly.id_elderly
join users on elderly.id_user = users.id_user
join categories on requests.id_categor = categories.id_categor
where requests.created_at between "'.$date_one.'" and "'.$date_two.'"';


$requests = $conect->query($sql_requests);


}else{
$sql_requests = 'select 
    sum(case when requests.status = "волонтер назначен" then 1 else 0 end) as count_1,
        sum(case when requests.status = "Выполнено" then 1 else 0 end) as count_2,
    sum(case when requests.status = "Отменена" then 1 else 0 end) as count_3,
    sum(case when requests.status = "Выполняется" then 1 else 0 end) as count_4,
    count(*) as total_count
    from requests
join elderly on requests.id_elderly = elderly.id_elderly
join users on elderly.id_user = users.id_user
join categories on requests.id_categor = categories.id_categor';

}




$requests = $conect->query($sql_requests);
?>
<section class="py-5 bg-soft-green" style="min-height: 80vh;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3 class="fw-bold mb-3">Заявки за период</h3>
        <form method="get">
          <div class="d-flex gap-3 justify-content-center align-items-center">
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Выбрать дату с</label>
                <input type="date" name="date_one" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Выбрать дату по</label>
                <input type="date" name="date_two" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
            </div>
        <button type="submit" name="filtr" class="btn btn-dark" style="height: 36px; ">Показать</button>
        </div>
        </form>
        <!-- ТАБЛИЦА ЗАЯВОК -->
        <div class="table-responsive" style = "overflow: auto">
          <table class="table table-requests" id="requestsTable">
            <thead>
              <tr>
                <th scope="col">Период</th>
                <th scope="col">Назначено</th>
                <th scope="col">Выполнено</th>
                <th scope="col">Отменено</th>
                <th scope="col">В работе</th>
              </tr>
            </thead>
            <?php if(isset($_GET['date_one']) && isset($_GET['date_two']) && $_GET['date_one'] != "" && $_GET['date_two'] != ""){ ?>
            <tbody id="tableBody">
              <!-- Строка 1 - Ожидает назначения -->
               <?php while($row = $requests->fetch_assoc()){?>
            <tr data-status="waiting">
              <td scope="row">
                <?php if($date_one != '' && $date_two != ''){ ?>
                <?= date('d.m.Y', strtotime($date_one)) ?> - <?= date('d.m.Y', strtotime($date_two)) ?>
                <?php }else{ ?>
                Все заявки
                <?php } ?>

              </td>
              <td scope="row"><?=$row['count_1']?></td>
              <td scope="row"><?=$row['count_2']?></td>
              <td scope="row"><?=$row['count_3']?></td>
              <td scope="row"><?=$row['count_4']?></td>
            </tr>
            <?php }?>
            </tbody>
            <?php } ?>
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