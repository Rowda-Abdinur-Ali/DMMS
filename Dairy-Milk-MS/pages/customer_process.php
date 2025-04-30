<?php
// customer_process.php
include 'dbconnect.php';
session_start();

// Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: customer.php');
    exit;
}

// sanitize & collect
$fname      = mysqli_real_escape_string($conn, $_POST['fname']);
$lname      = mysqli_real_escape_string($conn, $_POST['lname']);
$address    = mysqli_real_escape_string($conn, $_POST['address']);
$landmarkid = (int)$_POST['landmarkid'];
$gender     = mysqli_real_escape_string($conn, $_POST['gender']);
$contactno  = mysqli_real_escape_string($conn, $_POST['contactno']);
$emailid    = mysqli_real_escape_string($conn, $_POST['emailid']);
$password   = password_hash($_POST['password'], PASSWORD_BCRYPT);
$now        = date('Y-m-d H:i:s');

// insert
$sql = "
  INSERT INTO Customer 
    (fname, lname, address, landmarkid, gender, contactno, emailid, password, updatedatetime)
  VALUES 
    ('$fname','$lname','$address',$landmarkid,'$gender','$contactno','$emailid','$password','$now')
";

if (mysqli_query($conn, $sql)) {
    // maybe log them in? or redirect
    header('Location: Customers.php?created=1');
    exit;
} else {
    echo "Error: " . mysqli_error($conn);
}
