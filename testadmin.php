<?php 
include 'config.php';

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: adminlog.php");
}

?>


<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    

    <title>Admin Panel</title>

    <style>
      
                body {
                  background-image: url(img/c2.jpg);
                  background-size: cover;
                }

              /* Modify the background color */
         
              .navbar-expand-lg {
                  background-color: black;
              }
              /* Modify brand and text color */
         
              .navbar-expand-lg .navbar-brand,
              .navbar-expand-lg .navbar-text {
                  color: "#";
              }
          </style>
  </head>
  <body>
    


  <nav class="navbar navbar-expand-lg navbar-dark">
<a class="navbar-brand" href="index.php">
    <!--<img src="img/logoa.jpg" width="45" height="45" class="d-inline-block align-top" alt="">-->
    DASHBOARD
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <!--<li class="nav-item active dropdown">
        <a class="nav-link dropdown-toggle" href="#" style=font-family:Sylfaen id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Vehicles
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="#superbikes" style=font-family:Sylfaen>Super Bikes</a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="#commuters" style=font-family:Sylfaen>Commuter</a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="#scooters" style=font-family:Sylfaen>Scooter</a>
        </div>
      </li></li>

      <li class="nav-item active">
        <a class="nav-link" href="#" style=font-family:Sylfaen>Enquiries</a>
      

      <li class="nav-item active">
        <a class="nav-link" href="#regusers" style=font-family:Sylfaen></a>
      </li>-->
    
    </ul>
    <form class="form-inline">
    <?php echo "<h6 style='color:skyblue'>Hello, " . $_SESSION['username']  . "</h6>>"; ?><br>
    <!--<a href="#" class="btn  btn-sm btn-outline-success mr-1"  type="button">Account</a>-->
    <a href="logout.php" class="btn btn-sm btn-danger " type="button">Log out</a>
    
      </form>
      
</nav>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br>



  <div class="text-center">
      <div class="btn-group">
        <a href="adbookinglist.php" class="btn btn-lg btn-block  btn-light mr-1" type="button"><b>Bookings</b></a>
        <br><br>
        <a href="adminenq.php" class="btn btn-lg btn-block btn-light mr-1" type="button"><b>Enquiries</b></a>
        <br><br>
        <a href="adminregusrs.php" class="btn btn-lg btn-block btn-light mr-1" type="button"><b>Registered Users</b></a>
        <br><br>
        <a href="adminreg.php" class="btn btn-lg btn-block btn-danger mr-1" type="button"><b>Add new admin</b></a>
        <br><br>
        <a href="adminlist.php" class="btn btn-lg btn-block btn-primary mr-1" type="button"><b>Administrators</b></a>
      </div>
  </div>

    

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
  </body>
</html>