<?php
$conn = mysqli_connect("localhost","root","","dairy");

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = "SELECT * FROM products WHERE id='$id'";

    $result = mysqli_query($conn,$query);

    if($row = mysqli_fetch_assoc($result)){
        $name = $row['name'];
         $price = $row['price'];
           $quantity = $row['quantity'];
    }
}

if(isset($_POST['update'])){
     $id = $_POST['id'];
      $name = $_POST['name'];
     $price = $_POST['price'];
        $quantity = $_POST['quantity'];

    $update_query = "UPDATE products set name='$name', price='$price', quantity='$quantity' WHERE id='$id'";

     $result = mysqli_query($conn,$update_query);

      if($result){
           echo "Updated Successfully";
      } else {
          echo "Error: " . mysqli_error($conn);
    }
}  
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Product</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<style>
     * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            
        }
        h2{
            text-align:center;
            background-color:black;
            color:white;
            padding:20px;
            font-weight:500;
        }
    .container{
        margin-top:50px;
      }
</style>
</head>
<body>


    <h2>Dairy Admin Management System</h2>
<form method="POST">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <div class="container">
    <div class="form-group">
                <label>Product Name:</label>
                <input type="text" name="name" class="form-control" value="<?php echo $name; ?>" required>
             </div>
              <div class="form-group">
                <label>Price:</label>
                <input type="number" name="price" class="form-control"  value="<?php echo $price; ?>" required>
            </div>
            <div class="form-group">
                <label>Quantity:</label>
                <input type="text" name="quantity" class="form-control" value="<?php echo $quantity; ?>" required>
            </div>
            <input type="submit" class="btn btn-success m-2" name="update" value="update">
            </div>
</form>1

</body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

</html>