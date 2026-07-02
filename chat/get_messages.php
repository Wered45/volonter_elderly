<?php
session_start();
include '../conect.php';
$user_id = $_SESSION['id_user'];

$id_elderly = $_GET['id_elderly'];
$id_volonteer = $_GET['id_volunteer'];

// Получаем ID заявки из GET-параметра
$request_id = 0;
if (isset($_GET['id_request'])) {
    $request_id = $_GET['id_request'];
}


if ($request_id == 0) {
    echo json_encode([]);
}

// Проверка, имеет ли пользователь доступ к этой заявке
$sql= "SELECT id_elderly, id_volunteer FROM requests WHERE id_reques = $request_id";
$result= $conect->query($sql);
$row = $result->fetch_assoc();


$sql_1= "SELECT id_user FROM elderly WHERE id_elderly  = $id_elderly";
$result_1= $conect->query($sql_1);
$row_elderly  = $result_1->fetch_assoc();


$sql_2= "SELECT id_user FROM volunteer WHERE id_volunteer   = $id_volonteer";
$result_2= $conect->query($sql_2);
$row_volonteer = $result_2->fetch_assoc();


// Проверяем доступ
$has_access = false;
if ($row) {
    if ($row_elderly['id_user'] == $user_id) {
        $has_access = true;
    }
    if ($row_volonteer['id_user'] == $user_id) {
        $has_access = true;
    }
}





if (!$has_access) {
    echo json_encode([]);
    $conect->close();
    
}
// Помечаем входящие сообщения как прочитанные
$sql = "SELECT messages.id_mes, messages.message,  DATE_FORMAT(messages.created_at, '%d.%m.%Y %H:%i') as message_date, users.full_name, users.id_role FROM messages JOIN users ON messages.id_from_user  = users.id_user  WHERE messages.id_request = $request_id  ORDER BY messages.created_at ASC";


$result = $conect->query($sql);



$messages = array();
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}


// Помечаем входящие сообщения как прочитанные
$sql_update = "UPDATE messages SET is_read = 1 
               WHERE messages.id_request  = $request_id AND messages.id_to_user  = $user_id";
$conect->query($sql_update);

$conect->close();

header('Content-Type: application/json');
echo json_encode($messages); //$messages— это массив PHP (с сообщениями из базы данных), json_encode() — превращает массив PHP в строку JSON
                              //echo — отправляет эту строку в браузер


?>