<?php
include '../temp/head.php';
if($_SESSION['id_role'] != 5){
    header('Location: /auto.php');
    exit;
}



$sql_categor = 'select 
categories.name_categor, 
count(*) as count_requests,
sum(case when requests.status = "отменена" then 1 else 0 end) as count_c
from categories
left join requests on categories.id_categor  = requests.id_categor
group by categories.name_categor
order by count_requests desc
';

$sql = 'select count(*) as total from requests';

if (isset($_GET['filtr'])) {
    $date_one = $_GET['date_one'];
    $date_two = $_GET['date_two'];

    $sql_categor = 'select 
categories.name_categor, 
count(*) as count_requests,
sum(case when requests.status = "отменена" then 1 else 0 end) as count_c
from categories
left join requests on categories.id_categor  = requests.id_categor

where requests.created_at between "'.$date_one.'" and "'.$date_two.'"

group by categories.name_categor
order by count_requests desc
';
}
$categor = $conect->query($sql_categor);



$total_requests = $conect->query($sql)->fetch_assoc()['total'];
?>
<section class="py-5 bg-soft-green" style="min-height: 80vh;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3 class="fw-bold mb-3">Востребованные категории</h3>
        <form method="get" class="mb-3">
          <div class="d-flex gap-3 justify-content-center align-items-center">
            <div class="">
                <label for="exampleInputEmail1" class="form-label">Выбрать дату с</label>
                <input type="date" name="date_one" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
            </div>
            <div class="">
                <label for="exampleInputEmail1" class="form-label">Выбрать дату по</label>
                <input type="date" name="date_two" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
            </div>
        <button type="submit" name="filtr" class="btn btn-success">Показать</button>
        </div>
<?php if(isset($_GET['date_one']) && isset($_GET['date_two']) && $_GET['date_one'] != "" && $_GET['date_two'] != ""){ ?>
        <div class="text-center mt-3">
          <p class="alert alert-success" role="alert">
            Вы выбрали периуд с <?= date('d.m.Y', strtotime($_GET['date_one'])) ?> по <?= date('d.m.Y', strtotime($_GET['date_two'])) ?>
          </p> 

        </div>
        <?php } ?>
        </form>
        <!-- ТАБЛИЦА ЗАЯВОК -->
        <div class="table-responsive" style = "overflow: auto">
          <table class="table table-requests" id="requestsTable">
            <thead>
              <tr>
                <th scope="col">Название категории помощи</th>
                <th scope="col">Количество заявок</th>
                <th scope="col">% от все заявок</th>
                <th scope="col">Количество отмененных</th>
              </tr>
            </thead>
            <?php if(isset($_GET['date_one']) && isset($_GET['date_two']) && $_GET['date_one'] != "" && $_GET['date_two'] != ""){ ?>
            <tbody id="tableBody">
              <!-- Строка 1 - Ожидает назначения -->
               <?php while($row = $categor->fetch_assoc()){?>
            <tr data-status="waiting">
              <td scope="row"><?=$row['name_categor']?></td>
              <td><?= $row['count_requests'] ?></td>
              <td><?= (round(($row['count_requests']/$total_requests)*100,2) ) ?></td>
              <td><?= $row['count_c'] ?></td>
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