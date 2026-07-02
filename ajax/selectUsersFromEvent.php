<?php
session_start();
include '../conect.php';
$id_events = $_POST['id_events'];

$sql = 'select events_user.id_user, users.fio from events_user left join users on events_user.id_user = users.id_user  where events_user.id_events = '.$id_events;
$sql = $conect->query($sql);
$users = [];
while($row = $sql->fetch_assoc()){
    $users[] = $row['id_user'];
}


$sql_1 = 'select id_user, fio from users where id_user != '.$_SESSION['id_user'];
$sql_1 = $conect->query($sql_1);
$users_all = [];
while($row = $sql_1->fetch_assoc()){
    $users_all[] = [$row['id_user'], $row['fio']];
}

$u = [$users, $users_all];



echo json_encode($u);
?>