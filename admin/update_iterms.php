<?php

session_start();

error_reporting(0);

if (!isset($_SESSION['user_email'])) {
    header("location:../home/login.php");
} else if ($_SESSION['usertype'] == "user") {
    header("location:../home/login.php");
}

$conn = mysqli_connect("localhost", "root", "", "telecare");

$p_id = $_GET['id'];

$sql = "SELECT * from iterms WHERE id='$p_id'";

$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update_iterms']));
{

    $p_title = $_POST['title'];

    $p_des = $_POST['description'];

    $p_price = $_POST['price'];

    $p_qty = $_POST['qty'];

    

    $image_name = $_FILES['my_image']['name'];

    if($image_name)

    {

    $tmp = explode(".", $image_name);

    $newfilename = round(microtime(true)) . '.' . end($tmp);

    $uploadpath = "../iterm_image/" . $newfilename;

    move_uploaded_file($_FILES['my_image']['tmp_name'], $uploadpath);


    $update_sql = "UPDATE iterms SET title = '$p_title', description ='$p_des', price = '$p_price', quantity = '$p_qty', image = '$newfilename' WHERE id = '$p_id'";

    $data = mysqli_query($conn,$update_sql);

    if($data)
    {
        header("location:");
        
    }

    
    }

    else

    {

    $update_sql = "UPDATE iterms SET title = '$p_title', description ='$p_des', price = '$p_price', quantity = '$p_qty'  WHERE id = '$p_id'";

    $data = mysqli_query($conn,$update_sql);

    if($data)
    {
        header("location:");
        
    }

    }



}



?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>update_iterms</title>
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
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">Update Items From Here</div>

                    <div class="card-body">

                        <form action="" method="POST" enctype="multipart/form-data">

                            <div class="form-group">
                                <label for="exampleInputEmail1">Title</label>
                                <input type="text" name="title" value="<?php echo $row['title']?>" class="form-control" placeholder="Enter title">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputPassword1">Description</label>
                                <input type="text" name="description" value="<?php echo $row['description']?>" class="form-control" placeholder="Enter description">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Price</label>
                                <input type="number" name="price" value="<?php echo $row['price']?>" class="form-control" placeholder="Enter price">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputPassword1">Quantity</label>
                                <input type="number" name="qty" value="<?php echo $row['quantity']?>" class="form-control" placeholder="Enter quantity">
                            </div>
                            <br>
                            <div>
                                <label>Current Image</label>
                                <img width="80" height="80" src="../iterm_image/<?php echo $row['image']?>">
                            </div>
                            <div class="form-group">
                                <label for="exampleFormControlFile1">Change Image</label>
                                <br>
                                <input type="file" name="my_image" class="form-control-file">
                            </div>
                            <br>
                            <button type="submit" class="btn btn-primary" href="" name="update_iterms" value="Update Iterms">Submit</button>
                            <a class="btn btn-primary" href="display_iterms.php">Back to View Items</a>
                        </form>




                    </div>
                </div>

            </div>
        </div>
    </div>







    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>