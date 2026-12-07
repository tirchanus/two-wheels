
<?php
    $con = mysqli_connect('localhost','root');

    if($con) {
        echo "Connection successful.";
    }
    else {
        echo "Connection failed.";
    }

    mysqli_select_db($con, 'bikerental');

    $vehicle = $_POST['vehicle'];
    $name = $_POST['fullname'];
    $number = $_POST['phone'];
    $ploc = $_POST['pickup'];
    $pkdate = $_POST['pdate'];
    $dodate = $_POST['ddate'];
    $dropsel = $_POST['seldrop'];
    $doloc = $_POST['dropoff'];

    $query = "INSERT INTO booking (vehicle,fullname,phone,pickup,pdate,ddate,diff_drop,dropoff,status) VALUES ('$vehicle','$name','$number','$ploc','$pkdate','$dodate','$dropsel','$doloc','')";

    mysqli_query($con,$query);
    header('location:confirm.html');

?>

