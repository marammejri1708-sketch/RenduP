<?php
class Book {
    private $conn;
    private $table = "book";

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE
    public function create($data) {
        $sql = "INSERT INTO book 
        (title, author, publication_date, language, status, number_of_copies, category_id)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    // READ ALL
    public function getAll() {
        $sql = "SELECT b.*, c.name as category_name 
                FROM book b 
                JOIN category c ON b.category_id = c.id";
        return $this->conn->query($sql);
    }

    // READ ONE
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM book WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE
    public function update($data, $id) {
        $sql = "UPDATE book SET 
        title=?, author=?, publication_date=?, language=?, status=?, number_of_copies=?, category_id=?
        WHERE id=?";
        
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([...$data, $id]);
    }

    // DELETE
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM book WHERE id=?");
        return $stmt->execute([$id]);
    }
}