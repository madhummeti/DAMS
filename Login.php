<?php include('db.php');?>

<?php

if(isset($_POST['login'])){
      $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "curd123"){
         header("Location: dashboard.php");
 exit();
    } else {
     echo "Invalid login";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dairy Admin Adminstrative system</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Roboto", sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
            background-color: green;
        }

        form {
            padding: 25px;
            background-color: rgb(233, 231, 231);
        }

        .Login {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 250px;
        }

        .Login input {
            background: #f2f2f2;
            padding: 15px;
            font-size: 14px;
            border: none;
            outline: 0;
        }


        .submit {
            background-color: limegreen;
            color: white;
            border: none;
            padding: 15px;
            border-radius: 6px;
            text-transform: uppercase;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3 ease;
        }

        .submit:hover {
            background-color: #45a049;

        }
    </style>
</head>

<body>
<form method="POST">
        <div class="Login">
            <input type="text" name="username">
            <input type="password" name="password">
            <button type="submit" class="submit" name="login">Login</button>
        </div>
    </form>

</body>

</html>
