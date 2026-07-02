<?php
include '../temp/head.php';

if($_SESSION['id_role'] != 1){
    header('Location: /auto.php');
    exit;
}

$sql_elderly = 'select * from elderly
join users on elderly.id_user = users.id_user
where elderly.id_user = '.$_SESSION['id_user'];
$elderly = $conect->query($sql_elderly)->fetch_array();

if (isset($_POST['update'])) {
    $fio = $_POST['fio'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $adres = $_POST['adres'];
    $relative_contacts = $_POST['relative_contacts'];

    $sql_update = 'update elderly set age = "'.$age.'", relative_phone = "'.$relative_contacts.'" where id_user = '.$_SESSION['id_user'];
    $conect->query($sql_update);

    $sql_update = 'update users set full_name = "'.$fio.'", email = "'.$email.'", adres = "'.$adres.'", phone = "'.$phone.'"  where id_user = '.$_SESSION['id_user'];
    $conect->query($sql_update);
    header('Location: /elderly/personal.php');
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
            <h2>Мои данные</h2>
          </div>
          <div class="profile-body">
            <form method="post">
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-user text-success me-2"></i>ФИО</label>
                <input required type="text"  name="fio" class="form-control" value="<?= $elderly['full_name'] ?>">
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-calendar-alt text-success me-2"></i>Возраст</label>
                <input required type="number" name="age" class="form-control" value="<?= $elderly['age'] ?>">
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-phone text-success me-2"></i>Телефон</label>
                <input required type="tel" name="phone" class="form-control" value="<?= $elderly['phone'] ?>">
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-envelope text-success me-2"></i>Email</label>
                <input required type="email" name="email" class="form-control" value="<?= $elderly['email'] ?>">
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-map-marker-alt text-success me-2"></i>Адрес</label>
                <input required type="text" name="adres" class="form-control" value="<?= $elderly['adres'] ?>">
              </div>

              <div class="mb-3">
                <label class="form-label fw-semibold"><i class="fas fa-users text-success me-2"></i>Телефон родственника</label>
                <input type="tel" required name="relative_contacts" class="form-control" value="<?= $elderly['relative_phone'] ?>">
              </div>
              <hr>
              <button type="submit" name="update" class="text-light btn btn-save w-100"><i class="fas fa-save me-2"></i>Сохранить изменения</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php
include '../temp/footer.php';
?>