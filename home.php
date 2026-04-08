<?php 
session_start();
if (!isset($_SESSION['user']) || !isset($_SESSION['login_time'])) {
    header("Location: index.php");
    exit();
}
// include('./partials/header.php'); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <header><?php include_once './partials/header.php'?></header>
<div class="main">
    <div class="container">
        <h2> Welcomme <?php echo htmlspecialchars(stripslashes($_SESSION['user']));?> et vous êtes connectés à <?php echo date('H:i:s', htmlspecialchars(stripslashes($_SESSION['login_time'])));?></h2>

    </div>
</div>

</body>
</html>

