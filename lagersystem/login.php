<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user = $_POST["username"];
    $pass = $_POST["password"];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $usr = $result->fetch_assoc();

        if (password_verify($pass, $usr['password'])) {
            $_SESSION["user_id"] = $usr["id"];
            header("Location: index.php");
            exit;
        }
    }
    echo "Falscher Benutzername oder Passwort!";
}
?>

<form method="POST">
    Benutzername: <input type="text" name="username"><br>
    Passwort: <input type="password" name="password"><br>
    <button type="submit">Login</button>
</form>
