<?php
$host="localhost";
$database="school_db";
$user="root";
$password="";
try{
$conn=new PDO(
"mysql:host=$host;dbname=$database;charset=UTF8",
$user,
$password
);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch(PDOException $e){
die("Database connection failed".$e->getMessage());
}
?>