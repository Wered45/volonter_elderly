<?php
include '../temp/head.php';
if($_SESSION['id_role'] != 3){
    header('Location: /auto.php');
    exit;
}

$sql_requests = 'select * from requests
join elderly on requests.id_elderly = elderly.id_elderly
join users on elderly.id_user = users.id_user
join categories on requests.id_categor = categories.id_categor
where requests.preferred_time < NOW() - INTERVAL 5 day and requests.status = "Ожидает назначения"  ';
$requests = $conect->query($sql_requests);
?>
<section class="py-5 bg-soft-green" style="min-height: 80vh;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3 class="fw-bold mb-3">Просроченые заявки</h3>
        
        <!-- ТАБЛИЦА ЗАЯВОК -->
        <div class="table-responsive" style = "overflow: auto">
          <table class="table table-requests" id="requestsTable">
            <thead>
              <tr>
                <th scope="col">№ заявки</th>
                <th scope="col">Название категории помощи</th>
                <th scope="col">ФИО пожилого человека</th>
                <th scope="col">Описание помощи</th>
                <th scope="col">Дата создания</th>
                <th scope="col">Дней без назначения</th>
                <th scope="col"></th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody id="tableBody">
              <!-- Строка 1 - Ожидает назначения -->
               <?php while($row = $requests->fetch_assoc()){?>
            <tr data-status="waiting">
              <td scope="row"><?=$row['id_reques']?></td>
              <td scope="row"><?=$row['name_categor']?></td>
              <td scope="row"><?=$row['full_name']?></td>
              <td scope="row"><?=$row['description']?></td>
              <td scope="row"><?= date('d.m.Y  H:i', strtotime($row['created_at'])) ?></td>
              <td scope="row">
              <?php 
                  $date_1 = new DateTime($row['preferred_time']);
                  $current_date = new DateTime(date('Y-m-d H:i:s'));
                  $interval = $date_1->diff($current_date);
                  echo $interval->days;

                ?>

              </td>
              <?php if($row['status'] != "Завершена"){?>
              <td scope="row">
                <?php if ($row['status'] != "Отменена") {?>
          <a href="/cordinator/appoint_volunteer.php?id_reques=<?=$row['id_reques']?>" class="btn btn-success">Назначить</a></td>
          <?php }?>
              <td scope="row"><form method="post">
                <input type="hidden" name="id_reques" value="<?=$row['id_reques']?>">
        </form>
        <button onclick="requestId_elderly(<?= $row['id_reques'] ?>)" type="submit" name="delet" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#pricena_elderly">Отменить</button>
        </td>
        <?php } ?>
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