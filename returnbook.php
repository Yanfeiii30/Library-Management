<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'librarian') {
    header("Location: login.php");
    exit;
}

include 'db.php';

if (!isset($_GET['id'])) {
    echo "<p>No borrow record specified.</p>";
    exit;
}

$id = intval($_GET['id']);

// Get borrow record with status 'borrowed'
$result = $conn->query("SELECT * FROM borrow_history WHERE id=$id AND status='borrowed'");
if ($result->num_rows != 1) {
    echo "<p>Borrow record not found or already returned.</p>";
    exit;
}
$borrow = $result->fetch_assoc();
$book_id = $borrow['book_id'];

// Begin transaction to update borrow record status and book availability
$conn->begin_transaction();

try {
    // Mark the borrow record as returned
    $conn->query("UPDATE borrow_history SET status='returned', return_date=NOW() WHERE id=$id");

    // Set book status to "available"
    $conn->query("UPDATE book SET status='available' WHERE id=$book_id");

    $conn->commit();

    echo "<p>Book marked as returned successfully. <a href='borrowhistory.php'>View Borrow History</a></p>";

} catch (Exception $e) {
    $conn->rollback();
    echo "<p>Error processing return: " . $e->getMessage() . "</p>";
}
