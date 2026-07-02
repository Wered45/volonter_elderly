<?php
session_start();
include '../conect.php';
$id_events = $_POST['id_events'];
$sql = 'select users.email from events 
join users on events.id_user = users.id_user';
$from = $conect->query($sql)->fetch_assoc()['email'];

$sql = 'select users.email from events
    join events_user on events_user.id_events = events.id_events
    join users on events_user.id_user = users.id_user';
$users = $conect->query($sql);
$subject = 'Уведомление на мероприятие';
$message = 'Приглашаем Вас принять участие в [Название мероприятия], которое состоится [Дата] в [Время].';
while($row = $users->fetch_assoc()){
    $to = $row['email'];
    $headers = 'MIME-Version: 1.0'.'\r\n';
    $headers .= "Content-type: text/html;charset=utf-8"."\r\n";
    $headers .= "From: ".$from.'\r\n';

    mail($to, $subject, $message, $headers);
}

$sql = 'insert into notifications (id_events) values ('.$id_events.')';

if($conect->query($sql)){
    echo 1;
}
else{
    echo 2;
}
?>