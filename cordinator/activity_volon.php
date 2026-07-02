<?php
include '../temp/head.php';
if($_SESSION['id_role'] != 3){
    header('Location: /auto.php');
    exit;
}

$sql_requests = 'select 
users.full_name,
sum(case when requests.status = "Выполнено" then 1 else 0 end) as count_1,
avg(reviews.rating) as rating
from volunteer
left join users on volunteer.id_user = users.id_user
left join requests on volunteer.id_volunteer = requests.id_volunteer
left join reviews on requests.id_reques  = reviews.id_requst
group by users.full_name
order by rating desc
';
$requests = $conect->query($sql_requests);
?>
<section class="py-5 bg-soft-green" style="min-height: 80vh;">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h3 class="fw-bold mb-3">Отчет активности волонтера</h3>
        
        <!-- ТАБЛИЦА ЗАЯВОК -->
        <div class="table-responsive" style = "overflow: auto">
          <table class="table table-requests" id="requestsTable">
            <thead>
              <tr>
                <th scope="col">ФИО волонтера</th>
                <th scope="col">Количетсво выполненых заявок</th>
                <th scope="col">Райтинг волонтера</th>
              </tr>
            </thead>
            <tbody id="tableBody">
              <!-- Строка 1 - Ожидает назначения -->
               <?php while($row = $requests->fetch_assoc()){?>
            <tr data-status="waiting">
              <td scope="row"><?=$row['full_name']?></td>
              <td><?= $row['count_1'] ?></td>
              <td><?= ($row['rating'] > 0 ? round($row['rating'], 1): 0) ?></td>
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