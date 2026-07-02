<?php
session_start();
include '../conect.php';
include '../functions.php';
if (isset($_POST['otmena'])) {
    $id_reques = $_POST['id_reques'];
    $reason_cancellation = $_POST['reason_cancellation'];

    $sql_update = 'update requests set reason_cancellation = "'.$reason_cancellation.'", status = "Отменена" where id_reques = "'.$id_reques.'"';
    $conect->query($sql_update);
    push_notifications_elderly($id_reques, 5);
    header('Location: /cordinator/purpose.php');
    exit;
}

?>