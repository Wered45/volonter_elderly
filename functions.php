<?php


function aes_encrypt($data, $key, $method = 'AES-256-CBC') {
    $iv_length = openssl_cipher_iv_length($method);
    $iv = openssl_random_pseudo_bytes($iv_length);
    
    $encrypted = openssl_encrypt($data, $method, $key, OPENSSL_RAW_DATA, $iv);
    
    return base64_encode($iv . $encrypted);
}


function aes_decrypt($encrypted_data, $key, $method = 'AES-256-CBC') {
    $combined = base64_decode($encrypted_data);
    $iv_length = openssl_cipher_iv_length($method);
    $iv = substr($combined, 0, $iv_length);
    $encrypted = substr($combined, $iv_length);
    
    return openssl_decrypt($encrypted, $method, $key, OPENSSL_RAW_DATA, $iv);
}




function push_notifications_elderly($id_reques, $n){
    include 'conect.php';
    $request_sql = 'select * from requests join categories on categories.id_categor  = requests.id_categor
    where requests.id_reques = '.$id_reques;
    
    $request = $conect->query($request_sql)->fetch_assoc();
    $id_elderly = $request['id_elderly'];

    $elderly_sql = 'select * from elderly where id_elderly ='.$id_elderly;
    $elderly = $conect->query($elderly_sql)->fetch_assoc();

    $user_elderly_sql = 'select * from users where id_user = '.$elderly['id_user'];
    $elderly_user = $conect->query($user_elderly_sql)->fetch_assoc();
    if($n==1){
        $title = 'Волонтёр назначен';
        $message = $elderly_user['full_name'].'('.$request['name_categor'].') назначен на вашу заявку №'.$id_reques;
    }
    else if($n==2){
        $title = 'Заявка выполнена';
        $message = 'Заявка №'.$id_reques.' ('.$request['name_categor'].') выполнена. Пожалуйста, оставьте отзыв.';
    }else if($n==3){
        $title = 'Изменение статуса';
        $message = 'Заявка №'.$id_reques.' ('.$request['name_categor'].') перешла в статус «Выполняется»';
    }
    else if($n==4){
        $title = 'Изменение статуса';
        $message = 'Заявка №'.$id_reques.' ('.$request['name_categor'].') перешла в статус «Принято в работу»';
    }
    else if($n==5){
        $title = 'Изменение статуса';
        $message = 'Заявка №'.$id_reques.' ('.$request['name_categor'].') перешла в статус «Отмена»';
    }


    $id_user = $elderly_user['id_user'];

    $not_sql = 'insert into notifications (id_user,title,message) values ('.$id_user.',"'.$title.'", "'.$message.'")';
    $conect->query($not_sql);

}


function push_notifications_volunteer($id_reques, $n){
    include 'conect.php';
    $request_sql = 'select * from requests join categories on categories.id_categor  = requests.id_categor
    where requests.id_reques = '.$id_reques;
    $request = $conect->query($request_sql)->fetch_assoc();
    $id_volunteer = $request['id_volunteer'];

    $volunteer_sql = 'select * from volunteer where id_volunteer ='.$id_volunteer;
    $volunteer = $conect->query($volunteer_sql)->fetch_assoc();

    $user_volunteer_sql = 'select * from users where id_user = '.$volunteer['id_user'];
    $volunteer_user = $conect->query($user_volunteer_sql)->fetch_assoc();

    
    if($n==1){
        $title = 'Волонтёр назначен';
        $message = 'Вы были назначен на заявку №'.$id_reques.' ('.$request['name_categor'].')';
    }
    else if($n==2){
        $title = 'Вы прошли верификацию';
        $message = 'Ваш профиль успешно получил к полноценому достопу сайту';
    }else if($n==3){
        $title = 'Получили отзыв';
        $message = 'Заявка №'.$id_reques.' ('.$request['name_categor'].') Вы получили отзыв';
    }
    else if($n==4){
        $title = 'Причина отмены верификации';
        $message = ')';
    }
    else if($n==5){
         $title = '';
        $message = '';
    }


    $id_user = $volunteer_user['id_user'];

    $not_sql = 'insert into notifications (id_user,title,message) values ('.$id_user.',"'.$title.'", "'.$message.'")';
    $conect->query($not_sql);
}

function push_notifications_cordinator($id_reques, $n){
    include 'conect.php';
    $request_sql = 'select * from requests join categories on categories.id_categor  = requests.id_categor
    where requests.id_reques = '.$id_reques;
    $request = $conect->query($request_sql)->fetch_assoc();
    
    $sql_cordinators = 'select * from users where id_role = 3';
    $cordinators = $conect->query($sql_cordinators);

    

    while($cordinator = $cordinators->fetch_assoc()){

        
        
        if($n==1){
            $title = 'Новая заявка';
            $message = '№'.$id_reques.' пришла ('.$request['name_categor'].')';
        }
        else if($n==2){
            $volunteer_sql = 'select * from volunteer where id_volunteer ='.$request['id_volunteer'];
            $volunteer = $conect->query($volunteer_sql)->fetch_assoc();
            $title = 'Заявка выполнена';
            $message = 'Волонте '.$volunteer['full_name'].' выполни заявку ('.$request['name_categor'].')';
        }else if($n==3){
            $title = '';
            $message = '';
        }
        else if($n==4){
            $title = '';
            $message = '';
        }
        else if($n==5){
            $title = '';
            $message = '';
        }


        $not_sql = 'insert into notifications (id_user,title,message) values ('.$cordinator['id_user'].',"'.$title.'", "'.$message.'")';
        $conect->query($not_sql);
    }
}




function get_notitifications_count($id_user){
    include 'conect.php';
    $sql = 'select count(*) as len from notifications where id_user = '.$id_user. ' and is_read = 0';
    return $conect->query($sql)->fetch_assoc()['len'];
}


function get_avatar_volunter($id_user){
    include 'conect.php';
    $sql = 'select avatar from volunteer  where id_user  = '.$id_user;
    $volunter = $conect->query($sql)->fetch_assoc();
    return $volunter['avatar'];

}


function push_notifications_vol_cancellation($id_volonteer, $title, $message){
    include 'conect.php';

    $sql = 'select * from volunteer where id_volunteer ='.$id_volonteer;
    $id_user = $conect->query($sql)->fetch_assoc()['id_user'];

$not_sql = 'insert into notifications (id_user,title,message) values ('.$id_user.',"'.$title.'", "'.$message.'")';
        $conect->query($not_sql);
}