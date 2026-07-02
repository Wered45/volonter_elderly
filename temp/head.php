<?php
session_start();
include  $_SERVER['DOCUMENT_ROOT'].'/functions.php';

include $_SERVER['DOCUMENT_ROOT'].'/conect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="/css/bootstrap.min.css" rel="stylesheet">
 <link href="/css/style.css" rel="stylesheet">
  <link rel="stylesheet" href="/fontawesome/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">  
    <title>Забота рядом — помощь пожилым людям в Ростове на Дону</title>
</head>
<body>
    <?php
    

    if (isset($_SESSION['id_user']) && $_SESSION['id_role'] == 1) {
        include $_SERVER['DOCUMENT_ROOT'].'/temp/nav_eldarly.php';
    }elseif(isset($_SESSION['id_user']) && $_SESSION['id_role'] == 2){
        include $_SERVER['DOCUMENT_ROOT'].'/temp/nav_volunteer.php';
    }elseif(isset($_SESSION['id_user']) && $_SESSION['id_role'] == 3){
        include $_SERVER['DOCUMENT_ROOT'].'/temp/nav_cordinator.php';
    }elseif(isset($_SESSION['id_user']) && $_SESSION['id_role'] == 4){
        include $_SERVER['DOCUMENT_ROOT'].'/temp/nav_admin.php';
    }elseif(isset($_SESSION['id_user']) && $_SESSION['id_role'] == 5){
        include $_SERVER['DOCUMENT_ROOT'].'/temp/nav_director.php';
    }else{
        include $_SERVER['DOCUMENT_ROOT'].'/temp/nav.php';
    }
    ?>