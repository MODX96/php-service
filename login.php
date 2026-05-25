<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FixPro — Login / Sign Up</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assetcss/logincss.css">
</head>
<body>

<?php 
session_start();
 require'phpquery/phpconn.php';  
  require'phpquery/loginquery.php';
  require'phpquery/insertquery.php';
  
?>

<!-- CENTER CONTENT  -->
<?php require'inc_login_page/centerdata.php'; ?>
<!-- CENTER CONTENT END HERE -->


<!-- JAVA SCRIPT START FILE INCLUDE HERE -->
<?php
require 'inc_login_page/jslogin.php';
?>
<!-- JAVASCRIPT INCLUDE END HERE  -->

</body>
</html>
