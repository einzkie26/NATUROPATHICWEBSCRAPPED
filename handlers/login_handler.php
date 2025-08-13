<?php
session_start();
include '../database/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["email"], $_POST["password"])) {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $user_id = null;
    $firstname = null;
    $middlename = null;
    $lastname = null;
    $hashed_password = null;
    $role = null;
    $created_at = null;

    $stmt = $conn->prepare("CALL LoginUser(?, @p_user_id, @p_firstname, @p_middlename, @p_lastname, @p_password, @p_role, @p_created_at)");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->close();

    $resultQuery = $conn->query("SELECT @p_user_id AS user_id, @p_firstname AS firstname, @p_middlename AS middlename, 
                                        @p_lastname AS lastname, @p_password AS hashed_password, 
                                        @p_role AS role, @p_created_at AS created_at");

    $row = $resultQuery->fetch_assoc();

    if ($row["user_id"] !== null) {
        $user_id = $row["user_id"];
        $firstname = $row["firstname"];
        $middlename = $row["middlename"];
        $lastname = $row["lastname"];
        $hashed_password = $row["hashed_password"];
        $role = $row["role"];
        $created_at = $row["created_at"];

        if (password_verify($password, $hashed_password)) {
            $_SESSION["user_id"] = $user_id;
            $_SESSION["username"] = trim("$firstname $middlename $lastname");
            $_SESSION["role"] = $role;
            $_SESSION["created_at"] = date("F j, Y, g:i a", strtotime($created_at));

            header("Location: ../handlers/success.php");
            exit();
        } else {
            $_SESSION["error"] = "Incorrect password!";
        }
    } else {
        $_SESSION["error"] = "Email does not exist!";
    }

    $conn->close();
}

header("Location: ../index.php");
exit();
?>


