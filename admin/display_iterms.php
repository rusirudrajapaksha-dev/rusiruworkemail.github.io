<?php

session_start();

if (!isset($_SESSION['user_email'])) {
    header("location:../home/login.php");
} else if ($_SESSION['usertype'] == "user") {
    header("location:../home/login.php");
}


$conn = mysqli_connect("localhost", "root", "", "telecare");

if (isset($_GET['id'])) {
    $p_id = $_GET['id'];

    $del_sql = "DELETE from iterms WHERE id='$p_id'";

    $data = mysqli_query($conn, $del_sql);

    if ($data) {
        header("location:display_iterms.php");
    }
}

$sql = "SELECT * from iterms";

$result = mysqli_query($conn, $sql);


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

    <div class="container-responsive">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">View Items Page</div>

                    <div class="card-body">

                        <table class="table table-bordered table-responsive">
                            <thead>
                                <tr>
                                    <th scope="col">Title</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Delete</th>
                                    <th scope="col">Update</th>
                                </tr>
                            </thead>

                            <?php

                            while ($row = mysqli_fetch_assoc($result)) {

                            ?>

                                <tbody>
                                    <tr>
                                        <td><?php echo $row['title'] ?></td>
                                        <td><?php echo $row['description'] ?></td>
                                        <td><?php echo $row['quantity'] ?></td>
                                        <td><?php echo $row['price'] ?></td>
                                        <td>
                                            <img height="100" width="100" src="../iterm_image/<?php echo $row['image'] ?>">
                                        </td>
                                        <td><a onclick="return confirm('Are you sure to delete this');" class="btn btn-danger" href="display_iterms.php?id=<?php echo $row['id'] ?>" role="button">Delete</a></td>
                                        <td>
                                            <a class="btn btn-success" href="update_iterms.php?id=<?php echo $row['id'] ?>" role="button">Update</a>
                                        </td>
                                    </tr>
                                </tbody>

                            <?php

                            }

                            ?>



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