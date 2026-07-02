<?php
session_start();
include '../conect.php';
$id_events = $_POST['id_events'];

$sql = 'select * from events where id_events = '.$id_events;
$event = $conect->query($sql)->fetch_assoc();

echo json_encode($event);
?>