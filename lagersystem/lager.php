<?php 
include "includes/auth.php";
include "db.php";

$result = $conn->query("SELECT * FROM produkte");
?>

<h2>Produktliste</h2>
<a href="lager_add.php">Neues Produkt hinzufügen</a><br><br>

<table border="1">
    <tr>
        <th>ID</th><th>Name</th><th>Menge</th><th>Bearbeiten</th>
    </tr>

<?php while ($row = $result->fetch_assoc()) : ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['menge'] ?></td>
    <td><a href="lager_edit.php?id=<?= $row['id'] ?>">Edit</a></td>
</tr>
<?php endwhile; ?>

</table>

<a href="index.php">Zurück</a>
