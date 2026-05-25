<?php
// session_start();
if(isset($_SESSION["login"])){
    // print_r($_SESSION); 
    
}
else{
    header('Location:login.php');
    exit();
}
?>

