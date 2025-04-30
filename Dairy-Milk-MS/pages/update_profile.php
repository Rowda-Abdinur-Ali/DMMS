<?php
include 'dbconnect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
    $about = mysqli_real_escape_string($conn, $_POST['about']);

    // Handle photo upload
    $photoPath = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $uploadDir = 'uploads/photos/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $photoName = basename($_FILES['photo']['name']);
        $targetPath = $uploadDir . time() . '_' . $photoName;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
            $photoPath = $targetPath;
        }
    }

    // Add photo update if uploaded
    $updateQuery = "UPDATE Admin SET name='$name', email='$email', phone='$phone', designation='$designation', about='$about'";
    if (!empty($photoPath)) {
        $updateQuery .= ", photo='$photoPath'";
    }
    $updateQuery .= " WHERE id=$id";

    if (mysqli_query($conn, $updateQuery)) {
        header("Location: profile.php?update=success");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
