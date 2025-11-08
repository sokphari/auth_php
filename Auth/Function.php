<?php
error_reporting(E_ALL);
session_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("../connection.php");
include("../MoveFile/moveFile.php");
function Register($con)
{
    $name = htmlspecialchars($_POST['name']);
    if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $email = $_POST['email'];
    }
    $password = password_hash(htmlspecialchars($_POST['password']), PASSWORD_BCRYPT);
    $profile = Movefile('profile');
    $sql = "INSERT INTO `users` (`username`, `email`, `password`, `profile`) VALUES ('$name', '$email', '$password', '$profile')";
    if ($con->query($sql)) {
        echo '<script>window.location.href="Login.php";</script>';
    }
}
function Login($con)
{
    if(filter_var($_POST['email'],FILTER_VALIDATE_EMAIL)){
        $email = $_POST['email'];
    }
    // $password = $_POST['password'];
    $password = password_hash(htmlspecialchars($_POST['password']),PASSWORD_BCRYPT);
    $select = "SELECT email, password, role FROM users WHERE email='$email'";
    $res = $con->query($select);
    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['is_login'] = $email;
            $_SESSION['role'] = $user['role'];
            if ($user['role'] != 0) {
                echo '<script>window.location.href="../backend/index.php";</script>';
            } else {
                echo '<script>window.location.href="../Frontend/index.php";</script>';
            }
        }
    }
}
if (isset($_POST['submitRegister'])) {
    global $con;
    Register($con);
}
if(isset($_POST['submitLogin'])){
    global $con;
    Login($con);
}

?>