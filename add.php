
<?php 

if(isset($_POST['add'])){
   $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

$conn=mysqli_connect("localhost","root","","dairy");

$sql= "INSERT INTO products(name, price, quantity) VALUES ('$name', '$price', '$quantity')";


if(mysqli_query($conn,$sql)){
    echo "Data inserted Successfully";
}else{
    echo"Error:".mysqli_error($conn);
}
}
?>
