<?php
require_once "../config/database.php";
require_once "../models/Book.php";

$db = (new Database())->connect();
$book = new Book($db);
$books = $book->getAll();
?>

<h1>Admin - Gestion des livres</h1>

<a href="../controllers/BookController.php?action=add">Ajouter</a>

<table border="1">
<tr>
    <th>Titre</th>
    <th>Actions</th>
</tr>

<?php foreach($books as $b): ?>
<tr>
    <td><?= $b['title'] ?></td>
    <td>
        <a href="../controllers/BookController.php?action=edit&id=<?= $b['id'] ?>">Edit</a>
        <a href="../controllers/BookController.php?action=delete&id=<?= $b['id'] ?>">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>