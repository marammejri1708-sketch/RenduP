<?php
require_once "../config/database.php";
require_once "../models/Book.php";

$db = (new Database())->connect();
$book = new Book($db);

$action = $_GET['action'] ?? 'list';

switch ($action) {

    case 'add':
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $book->create([
                $_POST['title'],
                $_POST['author'],
                $_POST['publication_date'],
                $_POST['language'],
                $_POST['status'],
                $_POST['number_of_copies'],
                $_POST['category_id']
            ]);
            header("Location: ../public/admin.php");
        }
        require "../views/back/add.php";
        break;

    case 'edit':
        $id = $_GET['id'];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $book->update([
                $_POST['title'],
                $_POST['author'],
                $_POST['publication_date'],
                $_POST['language'],
                $_POST['status'],
                $_POST['number_of_copies'],
                $_POST['category_id']
            ], $id);

            header("Location: ../public/admin.php");
        }
        $data = $book->getById($id);
        require "../views/back/edit.php";
        break;

    case 'delete':
        $book->delete($_GET['id']);
        header("Location: ../public/admin.php");
        break;

    case 'show':
        $data = $book->getById($_GET['id']);
        require "../views/front/show.php";
        break;

    default:
        $books = $book->getAll();
        require "../views/front/list.php";
}