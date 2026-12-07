<?php 

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: loginpage.php");
}

?>

      <!DOCTYPE html>
      <html lang="en">
        <head>
        <title>Arthrax Bike Rentals</title>
              <meta charset="UTF-8">
              <meta http-equiv="X-UA-Compatible" content="IE=edge">
              <meta name="viewport" content="width=device-width, initial-scale=1.0">
              <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
              <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
              <link rel="stylesheet" href="css/index.css">

         <style>
              /* Modify the background color */
         
              .navbar-expand-lg {
                  background-color: black;
              }
              /* Modify brand and text color */
         
              .navbar-expand-lg .navbar-brand,
              .navbar-expand-lg .navbar-text {
                  color: #;
              }
          </style>

        </head>


<body>

<nav class="navbar navbar-expand-lg navbar-dark ">
<a class="navbar-brand" href="#" style=font-family:magneto>
    <img src="img/logoa.jpg" width="45" height="45" class="d-inline-block align-top" alt="">
     Arthrax Bike Rentals
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="btn btn-sm btn-outline-warning" href="booking.html" style=font-family:Sylfaen>Book Now <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item active dropdown">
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
      </li>
      <li class="nav-item active">
        <!--<a class="nav-link" href="#" style=font-family:Sylfaen>Tariff</a>
      </li>-->
      <li class="nav-item active">
        <a class="nav-link" href="contactus.php" style=font-family:Sylfaen>Contact us</a>
      </li>
    </ul>
    
   
    <form class="form-inline">
   <?php echo "<h6 style='color:gold'>Hello, " . $_SESSION['username']  . "</h6>>"; ?>
    <!--<a href="#" class="btn  btn-sm btn-outline-success mr-1"  type="button">Account</a>-->
    <a href="logout.php" class="btn btn-sm btn-danger " type="button">Log out</a>
    
      </form>
      
</nav>




<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
  <ol class="carousel-indicators">
    <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
    <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
  </ol>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img class="img-fluid" src="img/corousel/duca.jpg" alt="Img error">
    </div>
    <div class="carousel-item">
      <img class="img-fluid" src="img/corousel/bmw.jpg" alt="Img error">
    </div>
    <div class="carousel-item">
      <img class="img-fluid" src="img/corousel/fbn.jpg" alt="img error">
    </div>
  </div>
  <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="sr-only">Previous</span>
  </a>
  <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="sr-only">Next</span>
  </a>
</div>

<form>
  <a href="#.php" class="btn btn-danger btn-lg btn-block" type="button">BOOK NOW</a>
  </form>




  <a id="superbikes">
  <section class="my-4">
    <div class="py-4">
        <h2 class="text-center"><b>Super Bikes</b></h2>
    </div>

    <div class="container-fluid">
        <div class="row">
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/sb/goldwing.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">Honda GOLDWING</figcaption>
      </figure>
    </div>
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/sb/fb.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">Honda FIREBLADE</figcaption>
      </figure>
    </div>
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/sb/z900.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">Kawasaki Z900</figcaption>
      </figure>
        
    </div>
    </div>
    </div>

    <div class="container-fluid">
        <div class="row">
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/sb/s1000.jpg" width="400" height="500"  class="img-fluid pb-3">
        <figcaption class="text-center">BMW S1000R</figcaption>
      </figure>
      </div>
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/sb/streettriple.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">Triumph STREET TRIPLE RS</figcaption>
      </figure>
    </div>
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/sb/v4.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">Ducati PANIGALE V4</figcaption>
      </figure>
    </div>
    </div>
    </div>
  <section>
  </a>


  <form>
  <a href="#" class="btn btn-light btn-lg btn-block" type="button">View more>></a>
  </form>



  <a id="commuters">
  <section class="my-4">
    <div class="py-4">
        <h2 class="text-center"><b>Commuters</b></h2>
    </div>

    <div class="container-fluid">
        <div class="row">
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img\com\fz.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">Yamazha FZ-S</figcaption>
      </figure>
    </div>
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/com/p150.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">Bajaj PULSAR 150</figcaption>
      </figure>
    </div>
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/com/d125.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">KTM DUKE 125</figcaption>
      </figure>
    </div>
    </div>
    </div>

    <div class="container-fluid">
        <div class="row">
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/com/uni.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">Honda CB UNICORN 160</figcaption>
      </figure>
    </div>
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/com/avenger.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">Bajaj AVENGER</figcaption>
      </figure>
    </div>
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/com/glamour.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">Hero GLAMOUR</figcaption>
      </figure>
    </div>
    </div>
    </div>
  <section>
  </a>

  <form>
  <a href="#" class="btn btn-light btn-lg btn-block" type="button">View more>></a>
  </form>


  <a id="scooters">
  <section class="my-4">
    <div class="py-4">
        <h2 class="text-center"><b>Scooters</b></h2>
    </div>

    <div class="container-fluid">
        <div class="row">
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/sco/activa.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">Honda ACTIVA 6G</figcaption>
      </figure>
    </div>
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/sco/dio.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">Honda DIO</figcaption>
      </figure>
    </div>
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/sco/pleasure.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">Hero PLEASURE</figcaption>
      </figure>
 
    </div>
    </div>
    </div>

    <div class="container-fluid">
        <div class="row">
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/sco/jupiter.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">TVS JUPITER</figcaption>
      </figure>
    </div>
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/sco/ntorq.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">TVS Ntorq</figcaption>
      </figure>
    </div>
    <div class="col-lg-4 col-md-4 col-12">
      <figure>
        <img src="img/sco/access.jpg" width="400" height="500" class="img-fluid pb-3">
        <figcaption class="text-center">Suzuki ACCESS 125</figcaption>
      </figure>
    </div>
    </div>
    </div>
  </section>
  </a>

  <form>
  <a href="#" class="btn btn-light btn-lg btn-block" type="button">View more>></a>
  </form>




  <a id="about">
  <section class="my-4">
    
    <div class="container-fluid">
      
      </br>
      </br>
      <h4 style="text-align:center">About us</h4>
      <p style='color:grey' class="text-center">We at Royal Bike Rentals provides all kind of two wheelers for customers at minimal charges which you won't find elsewhere.
        All vehicles we provide are in excellent condition which the users can check & get assured at the time of delivery.
        Two wheelers of almost every brand are available with us. We provide special rates for foreign customers planning to ride with us.
         Minimum documentation proofs and hasslefree registrations.
      </p>
        </br>
        <p style='color:grey' class="text-center"> Terms and conditions apply*  </p>
        <br>
        <p style='color:grey' class="text-center">©All rights reserved 2020-2023</p>
    
      </div>
       
  </section>
  </a>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

 
</body>
</html>
