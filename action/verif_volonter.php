<?php
session_start();
include '../conect.php';
include '../functions.php';
if (isset($_POST['otmena'])) {
    $id_volunteer = $_POST['id_volunteer'];
    $verif_volonter = $_POST['verif_volonter'];

    $sql = 'update volunteer set verif_volonter = "'.$verif_volonter.'", status_verif = "отклонена" where id_volunteer = "'.$id_volunteer.'"';
    $conect->query($sql);
    push_notifications_vol_cancellation($id_volunteer, 'Отмена в верификации', 'Причина отказа: '.$verif_volonter);
    header('Location: /admin/verification.php');
    exit;
}

?>