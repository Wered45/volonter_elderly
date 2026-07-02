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
where requests.id_volunteer is null and requests.status = "Ожидает назначения" ';
$requests = $conect->query($sql_requests);
?>
<section class="py-5 bg-soft-green" style="min-height: 80vh;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <?php if (isset($_SESSION['id_user']) && $_SESSION['id_role'] == 3) {?>
            <h2 class="fw-bold mb-3">Панель управления <?=$_SESSION['name_role']?></h2>
            <?php }?>
      </div>
      <div class="col-12">
        <h3 class="fw-bold mb-3">Новые заявки</h3>
        
        <!-- ТАБЛИЦА ЗАЯВОК -->
        <div class="table-responsive" style = "overflow: auto">
          <table class="table table-requests" id="requestsTable">
            <thead>
              <tr>
                <th scope="col">ФИО пожилого человека</th>
                <th scope="col">Телефон</th>
                <th scope="col">Название категории помощи</th>
                <th scope="col">Описание помощи</th>
                <th scope="col">Дата и время</th>
                <th scope="col">Адрес</th>
                <th scope="col">Фото</th>
                <th scope="col">Статус</th>
                <th scope="col"></th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody id="tableBody">
              <!-- Строка 1 - Ожидает назначения -->
               <?php while($row = $requests->fetch_assoc()){?>
            <tr data-status="waiting">
              <td scope="row"><?=$row['full_name']?></td>
              <td scope="row"><?=$row['phone']?></td>
              <td scope="row"><?=$row['name_categor']?></td>
              <td scope="row"><?=$row['description']?></td>
              <td scope="row"><?=$row['preferred_time']?></td>
              <td scope="row"><?=$row['adres']?></td>
              <td scope="row"><?php if ($row['photos'] != '') {?><img src="<?=$row['photos']?>" width="130px"><?php }?></td>
              <td scope="row"><?=$row['status']?></td>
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