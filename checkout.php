<?php
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$name    = $data['name'];
$email   = $data['email'];
$address = $data['address'];
$items   = json_encode($data['cart']);
$total   = $data['total'];

mysqli_query($conn, "INSERT INTO orders 
(name, email, address, items, total) 
VALUES 
('$name','$email','$address','$items','$total')");
