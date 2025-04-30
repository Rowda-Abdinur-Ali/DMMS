<?php
session_start();
session_unset();
session_destroy();
header("Location: sign-in-cover.php"); // Redirect to login after logout
exit();
?>
