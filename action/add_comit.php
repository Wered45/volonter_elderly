<?php
session_start();
include '../conect.php';
if (isset($_POST['comit'])) {
    $id_reques = $_POST['id_reques'];
    $comment = $_POST['comment'];
    $rating = $_POST['rating'];

    $sql = 'insert into reviews (id_requst, id_user_from, comment, rating) values ("'.$id_reques.'", "'.$_SESSION['id_user'].'", "'.$comment.'", "'.$rating.'")';
   
    $conect->query($sql);
    header('Location: /elderly/orders.php');
    exit;
}

?>