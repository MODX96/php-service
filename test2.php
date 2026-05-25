<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
include'phpquery/phpconn.php';
    ?>
    <div class="mid-col">
        <div class="form">
            <form action="" method="POST">
                <input type="text" name="search" value="">
                <button type="submit" name="btn">Search</button>
            </form>
        </div>
    </div>

<div class="table">
<table style="background-color: grey; border:2px solid black">
<thead>
<th>ID</th>
<th>NAME</th>
<th>EMAIL</th>
<th>PHONE</th>
</thead>
<tbody>
<?php
if(isset($_POST['search'])){
    $store_value=$_POST['search'];
$query="SELECT * FROM signup WHERE CONCAT(id,name,Email,Phone) LIKE '%$store_value%' ";
$save=mysqli_query($conn,$query);
if(mysqli_num_rows($save)>0){
    foreach($save as $item){?>
        <td><?= $item['id']; ?></td>
        <td><?= $item['name']; ?></td>
        <td><?= $item['Email']; ?></td>
        <td><?= $item['Phone']; ?></td>
   <?php }
}
}
else{?>
<td>Nothing to show data </td>
<?php }

?>
</tbody>


</table>


</div>

</body>
</html>