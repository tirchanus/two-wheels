

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    

    <title>Arthrax-Contact Us</title>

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
    
  <nav class="navbar navbar-expand-lg navbar-dark">
<a class="navbar-brand" href="index.php" style=font-family:magneto>
    <img src="img/logoa.jpg" width="45" height="45" class="d-inline-block align-top" alt="">
    Arthrax Bike Rentals
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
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

      <!--<li class="nav-item active">
        <a class="nav-link" href="#" style=font-family:Sylfaen>Tariff</a>
      </li>-->

      <li class="nav-item active">
        <a class="nav-link" href="#contact" style=font-family:Sylfaen>Contact us</a>
      </li>
    </ul>
    
   
    <form class="form-inline">
    <a href="register.php" class="btn btn-sm btn-outline-danger mr-1" type="button">Sign Up</a>
    <a href="loginpage.php" class="btn  btn-outline-secondary" type="button">Login</a>
      </form>
      
</nav>


    <div class="container mt-5">
        <h2>Contact Us</h2>
        
        <small><i>Please fill in the details below & we'll get in touch with you*</i></small>
        
        <form action="contconfig.php" method="post">
        <div class="form-group">
            <label for="exampleInputName">Name</label>
            <input type="name" class="form-control" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="exampleInputEmail">E-mail</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="exampleInputPhone">Phone</label>
            <input type="number" class="form-control" id="number" name="number" required>
        </div>
        <div class="mb-3">
          <label for="exampleFormControlTextarea1" class="form-label">Message</label>
          <textarea class="form-control" name="message" id="exampleFormControlTextarea1" rows="3"></textarea>
        </div>
       <button type="submit" class="btn btn-primary" onclick="confirm.html">Submit</button>
        </form>
    </div>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
  </body>
</html>