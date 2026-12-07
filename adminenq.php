<?php
include('config.php');

if(isset($_POST['delete_btn']))
{
    $id = $_POST['delete_id'];

    $q2 = "DELETE FROM visitors WHERE id='$id' ";
    $q2_run = mysqli_query($conn, $q2);

    if($q2_run)
    {
        $_SESSION['status'] = "Your Data is Deleted";
        $_SESSION['status_code'] = "success";
        header('Location: adminenq.php'); 
    }
    else
    {
        $_SESSION['status'] = "Your Data is NOT DELETED";       
        $_SESSION['status_code'] = "error";
        header('Location: adminenq.php'); 
    }    
}
?>



<?php
     include('config.php');
?>

   <div class="table-responsive">
    <?php
        $query = "SELECT * FROM visitors";
        $query_run = mysqli_query($conn, $query);
    ?>
		<head>
      <title>Enquiries</title>
    </head>

      <style>
        body {
                  background-image: url(img/c2.jpg);
                  background-size: cover;
                }
                    table, th, td {
          border: 1px solid white;
          border-collapse: collapse;
        }
        th, td {
          text-align: center;
          padding: 10px;
          background-color: #96D4D4;
        }

        .table-position{
                display:flex;
          justify-content: center;
        }

        .btn-sbmt{
                      background-color: #4CAF50;
              border: none;
              color: white;
              padding: 15px 32px;
              text-align: center;
              text-decoration: none;
              display: inline-block;
              font-size: 16px;
              margin: 4px 2px;
              cursor: pointer;
        }
        .btn-dlt{
          background-color: #f44336;
          border-radius: 12px;
          color: white;
          padding: 5px 10px;
          text-align: center;
          display: inline-block;
              margin: 4px 2px;
              cursor: pointer;
              text-decoration: none;
        }
      </style>



      <div class="table-position">
      <table width="80%" cellspacing="0">
        <thead>
		<caption style="color:white;font-size: 160%;">Enquiries</caption>
          <tr>
              <th>Fullname</th>
              <th>Email</th>
			  <th>Phone no.</th>
			  <th>Message</th>
			  <th> </th>
          </tr>
        </thead>
        <tbody>
        <?php
        if(mysqli_num_rows($query_run) > 0)        
        {
            while($row = mysqli_fetch_assoc($query_run))
            {
               ?>
          <tr>
            <td><?php  echo $row['name']; ?></td>
            <td><?php  echo $row['email']; ?></td>
			<td><?php  echo $row['number']; ?></td>
			<td><?php  echo $row['message']; ?></td>
			
            <!--<td>
                <form action="register_edit.php" method="post">
                    <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
                    <button  type="submit" name="edit_btn" class="btn btn-success"> EDIT</button>
                </form>
            </td>-->
            <td>
                <form action="adminenq.php" method="post">
                  <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                  <button type="submit" name="delete_btn" class="btn-dlt"> Delete</button>
                </form>
            </td>
          </tr>
          <?php
            } 
        }
        else {
            echo "No Record Found";
        }
        ?>
        </tbody>
      </table>
      </div>
        <br>
              <div class="table-position"><a href="testadmin.php" class="btn-sbmt">Go back</a></div>
      
    </div>