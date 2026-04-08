<?php
session_start();

$users = [
    ['username' => "Admin", 'email' => 'admin@gmail.com','password' =>'1234','age' =>'22 ans', 'genre' => 'M'],
    ['username' => "User", 'email' => 'user@gmail.com','password' =>'12345','age' =>'23 ans', 'genre' => 'M'],
    ['username' => "Gest", 'email' => 'gest@gmail.com','password' =>'12346','age' =>'25 ans', 'genre' => 'M'],
];

$userName =trim($_POST["name"]);
$email = trim($_POST["email"]);
$password = trim($_POST["password"]);

$isValidUser = false;

foreach ($users as $user) {
    if (
        $user['username'] === $userName &&
        $user['email'] === $email &&
        $user['password'] === $password
    ) {
        $_SESSION['user'] = $userName;
        $_SESSION['age'] = $user['age'];
        $_SESSION['genre'] = $user['genre'];
        $_SESSION['login_time'] = time();
        header('Location: home.php');
        exit();
    }
}

// erreur
$_SESSION['error'] = "Identifiants incorrects";
header("Location: index.php");
exit();
?>


