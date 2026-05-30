<?php include('db.php');?>
<?php include('delete.php');?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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
      .box button{
        float:right;
        margin:5px;
      }
      .container{
        margin-top:50px;
      }
      </style> 

</head>
<body>
    
    <h2>Dairy Admin Management System</h2>
    <div class="container">
<div class="box">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Add Products</button>
</div>
    <table class="table table-hover table-bordered table-striped">
        <thead>
            <th>ID</th>
            <th>Product Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Update</th>
            <th>Delete</th>
        </thead>
        <tbody>
          <?php
          $query = "SELECT * from products";

          $result = mysqli_query($conn,$query);

          if(!$result){
            die("query Failed".mysqli_error());
          }else{
            
          while($row = mysqli_fetch_assoc($result)){
            ?>
            <tr>
                <td><?php echo $row['Id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['price']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td> <a href="update.php?id=<?php echo $row['Id'];?>" class="btn btn-success">Update</a> </td>
                <td> <a href="delete.php?id=<?php echo $row['Id'];?>" class="btn btn-danger">Delete</a> </td>

            </tr>
            <?php
          }
          }
          ?>
           
        </tbody>
    </table> 
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Add Products</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="add.php" method="post">
            <div class="form-group">
                <label>Product Name:</label>
                <input type="text" name="name" class="form-control" required>
             </div>
              <div class="form-group">
                <label>Price:</label>
                <input type="number" name="price" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Quantity:</label>
                <input type="text" name="quantity" class="form-control" required>
            </div>
            
            </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success" name="add">Add</button>
      </div>
       </form>
    </div>
  </div>
</div>
    </div>

</body>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

</html>