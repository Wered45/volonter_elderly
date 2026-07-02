<?php
include '../temp/headr.php';
if($_SESSION['id_role'] != 2){
    header('Location: /auto.php');
    exit;
}
?>
<h2 class="text-center">Волонтер</h2>
<?php
include '../temp/footer.php';
?>