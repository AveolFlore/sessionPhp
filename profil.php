<?php
session_start();
if (!isset($_SESSION['user']) || !isset($_SESSION['age']) || !isset($_SESSION['genre'])) {
    header("Location: index.php");
    exit();
}
// include('./partials/header.php')

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <header><?php include_once './partials/header.php'?></header>

<div class="container">
    <h2> Profil utilisateur</h2>
    <p><strong>Nom :</strong> <?php echo htmlspecialchars(stripslashes($_SESSION['user']));?> </p>
    <p><strong>Âge :</strong> <?php echo htmlspecialchars(stripslashes($_SESSION['age']));?> </p>
    <p><strong>Genre :</strong> <?php echo htmlspecialchars(stripslashes($_SESSION['genre']));?> </p>
    <p>Les informations utilisateur simulées</p>
</div>

</body>
</html>