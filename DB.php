<?php 
$conn = new mysqli("localhost" , "root" , "","testing");
if($conn->connect_error){
    die("error");
}
?>