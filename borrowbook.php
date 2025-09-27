<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

include 'db.php';

$user = $_SESSION['username'];

$user_result = $conn->query("SELECT id FROM users WHERE username='$user'");
if ($user_result->num_rows != 1) {
    echo "User not found.";
    exit;
}
$user_id = $user_result->fetch_assoc()['id'];

if (!isset($_GET['id'])) {
    echo "No book specified.";
    exit;
}

$book_id = intval($_GET['id']);

$book_result = $conn->query("SELECT * FROM book WHERE id=$book_id");
if ($book_result->num_rows != 1) {
    echo "Book not found.";
    exit;
}
$book = $book_result->fetch_assoc();

if ($book['status'] !== 'available') {
    echo "Book is currently not available for borrowing.";
    exit;
}

$conn->begin_transaction();

try {
    $conn->query("UPDATE book SET status='borrowed' WHERE id=$book_id");
    $conn->query("INSERT INTO borrow_history (book_id, user_id, status, borrow_date) VALUES ($book_id, $user_id, 'borrowed', NOW())");
    $conn->commit();

    echo "You have successfully borrowed the book: " . htmlspecialchars($book['title']);
    echo "<br><a href='books.php'>Back to Book Catalog</a>";

} catch (Exception $e) {
    $conn->rollback();
    echo "Error borrowing book: " . $e->getMessage();
}
