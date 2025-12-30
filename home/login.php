<?php

session_start();

error_reporting(0);

$conn = mysqli_connect("localhost","root","","telecare");

if(isset($_POST['login']))
{

    $u_email = $_POST['email'];

    $u_pass = $_POST['password'];

    $sql = "SELECT * from users WHERE email = '".$u_email."' AND password = '".$u_pass."' ";

    $resault = mysqli_query($conn,$sql);

    $row = mysqli_fetch_array($resault);

    if($row['usertype']=="user")
    {
        $_SESSION['user_email']=$u_email;

        $_SESSION['usertype']="user";

        header("location:../index.php");

    }

    elseif($row['usertype']=="admin")
    {   
        $_SESSION['user_email']=$u_email;

        $_SESSION['usertype']="admin";

        header("location:../admin/adminpage.php");

    }

    else
    {
        $_SESSION['massage']="Username or Password is wrong";
        
    }


}



?>



<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>

<body style="background-color:powderblue;">

<nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">Telecare Technology</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="../index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container col-xl-10 col-xxl-8 px-4 py-5">
        <div class="row align-items-center g-lg-5 py-5">
            <div class="col-lg-7 text-center text-lg-start">
                <h1 class="display-4 fw-bold lh-1 text-body-emphasis mb-3">Log In</h1>
                <p class="col-lg-10 fs-4">
                    Please add your details here to Log In to our page.
                </p>
            </div>
            <div class="col-md-10 mx-auto col-lg-5">
                <form class="p-4 p-md-5 border rounded-3 bg-body-tertiary" action="" method="POST">
                    <h4>
                        <?php

                            echo $_SESSION['massage'];

                        ?>

                    </h4>
                    <div class="form-floating mb-3">
                        <input type="text" name="email" class="form-control" id="floatingInput" placeholder="user@gmail.com" required>
                        <label for="floatingInput">Email</label>
                    </div>                  
                    <div class="form-floating mb-3">
                        <input type="text" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
                        <label for="floatingPassword">Password</label>
                    </div>
                    <div class="checkbox mb-3">
                        <label>
                            <input type="checkbox" value="remember-me"> Remember me
                        </label>
                    </div>
                    <button class="w-100 btn btn-lg btn-primary" type="submit" name="login" value="login">Log In</button>
                    <hr class="my-4">
                    <small class="text-body-secondary">By clicking Sign up, you agree to the terms of use.</small>
                </form>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>

</html>