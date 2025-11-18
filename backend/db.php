<?php
$host = "localhost";
$user = "root";      
$pass = "";     
//sa Xampp ninyo kani localhost root and empty password.
//you don't need to change this 



//but simple_crud_demo should be change because this is a database name...
//unless pareha tag name ninyo... ehh di tipaklong hahahha
$db   = "simple_crud_demo";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>