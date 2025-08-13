<?php
session_start();
session_destroy();
$_SESSION["success"] = "Successfully logged out!";
header("Location: ../index.php");
exit();
?>