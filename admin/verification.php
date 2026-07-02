<?php
include '../temp/head.php';
if($_SESSION['id_role'] != 4){
    header('Location: /auto.php');
    exit;
}

$sql_volonter = 'select * from volunteer
left join users on volunteer.id_user = users.id_user
where status_verif = "новый"';
$volunter = $conect->query($sql_volonter);

if (isset($_POST['volon_verif'])) {
  $id_volunteer = $_POST['id_volunteer'];

  $sql_verif = 'update volunteer set status_verif = "подтверждена" where id_volunteer = "'.$id_volunteer.'"';
  $conect->query($sql_verif);
  header('Location: verification.php');
  exit;
}
?>

<section class="py-5 bg-soft-green" style="min-height: 80vh;">
  <div class="col-12">
        <?php if (isset($_SESSION['id_user']) && $_SESSION['id_role'] == 4) {?>
            <h2 class="fw-bold mb-3">Панель управления <?=$_SESSION['name_role']?></h2>
            <?php }?>
      </div>
  <h3 class="fw-bold mb-3"></i>Верификация</h3>
        <!-- ТАБЛИЦА ЗАЯВОК -->
        <div class="table-responsive">
          <table class="table table-requests" id="requestsTable">
            <thead>
              <tr>
                <th>ФИО волонтера</th>
                <th>Дата рождения</th>
                <th>Опыт</th>
                <th>Район работы</th>
                <th>Время и дни работы</th>
                <th>Паспортные данные</th>
                <th>Кем выдан</th>
                <th></th>
              </tr>
            </thead>
            <tbody id="tableBody">
                <?php while($row = $volunter->fetch_assoc()){?>
              <!-- Строка 1 - Ожидает назначения -->
              <tr data-status="waiting">
                <td><?=$row['full_name']?></td>
                <td><?=$row['date_birth']?></td>
                <td><?=$row['skills']?></td>
                <td><?=$row['work_district']?></td>
                <td><?=$row['availability']?></td>
                <td><? $passwort = aes_decrypt($row['passport_data'],$key_passport,$method_shifr);
                echo '**'.substr($passwort, 2, 5).'**';
                
                ?></td>
                <td><?=$row['passport_vudan']?></td>
                <td><form method="post">
                  <input type="hidden" name="id_volunteer" value="<?=$row['id_volunteer']?>">
                  <button name="volon_verif" class="btn btn-sm btn-outline-success rounded-pill btn-action cancel-btn"><i class="fas fa-times"></i> Подтвердить верификацию</button>
                  </form>
                  <button onclick="verif_volonter(<?= $row['id_volunteer'] ?>)" class="btn btn-sm btn-outline-danger rounded-pill btn-action cancel-btn" data-bs-toggle="modal" data-bs-target="#verif_otmena"><i class="fas fa-times"></i> Отказать в верификации</button>
                </td>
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