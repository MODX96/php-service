<?php

require'phpquery/phpconn.php';
if(isset($_POST["signin"])){
      // Validation
    if(empty($_POST['name']) || empty($_POST['lastname']) || 
       empty($_POST['email']) || empty($_POST['Phone']) || 
       empty($_POST['password'])){
        header("Location: login.php?error=empty");
        exit();
    }
$Fname=mysqli_real_escape_string($conn,$_POST['name']);
$lname=mysqli_real_escape_string($conn,$_POST['lastname']);
$Email=mysqli_real_escape_string($conn,$_POST['email']);
$Phone=mysqli_real_escape_string($conn,$_POST['Phone']);
// $Password=password_hash($_POST['password'],PASSWORD_BCRYPT);
$Password=mysqli_real_escape_string($conn,$_POST['password']);


$sql="INSERT INTO signup(name,Last_name,Email,Phone,password) VALUES('$Fname','$lname','$Email','$Phone','$Password') ";
if (mysqli_query($conn, $sql)) {
  header('Location:login.php?success=1');
} else {
  echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
mysqli_close($conn);

};
?>


