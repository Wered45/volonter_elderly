<?php
session_start();
include '../conect.php';
if (isset($_POST['coment_pfoto'])) {
    $id_reques = $_POST['id_reques'];
    $report_text = $_POST['report_text'];

 
     //$uploadDir = '/uploads/';
     if($_FILES['photos_itog']['tmp_name'] != ''){
     $p_t = '/uploads/';
     $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';
      if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = basename($_FILES['photos_itog']['name']);
        $fileSize = $_FILES['photos_itog']['size'];
        $fileTmp = $_FILES['photos_itog']['tmp_name'];
        $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $newFileName = uniqid() . '.' . $fileType;
        $uploadPath = $uploadDir . $newFileName;
        $uploaTmp = $p_t . $newFileName;

        if (move_uploaded_file($fileTmp, $uploadPath)) {

               $sql = 'update requests set  report_text = "'.$report_text.'", photos_itog = "'.$uploaTmp.'", status = "Выполнено", completed_date = NOW() where id_reques = "'.$id_reques.'"';
               $conect->query($sql);
        }
     }else{


         $sql = 'update requests set  report_text = "'.$report_text.'", status = "Выполнено", completed_date = NOW() where id_reques = "'.$id_reques.'"';
        $conect->query($sql);
     }
    header('Location: /volunteer/current_applications.php');
    exit;
}

?>