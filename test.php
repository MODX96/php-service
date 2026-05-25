<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="form">
        <div class="mid-col">
     <form action="" method="GET">
      <input type="text" name="text" value="<?php if(isset($_GET['text'])){echo $_GET["text"];}     ?> ">
        <button type="submit" name="btn">SEARCH</button>
     </form>

        </div>
    </div>

<div class="DIC-COL2" id="one">
<div class="table">
    <table style="border:2px solid black">
        <thead style="border: 1px solid red; background-color: grey;">
            <th>Id</th>
            <th>Name</th>
            <th>email</th>
            <th>PHONE</th>
            
        </thead>
        <tbody style="background-color: grey;">
            <tr>
    <?php
    $conn=mysqli_connect('localhost','root','','service');
    if(isset($_GET['text'])){
        
    $filter_value=$_GET['text'];
    $query="SELECT * FROM signup WHERE CONCAT(id,name,Email,Phone) LIKE '%$filter_value%' ";
    $query_run=mysqli_query($conn,$query);
    if(mysqli_num_rows($query_run)>0){
    foreach($query_run as $items)?>
<td><?=$items['id'];?></td>
<td><?=$items['name'];?></td>
<td><?=$items['Email'];?></td>
<td><?= $items['Phone'];?></td>
   <?php }
    }
    else{?>
        <td>Nothing Found here</td>
   <?php }
    ?>


            </tr>
        </tbody>
    </table>
</div>
</div>

<table style="border: 2px solid black; background-color:grey">
<thead>
    <th>id</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
</thead>
<tbody>
<tr>
<?php
if(isset($_GET['text'])){
    $store_value=$_GET['text'];
    $query="SELECT * FROM signup WHERE CONCAT(id,name,Email,Phone) LIKE '%$store_value%' ";
    $store_query=mysqli_query($conn,$query);
    if(mysqli_num_rows($store_query)>0){
        foreach($store_query as $it){?>
            <td><?= $it['id']; ?></td>
            <td><?= $it['name']; ?></td>
            <td><?= $it['Email']; ?></td>
            <td><?= $it['Phone']; ?></td>
       <?php }
    }
}
else{?>
    <td>No Data Found</td>
<?php }

?>
</tr>


</tbody>


</table>




</body>
</html>