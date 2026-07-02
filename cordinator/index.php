<?php
include '../temp/headr.php';
if($_SESSION['id_role'] != 3){
    header('Location: /auto.php');
    exit;
}
?>
?>
<h2 class="text-center">Кординатор</h2>
<?php
include '../temp/footer.php';
?>