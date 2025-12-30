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


    <div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="photo/front.jpg" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="photo\shop - Copy.jpg" class="d-block w-100" alt="...">
                <div class="container">
                    <div class="carousel-caption">
                        <h1>Need A Computer</h1>
                        <p>Contact Us</p>
                        <p><a class="btn btn-lg btn-primary" href="home\login.php">Learn more</a></p>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <img src="photo\frant3 - Copy.jpg" class="d-block w-100" alt="...">
                <div class="container">
                    <div class="carousel-caption text-end">
                        <h1>All Kinds of Computer iterms Are Avalable</h1>
                        <p>Address: 250 A Peradeniya Rd, Kandy 20000</p>
                        <p><a class="btn btn-lg btn-primary" href="home\login.php">Learn more</a></p>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <hr class="featurette-divider">

    <div class="px-4 py-5 my-5 text-center">
        <img class="d-block mx-auto mb-4" src="photo/logo.jpeg" alt="" width="150" height="150">
        <h1 class="display-5 fw-bold text-body-emphasis">Welcome to Telecare Technology Computer Shop</h1>
        <div class="col-lg-6 mx-auto">
            <p class="lead mb-4">
                At Telecare Technology, we specialize in high-quality used computers, laptops, and a wide range of computer accessories at affordable prices. In addition to sales, we offer expert repair services for both computers and laptops, ensuring your devices perform at their best. Our team is dedicated to providing reliable products, exceptional service, and expert technical support to meet all your technology needs. Visit us today for great deals and professional assistance.</p>

        </div>
    </div>

    <hr class="featurette-divider">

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


    <hr class="featurette-divider">



    <div class="b-example-divider"></div>


    <div class="container">
        <footer class="py-5">
            <div class="row">
                <div class="col-6 col-md-2 mb-3">
                    <h5>Section</h5>
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Home</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Features</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Pricing</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">FAQs</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">About</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-2 mb-3">
                    <h5>Section</h5>
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Home</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Features</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Pricing</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">FAQs</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">About</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-2 mb-3">
                    <h5>Section</h5>
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Home</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Features</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Pricing</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">FAQs</a></li>
                        <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">About</a></li>
                    </ul>
                </div>

                <div class="col-md-5 offset-md-1 mb-3">
                    <form>
                        <h5>Subscribe to our newsletter</h5>
                        <p>Monthly digest of what's new and exciting from us.</p>
                        <div class="d-flex flex-column flex-sm-row w-100 gap-2">
                            <label for="newsletter1" class="visually-hidden">Email address</label>
                            <input id="newsletter1" type="text" class="form-control" placeholder="Email address">
                            <button class="btn btn-primary" type="button">Subscribe</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="d-flex flex-column flex-sm-row justify-content-between py-4 my-4 border-top">
                <p>&copy; 2024 Company, Inc. All rights reserved.</p>
                <ul class="list-unstyled d-flex">
                    <li class="ms-3"><a class="link-body-emphasis" href="#"><svg class="bi" width="24" height="24">
                                <use xlink:href="#twitter" />
                            </svg></a></li>
                    <li class="ms-3"><a class="link-body-emphasis" href="#"><svg class="bi" width="24" height="24">
                                <use xlink:href="#instagram" />
                            </svg></a></li>
                    <li class="ms-3"><a class="link-body-emphasis" href="#"><svg class="bi" width="24" height="24">
                                <use xlink:href="#facebook" />
                            </svg></a></li>
                </ul>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>


</body>

</html>