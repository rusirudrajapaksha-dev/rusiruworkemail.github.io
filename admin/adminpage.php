<?php

session_start();

$conn = mysqli_connect("localhost", "root", "", "telecare");

if (!isset($_SESSION['user_email'])) {
  header("location:../home/login.php");
} else if ($_SESSION['usertype'] == "user") {
  header("location:../home/login.php");
}


/*total users*/

$user_sql = "SELECT * FROM users";

$u_result = mysqli_query($conn,$user_sql);

$total_user = mysqli_num_rows($u_result);


/*total products*/

$iterm_sql = "SELECT * FROM iterms";

$i_result = mysqli_query($conn,$iterm_sql);

$total_iterms = mysqli_num_rows($i_result);


/*total orders*/

$order_sql = "SELECT * FROM orders";

$o_result = mysqli_query($conn,$order_sql);

$total_order = mysqli_num_rows($o_result);


/*total delivered*/

$deliver_sql = "SELECT * FROM orders WHERE status = 'Delivered' ";

$d_result = mysqli_query($conn,$deliver_sql);

$total_delivered = mysqli_num_rows($d_result);


?>



<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Page</title>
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

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">Admin Page</div>

          <div class="card-body">

            <div class="row gap-5">
              <div class="col-lg-4">
                <div class="card" style="width: 18rem;">
                  <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <p class="card-text">You Have <?php echo $total_user ?> Users</p>
                    <a href="users.php" class="btn btn-danger">View Users</a>
                  </div>
                </div>
              </div>

              <div class="col-lg-4">
                <div class="card" style="width: 18rem;">
                  <div class="card-body">
                    <h5 class="card-title">Total Items</h5>
                    <p class="card-text">You Have <?php echo $total_iterms ?> Items on Home Page</p>
                    <a href="add_iterms.php" class="btn btn-success">Add Items</a>
                    <a href="display_iterms.php" class="btn btn-warning">View Items</a>
                  </div>
                </div>
              </div>

              <div class="col-lg-4">
                <div class="card" style="width: 18rem;">
                  <div class="card-body">
                    <h5 class="card-title">Total Orders</h5>
                    <p class="card-text">You Have <?php echo $total_order ?> Orders</p>
                    <a href="all_orders.php" class="btn btn-primary">Cheack Orders</a>
                  </div>
                </div>
              </div>


              <div class="col-lg-4">
                <div class="card" style="width: 18rem;">
                  <div class="card-body">
                    <h5 class="card-title">Total Delivered</h5>
                    <p class="card-text">You Have Completed <?php echo $total_delivered ?> Deliveries</p>
                    <a href="all_orders.php" class="btn btn-secondary">Cheack Orders</a>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>

      </div>
    </div>
  </div>







  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>