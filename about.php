<?php
session_start();
if(!isset($_SESSION['user'])){
    header('Location:index.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <header><?php include_once './partials/header.php'?></header>
    <h2>Mon projet PHP</h2>
    <p>Ce projet consiste à utiliser et essayer de maitriser les compétences suivantes en PHP: 
        <ul>
            <li>Session_start()</li>
            <li>Session_destroy()</li>
            <li>$_POST</li>
            <li>header("Location:...")</li>
            <li>include</li>
        </ul>
    </p>
</body>
</html>