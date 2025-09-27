<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'librarian') {
    header("Location: login.php");
    exit;
}

include 'header.php';
include 'db.php';

if (isset($_POST['add'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $isbn = $conn->real_escape_string($_POST['isbn']);
    $genre = $conn->real_escape_string($_POST['genre']);
    $status = 'available';

    $sql = "INSERT INTO book (title, author, isbn, genre, status) VALUES ('$title', '$author', '$isbn', '$genre', '$status')";
    if ($conn->query($sql) === TRUE) {
        echo "<p class='text-success'>Book added successfully. <a href='books.php'>View Books</a></p>";
    } else {
        echo "<p class='text-danger'>Error adding book: " . $conn->error . "</p>";
    }
}
?>

<h2>Add New Book</h2>

<form method="POST" action="addbook.php">
    <div class="mb-3">
        <label class="form-label">Title:</label>
        <input type="text" class="form-control" name="title" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Author:</label>
        <input type="text" class="form-control" name="author" required>
    </div>
    <div class="mb-3">
        <label class="form-label">ISBN:</label>
        <input type="text" class="form-control" name="isbn" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Genre:</label>
        <input type="text" class="form-control" name="genre" required>
    </div>
    <button type="submit" name="add" class="btn btn-primary">Add Book</button>
</form>

<p><a href="books.php">Back to Book Catalog</a></p>

<?php include 'footer.php'; ?>
