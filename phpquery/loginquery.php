<?php 
require'phpquery/phpconn.php';


if(isset($_POST["Loginbtn"])){


$EMAIL=mysqli_real_escape_string($conn,$_POST["email"]);
$PASSWORD=$_POST["password"];
// old code for login 
  $sql="SELECT * FROM signup WHERE Email='$EMAIL' AND password='$PASSWORD' ";
  // Execute the SQL query
  $result = mysqli_query($conn, $sql);
  $row=mysqli_fetch_assoc($result);
   //iske help say ma id lei sakta hu user ke jis ay user ka pata chalega 
  // Process the result set
  if (mysqli_num_rows($result) > 0) {
    // Output data of each row
     $_SESSION['login']=$EMAIL;
     $_SESSION['user']=$row['id'];
     $_SESSION['Name']=$row['name'];
   header('Location:index after_login.php');
   exit();
 

    } 
 }
    else {
    echo "0 results";
  }







// $EMAIL    = mysqli_real_escape_string($conn, $_POST["email"]);
// $PASSWORD = $_POST["password"];

// $sql    = "SELECT * FROM signup WHERE Email='$EMAIL'";
// $result = mysqli_query($conn, $sql);
// $row    = mysqli_fetch_assoc($result);

// if($row && password_verify($PASSWORD, $row['password'])){
//     $_SESSION['login']     = $EMAIL;
//     $_SESSION['user_id']   = $row['id'];
//     $_SESSION['user_name'] = $row['name'];
//     header('Location: index_after_login.php');
//     exit();
// } else {
//     header("Location: login.php?error=wrong");
//     exit();
// }
// }
?>