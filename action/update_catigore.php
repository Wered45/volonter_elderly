<?php
session_start();
include '../conect.php';
if (isset($_POST['update'])) {
    $id_categor = $_POST['id_categor'];
    $name_categor = $_POST['name_categor'];

    $sql = 'update categories set name_categor = "'.$name_categor.'" where id_categor = "'.$id_categor.'"';
   
    $conect->query($sql);
    header('Location: /admin/category_management.php');
    exit;
}

?>