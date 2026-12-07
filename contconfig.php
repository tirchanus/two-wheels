<?php
   include 'config.php';

    mysqli_select_db($conn, 'bikerental');

    $name = $_POST['name'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $msg = $_POST['message'];

    $query = "INSERT INTO visitors (name,email,number,message) VALUES ('$name','$email','$number','$msg')";

    mysqli_query($conn,$query);
    header('location:thankyou.html');

?>