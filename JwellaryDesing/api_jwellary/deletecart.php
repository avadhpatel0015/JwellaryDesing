<?php 

include "connection.php";

$responce = array();

$id = $_POST["cart_id"];
$type = 
$result = mysqli_query($conn,"delete from tbl_cart where cart_id='$id'");
if($result)
{
    $responce["status"] = "true";
    $responce["message"] = "Data Delete!";
}
else
{
    $responce["status"] = "false";
    $responce["message"] = "Not Found!";
}


echo json_encode($responce);


?>