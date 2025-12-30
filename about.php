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
                
            </div>
        </div>
    </nav>


    <div class="px-4 py-5 my-5 text-center">
        <img class="d-block mx-auto mb-4" src="photo\sanjeewa.jpg" alt="" width="300" height="200">
        <h1 class="display-5 fw-bold text-body-emphasis">Telecare Technology Computer Shop</h1>
        <div class="col-lg-6 mx-auto">
            <p class="lead mb-4">

            Welcome to Telecare Technology

                Founded in 2000 by Mr. Sanjeewa Thilakarathna, Telecare Technology has been a trusted name in the tech industry for over two decades. We are proud to offer a wide range of services and products to meet the needs of individuals, businesses, and organizations.

                At Telecare Technology, we sell all kinds of computers and laptops, including high-quality pre-owned devices that are tested and certified for performance. In addition, we provide a comprehensive selection of accessories such as keyboards, mice, monitors, cables, external storage devices, and more.

                Our expert team is skilled in computer and laptop repairs, tackling everything from hardware fixes to software troubleshooting, virus removal, and system upgrades. We also specialize in home and office networking solutions, ensuring seamless connectivity for your personal or professional needs.

                For enhanced security, we offer CCTV installation services for homes and offices, providing reliable and efficient surveillance solutions tailored to your requirements.

                With a commitment to quality, affordability, and exceptional customer service, Telecare Technology is your one-stop destination for all your tech needs. Visit us today and experience the expertise and reliability that have made us a trusted choice since 2000.

            </p>


        </div>
    </div>

    <hr class="featurette-divider">
    

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>


</body>

</html>