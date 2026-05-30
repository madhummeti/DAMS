
<?php include('db.php');?>

<?php

  if(isset($_GET['id'])){
    $id=$_GET['id'];

    $query = "DELETE FROM products WHERE id='$id'";

    $result= mysqli_query($conn,$query);

    if(!$result){
        die("Query Failed:" . mysqli_error($conn));
    }else{
        header('location:dashboard.php');
    }
  }

  ?>