<?php
// Login-Schutz
include "includes/auth.php";
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Lagersystem Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Lagersystem – Dashboard</h1>

<p>Willkommen! Du bist eingeloggt.</p>

<nav>
    <a href="lager.php">📦 Lagerbestand anzeigen</a> |
    <a href="lager_add.php">➕ Produkt hinzufügen</a> |
    <a href="logout.php">🔒 Logout</a>
</nav>

<hr>

<h2>Systemübersicht</h2>
<ul>
    <li>Produkte verwalten</li>
    <li>Mengen bearbeiten</li>
    <li>Neue Artikel anlegen</li>
    <li>Einfaches Login/Logout</li>
</ul>

</body>
</html>
