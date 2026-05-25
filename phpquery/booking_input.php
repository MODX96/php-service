<?php 
$booking='booking succsesfully';

require('phpquery/phpconn.php');


if(isset($_POST["book_now"])){
$user_id=$_SESSION['user'];
$service_id=$_GET["booking"];  
$Booking_date=mysqli_real_escape_string($conn,$_POST["booking_date"]);
$Booking_time=mysqli_real_escape_string($conn,$_POST["booking_time"]);
$Address=mysqli_real_escape_string($conn,$_POST["address"]);
$Note=mysqli_real_escape_string($conn,$_POST["note"]);

$sql="INSERT INTO  bookings (user_id,service_id,booking_date,booking_time,address,note) VALUES('$user_id','$service_id','$Booking_date','$Booking_time','$Address','$Note') ";
if (mysqli_query($conn, $sql)) {
   header('Location:index after_login.php');
   exit();
} else {
  echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}


}



?>