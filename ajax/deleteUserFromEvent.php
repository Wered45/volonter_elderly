<?php
session_start();
include '../conect.php';
$id_events = $_POST['id_event'];
$id_user = $_POST['id_user'];

$sql = 'delete from events_user where id_events = "'.$id_events.'" and id_user = "'.$id_user.'"';
$conect->query($sql);
echo 1;
?>