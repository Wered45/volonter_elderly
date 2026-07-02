<?php
session_start();
include '../conect.php';
include '../functions.php';
if (isset($_POST['ptince'])) {
    $id_reques = $_POST['id_reques'];
    $id_elderly = $_POST['id_elderly'];
    $reason_cancellation = $_POST['reason_cancellation'];

    $sql = 'insert into reason_refusal (id_reques, id_elderly, reason_cancellation) values ("'.$id_reques.'", "'.$id_elderly.'", "'.$reason_cancellation.'")';
    $conect->query($sql);

    $sql = 'update requests set status = "Отменена", id_volunteer = null where id_reques = "'.$id_reques.'"';
    $conect->query($sql);

        push_notifications_elderly($id_reques, 5);


    header('Location: /cordinator/purpose.php');
    exit;
}

?>