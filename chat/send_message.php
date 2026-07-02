<?php
session_start();
include '../conect.php';

$user_id = $_SESSION['id_user'];
$user_role = $_SESSION['id_role'];

$request_id = 0;
$message = '';

if (isset($_POST['request_id'])) {
    $request_id = $_POST['request_id'];
}
if (isset($_POST['message'])) {
    $message =$_POST['message'];
}


if ($request_id == 0 or $message == '') {
    echo json_encode([]);
    exit;
}



$to_user_id = 0;




if ($user_role == 2) {
   
    $result = $conect->query("SELECT id_volunteer FROM requests WHERE id_reques  = $request_id");
     
    if ($result) {
        $row = $result->fetch_assoc();
        

        if ($row) {
            
            $sql_2= "SELECT id_user FROM volunteer WHERE id_volunteer   = ".$row['id_volunteer'];
            $result_2= $conect->query($sql_2);
            $row_volonteer = $result_2->fetch_assoc();

            $to_user_id = $row_volonteer['id_user'];
        }
    }
} else {
    $result = $conect->query("SELECT id_elderly FROM requests WHERE id_reques  = $request_id");
    if ($result) {
        $row = $result->fetch_assoc();
        

         
        if ($row) {
            $sql_1= "SELECT id_user FROM elderly WHERE id_elderly  = ".$row['id_elderly'];
           
            $result_1= $conect->query($sql_1);
            $row_elderly  = $result_1->fetch_assoc();
            

            $to_user_id = $row_elderly['id_user'];
            
        }
    }
}





if ($to_user_id == 0) {
    echo json_encode([]);
    $conect->close();
    exit;
}

$sql = "INSERT INTO messages (id_request , id_from_user , id_to_user , message) VALUES ($request_id, $user_id, $to_user_id, '$message')";


$success = $conect->query($sql);

$conect->close();

echo json_encode([]);
?>