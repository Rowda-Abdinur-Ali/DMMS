<?php
include 'dbconnect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $about    = mysqli_real_escape_string($conn, $_POST['about']);

    $query = "INSERT INTO Admin (name, email, phone, password, about)
              VALUES ('$name', '$email', '$phone', '$password', '$about')";

    if (mysqli_query($conn, $query)) {
        // Halkan ayaad ku wareejinaysaa sign-in page-ka
        header("Location: sign-in-cover.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: sign-up-cover.php");
    exit();
}
