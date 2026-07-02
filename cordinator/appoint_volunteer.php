<?php
include '../temp/head.php';
if($_SESSION['id_role'] != 3){
    header('Location: /auto.php');
    exit;
}

$sql = 'select * from requests
join categories on requests.id_categor = categories.id_categor
where id_reques = "'.$_GET['id_reques'].'"';
$requests = $conect->query($sql)->fetch_assoc();

$sql_volonter = 'select volunteer.*,users.* from 
volunteer
join users on users.id_user = volunteer.id_user
where volunteer.status_vol = 0
';




$volonter = $conect->query($sql_volonter);

$sql_raion = 'select work_district from volunteer group by work_district';
$raion = $conect->query($sql_raion);
$r_arrar = [];
while($row = $raion->fetch_assoc()){
  $r_arrar += explode(',', $row['work_district']);
}

if (isset($_GET['filtr'])) {
  $work_district = $_GET['work_district'];

  $sql = 'select * from volunteer
  join users on users.id_user = volunteer.id_user and work_district = "'.$work_district.'"';

  $volonter = $conect->query($sql);
}

if (isset($_POST['volonter'])) {
  $id_volunteer = $_POST['id_volunteer'];
  $id_reques = $_GET['id_reques'];
  
  $sql = 'update requests set id_volunteer = '.$id_volunteer.', status = "Волонтёр назначен" where id_reques = '.$id_reques;
  $conect->query($sql);

  //оповещение пожилому человеку

  push_notifications_elderly($id_reques, 1);
  push_notifications_volunteer($id_reques, 1);


  header('Location: /cordinator/purpose.php');
  exit;
}
?>
<section class="py-5 bg-soft-green" style="min-height: 80vh;">
  <div class="container">
<h2 class="text-center">Назначить волонтера на <?=$requests['name_categor']?></h2>

    <form method="get">
      <select name="work_district" class="form-select" aria-label="Default select example">
        <option selected>Выбрать район</option>
        <option value="Главная">Главная</option>
        <option value="Кировский">Кировский</option>
        <option value="Ленинский">Ленинский</option>
        <option value="Железнодорожный">Железнодорожный</option>
        <option value="Ворошиловский">Ворошиловский</option>
      </select> 
  <input type="hidden" name="id_reques" value='<?= $_GET['id_reques'] ?>'>
  <button type="submit" name="filtr" class="btn btn-dark">Найти</button>
</form>
    <div class="row">
      <div class="col-12">
        <!-- ТАБЛИЦА ЗАЯВОК -->
        <div class="table-responsive" style = "overflow: auto">
          <table class="table table-requests" id="requestsTable">
            <thead>
              <tr>
                <th scope="col">ФИО волонтера</th>
                <th scope="col">Скилс волонтера</th>
                <th scope="col">Район работы волонтера</th>
                <th scope="col">Время работы волонтер</th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody id="tableBody">
              <!-- Строка 1 - Ожидает назначения -->
               <?php while($row = $volonter->fetch_assoc()){?>
    <tr>
      <td scope="row"><?=$row['full_name']?></td>
      <td scope="row"><?=$row['skills']?></td>
      <td scope="row"><?=$row['work_district']?></td>
      <td scope="row"><?=$row['availability']?></td>
      <td scope="row"><form method="post">
    <input type="hidden" name="id_volunteer" value="<?=$row['id_volunteer']?>">
  <button type="submit" name="volonter" class="btn btn-success">Назначить</button>
</form></td>
    <?php } ?>
    </tr>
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

<table class="table">
  <thead>
    <tr>
      
    </tr>
  </thead>
  <tbody>
    
  </tbody>
</table>
<?php
include '../temp/footer.php';
?>