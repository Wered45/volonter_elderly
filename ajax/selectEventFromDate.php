<?php 
session_start();
include '../conect.php';
$date = $_POST['date'];
$id_user = $_SESSION['id_user'];
$sql = 'select * from events where date_start = "'.$date.'" and id_user = '.$id_user;

$events = $conect->query($sql);
$res = '<div class="row">';
$m = false;
while($row =$events->fetch_assoc()){
    $res .= '<div class="card">';
        $res .= '<div class="card-header"><h2>'.$row['name_events'].'</h2></div>';
        $res .= '<div class="card-body""><p>'.$row['opic'].'</p>';
        $res .= '<p><b>Дата начала: </b>'.$row['date_start'].'</p> <p><b>Время начала: </b>'.$row['time_start'].'</p>';
        $res .= '<p><b>Дата конца: </b>'.$row['date_end'].'</p> <p><b>Время конца: </b>'.$row['time_end'].'</p></div>';
        if($row['id_categori'] == 1){
        $users_sql = 'select * from events_user 
        join users on users.id_user = events_user.id_user where events_user.id_events = '.$row['id_events'];
        $users = $conect->query($users_sql);
        $res .= '<button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserEvent" onclick="add_user_modal('.$row['id_events'].')">Добавить участника</button>';
        $res .= '<h4>Участники мероприятия</h4>';
        
        $res .= '<table class="table"><tr><td>ФИО</td><td>EMail</td><td></td></tr>';
        $k = false;
        while($row_user = $users->fetch_assoc()){
            $k = true;
            $res .= ' 
                <tr><td>'.$row_user['fio'].'</td><td>'.$row_user['email'].'</td><td>
                    <button class="btn btn-danger" onclick="deleteUser(this, '.$row_user['id_user'].', '.$row_user['id_events'].')">Удалить</button>
                </td></tr>
            ';
        }
        if(!$k){
             $res .= ' 
                <tr><td colspan="3">Нет участников</td></tr>
            ';
        }
        $res .= '</table>';
        }

    $sql_push = 'select * from notifications where id_events = '.$row['id_events'];
    $push_select = $conect->query($sql_push)->fetch_assoc();
    $res .= '<div class="card-footer">
    <div class="row d-flex gap-3">
    <div>
    <form action="/action/event_delete.php" method="post">
    <input type="hidden" name="id_events" value="'.$row['id_events'].'">
    <button type="submit" name="delet"  class="btn btn-danger">Удалить</button>
    </form>
    </div>
        <div class="col-6"><button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#editEvent" onclick="ajax_load_event('.$row['id_events'].')">Редактировать</button></div>
         <div class="col-6">';
        if($push_select){
           $res .= '<p>Уведомления уже отправлены</p>';
        }else{
             $res .= '<p style="display: none" id="alert_push">Уведомления уже отправлены</p>';
            $res .= '<button id="btn_push" class="btn btn-primary" onclick="push_not('.$row['id_events'].')">Уведомления</button>';
        }
        
        
         $res .= '</div>

    </div>
    </div>
    ';
    $res .= '</div>';
    $m = true;
}


$sql_e = 'select * from events_user 
join events on events_user.id_events = events.id_events
where events.date_start = "'.$date.'" and events_user.id_user = '.$id_user;
$events_e = $conect->query($sql_e);
$res_e = '';
if($events_e->num_rows > 0){
    $res_e .= '<h3>Мероприятия на которые вас записали</h3>';
    $res_e .= '<div class="row">';
    while($row=$events_e->fetch_assoc()){
        $m=true;
         $res_e .= '<div class="card">';
        $res_e .= '<div class="card-header"><h2>'.$row['name_events'].'</h2></div>';
        $res_e .= '<div class="card-body""><p>'.$row['opic'].'</p>';
        $res_e .= '<p><b>Дата начала: </b>'.$row['date_start'].'</p> <p><b>Время начала: </b>'.$row['time_start'].'</p>';
        $res_e .= '<p><b>Дата конца: </b>'.$row['date_end'].'</p> <p><b>Время конца: </b>'.$row['time_end'].'</p></div>';
        $res_e .= '</div>';
    }
    $res_e .= '</div>';
}
echo $res_e;
if(!$m){
    $res .= '<div class="alert alert-success">Нет событий или мероприятий для данного дня!</div>';
}



$res .= '</div>';
echo $res;