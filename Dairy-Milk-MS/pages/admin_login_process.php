

<?php
include 'dbconnect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM Admin WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $admin = mysqli_fetch_assoc($result);

        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];
            $_SESSION['admin_designation'] = $admin['designation']; // haddii aad u baahan tahay

            header("Location: index3.php");
            exit();
        } else {
            echo "<script>alert('Incorrect password'); window.location.href='sign-in-cover.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Email not found'); window.location.href='sign-in-cover.php';</script>";
        exit();
    }
} else {
    header("Location: sign-in-cover.php");
    exit();
}
?>
