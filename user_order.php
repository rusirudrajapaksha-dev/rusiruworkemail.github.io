<?php

$conn = mysqli_connect("localhost", "root", "", "telecare");

session_start();

error_reporting(0);

$my_email = $_SESSION['user_email'];

$user_email = $_GET['email'];

if($my_email)

{

    $sql = "SELECT * FROM orders WHERE email = '$my_email' ";

    $result = mysqli_query($conn,$sql);

}


else if($user_email)

{

    $sql = "SELECT * FROM orders WHERE email = '$user_email' ";

    $result = mysqli_query($conn,$sql);

}


else
{
    header("location:home/login.php");
}






?>



<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body style="background-color:powderblue;">

    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Telecare Technology</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="iterms.php">Iterms</a>
                    </li>

                    <?php

                    if ($_SESSION['user_email']) {

                    ?>
                        <a class="nav-link" href="user_order.php?email<?php echo $_SESSION['user_email'] ?>">Orders</a>    

                        <a class="nav-link" href="logout/logout.php">Log Out</a>

                    <?php

                    } else {

                    ?>

                        <li class="nav-item">
                            <a class="nav-link" href="home\login.php">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="home\register.php">Register</a>
                        </li>


                    <?php


                    }


                    ?>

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
                                        <th scope="col">Iterm Title</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Image</th>
                                    </tr>                       
                                </thead>
                                <tbody>

                                    <?php

                                    while ($row = mysqli_fetch_assoc($result))

                                    {

                                    ?>

                                    <tr>
                                        <td><?php echo $row['title']?></td>
                                        <td><?php echo $row['price']?></td>
                                        <td>

                                            <img width="100" height="100" src="iterm_image/<?php echo $row['image']?>">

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