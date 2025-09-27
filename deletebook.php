<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'librarian') {
    header("Location: login.php");
    exit;
}

include 'db.php';

if (!isset($_GET['id'])) {
    echo "<p>Invalid book ID.</p>";
    exit;
}

$id = intval($_GET['id']);

$sql = "DELETE FROM book WHERE id=$id";
if ($conn->query($sql) === TRUE) {
    header("Location: books.php");
} else {
    echo "<p>Error deleting book: " . $conn->error . "</p>";
}
