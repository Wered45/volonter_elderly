<?php
include '../temp/head.php';
if($_SESSION['id_role'] != 4){
    header('Location: /auto.php');
    exit;
}

if (isset($_POST['categories'])) {
    $name_categor = $_POST['name_categor'];

    $sql = 'insert into categories (name_categor) values ("'.$name_categor.'")';
    $conect->query($sql);
    header('Location: category_management.php');
    exit;
}

$sql_categories = 'select * from categories';
$categories = $conect->query($sql_categories);

if (isset($_POST['delet'])) {
  $id_categor = $_POST['id_categor'];

  $sql_delet = 'delete from categories where id_categor = "'.$id_categor.'"';
  $conect->query($sql_delet);
  header('Location: category_management.php');
  exit;
}
?>
<section class="py-5 bg-soft-green" style="min-height: 80vh; display: flex; align-items: center;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-10 col-lg-8 col-xl-7">
        <div class="profile-card">
          <div class="profile-header">
            <i class="fas fa-user-circle fa-3x mb-2"></i>
            <h2>Управление категориями</h2>
          </div>
          <div class="profile-body">
            <form method="post">
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-user text-success me-2"></i>Название категории</label>
                <input required type="text" name="name_categor" class="form-control">
              </div>
              <hr>
              <button type="submit" name="categories" class="text-light btn btn-save w-100"><i class="fas fa-save me-2"></i>Добавить новую категорию</button>
            </form>
          </div>
        </div>
      </div>

      <div class="table-responsive">
          <table class="table table-requests" id="requestsTable">
            <thead>
              <tr>
                <th>Название категории</th>
                <th></th>
                <th></th>
              </tr>
            </thead>
            <tbody id="tableBody">
                <?php while($row = $categories->fetch_assoc()){
                  $sql_req = 'select * from requests
                  where id_categor = "'.$row['id_categor'].'"';
                  $req = $conect->query($sql_req);
                  $check_ = false;
                  ?>
              <!-- Строка 1 - Ожидает назначения -->
              <tr data-status="waiting">
                <td><?=$row['name_categor']?></td>
                <td>
                  <ul>
                   
                  <?php  while($erq = $req->fetch_assoc()){?>
                  <?php $check_ = true; ?>
                  <?php }?>
                  </ul>
                </td>
                <td>
                  <button onclick="categortId(<?= $row['id_categor'] ?>, '<?=$row['name_categor']?>')" name="update" class="btn btn-sm btn-outline-success rounded-pill btn-action cancel-btn" data-bs-toggle="modal" data-bs-target="#update_catigore"><i class="fas fa-times"></i> Изменить</button>
                    <form method="post">
                      <input type="hidden" name="id_categor" value="<?=$row['id_categor']?>">
                  <?php if(!$check_) {?>
                  <button name="delet" class="btn btn-sm btn-outline-danger rounded-pill btn-action cancel-btn"><i class="fas fa-times"></i> Удалить</button>
                  <?php } ?>  
                </form>
                </td>
               </tr>
               <?php }?>
            </tbody>
          </table>
        </div>
    </div>
  </div>
</section>
<?php
include '../temp/footer.php';
?>