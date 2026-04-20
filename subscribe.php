<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    $check_query = "SELECT id FROM subscribers WHERE email = '$email'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) === 0) {
        $insert_query = "INSERT INTO subscribers (email) VALUES ('$email')";
        mysqli_query($conn, $insert_query);
    }
    
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}
?>