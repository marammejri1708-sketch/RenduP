<h2>Modifier</h2>

<form method="POST">
    <input name="title" value="<?= $data['title'] ?>"><br>
    <input name="author" value="<?= $data['author'] ?>"><br>
    <input type="date" name="publication_date" value="<?= $data['publication_date'] ?>"><br>
    <input name="language" value="<?= $data['language'] ?>"><br>
    <input name="status" value="<?= $data['status'] ?>"><br>
    <input name="number_of_copies" value="<?= $data['number_of_copies'] ?>"><br>
    <input name="category_id" value="<?= $data['category_id'] ?>"><br>

    <button type="submit">Modifier</button>
</form>