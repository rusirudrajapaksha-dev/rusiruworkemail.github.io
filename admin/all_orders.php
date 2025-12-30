<?php

session_start();

$conn = mysqli_connect("localhost", "root", "", "telecare");

if (!isset($_SESSION['user_email'])) {
  header("location:../home/login.php");
} else if ($_SESSION['usertype'] == "user") {
  header("location:../home/login.php");
}


$sql = "SELECT * from orders";

$result = mysqli_query($conn, $sql);



?>





<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body style="background-color:powderblue;">

  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid">
      <a class="navbar-brand" href="">Telecare Technology</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">

          <li class="nav-item">
            <a class="nav-link" href="adminpage.php">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="users.php">Users</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="add_iterms.php">Add Items</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="display_iterms.php">View Items</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="all_orders.php">Orders</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="../logout/logout.php">Log Out</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <br>
  <br>


  <div class="container-responsive">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">User Orders</div>

                        <div class="card-body">

                            <table class="table table-bordered table-responsive">
                                <thead>
                                    <tr>
                                        <th scope="col">Customer Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Address</th>
                                        <th scope="col">Phone</th>
                                        <th scope="col">Iterm Title</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Image</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Change Status</th>
                                    </tr>                       
                                </thead>
                                <tbody>

                                    <?php

                                        while ($row = mysqli_fetch_assoc($result)) 
                                        
                                        {

                                    ?>

                                    <tr>
                                        <td><?php echo $row['username'] ?></td>  
                                        <td><?php echo $row['email'] ?></td>
                                        <td><?php echo $row['address'] ?></td>
                                        <td><?php echo $row['phone'] ?></td>
                                        <td><?php echo $row['title'] ?></td>
                                        <td><?php echo $row['price'] ?></td>
                                        <td>

                                            <img height="100" width="100" src="../iterm_image/<?php echo $row['image'] ?>">

                                        </td>
                                        <td><?php echo $row['status'] ?></td>
                                        <td>
                                        <a class="btn btn-danger" href="update_order.php?id=<?php echo $row['id'] ?>" role="button">Delivered</a>
                                        </td>                                                                           
                                    </tr> 

                                    <?php

                                        }

                                    ?>

                                                                                                          
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
