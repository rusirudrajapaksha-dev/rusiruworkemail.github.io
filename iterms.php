<?php

session_start();

error_reporting(0);

$conn = mysqli_connect("localhost", "root", "", "telecare");


if (isset($_GET['search'])) {
    $search_value = $_GET['my_search'];

    $sql = "SELECT * FROM iterms WHERE concat(title,description) LIKE '%$search_value%' ";

    $result = mysqli_query($conn, $sql);
} else {
    $sql = "SELECT * from iterms";

    $result = mysqli_query($conn, $sql);
}




?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>index</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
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
                        <a class="nav-link active" href="iterms.php">Items</a>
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
                <form action="" method="GET" class="d-flex" role="search">
                    <input class="form-control me-2" name="my_search" type="search" placeholder="Search" aria-label="Search">
                    <button class="btn btn-outline-success" name="search" value="search" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>
    

    <section id="packages" class="pt-md-5">
        <h2 class="display-5 fw-bold text-body-emphasis text-center my-5">Available Items</h2>


        <div class="container d-flex gx-5">


            <?php

            while ($row = mysqli_fetch_assoc($result)) {

            ?>

                <div class="card" style="width: 18rem;">

                    <img width="100" height="200" src="iterm_image/<?php echo $row['image'] ?>" class="card-img-top" alt="...">

                    <div class="card-body">

                        <h5 class="card-title"> <?php echo $row['title'] ?> </h5>

                        <p class="card-text"> <?php echo $row['description'] ?> </p>

                        <p>Price : Rs. <?php echo $row['price'] ?> </p>

                        <?php

                        if ($_SESSION['user_email']) {

                        ?>

                            <a href="my_order.php?id=<?php echo $row['id'] ?>&email=<?php echo $_SESSION['user_email'] ?> " class="btn btn-primary">Buy Now</a>

                        <?php

                        } else {

                        ?>

                            <a href="home/login.php" class="btn btn-primary">Buy Now</a>

                        <?php

                        }

                        ?>




                    </div>

                </div>

            <?php


            }

            ?>



        </div>

    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>


</body>

</html>