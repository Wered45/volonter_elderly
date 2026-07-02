<?php
include '../temp/headr.php';
if($_SESSION['id_role'] != 4){
    header('Location: /auto.php');
    exit;
}
?>
?>
<h2 class="text-center">Админ</h2>
<?php
include '../temp/footer.php';
?>