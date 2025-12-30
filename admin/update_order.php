<?php

$conn = mysqli_connect("localhost", "root", "", "telecare");

$order_id = $_GET['id'];

$delivered = "Delivered";

$sql = "UPDATE orders SET status = '$delivered' WHERE id = '$order_id'";

$result = mysqli_query($conn, $sql);

if($result)
{
    header("location:all_orders.php");
}



?>