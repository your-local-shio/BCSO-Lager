<?php 
include "includes/auth.php";
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $menge = $_POST["menge"];

    $sql = "INSERT INTO produkte (name, menge) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $name, $menge);
    $stmt->execute();

    header("Location: lager.php");
    exit;
}
?>

<form method="POST">
    Name: <input type="text" name="name" required><br>
    Menge: <input type="number" name="menge" required><br>
    <button type="submit">Speichern</button>
</form>
