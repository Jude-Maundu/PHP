<?php
require "db.php";

$id=$_GET['id'];

$sql= "delete from students where id=:id";
$stmt=$conn->prepare($sql);
$stmt->execute([
    ":id"=>$id 
]);
header("Location: index.php"); // redirect to index.php after deletion



?>
