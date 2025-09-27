<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'librarian') {
    header("Location: login.php");
    exit;
}

include 'header.php';
include 'db.php';

if (!isset($_GET['id'])) {
    echo "<p>Invalid book ID.</p>";
    include 'footer.php';
    exit;
}

$id = intval($_GET['id']);

if (isset($_POST['update'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $author = $conn->real_escape_string($_POST['author']);
    $isbn = $conn->real_escape_string($_POST['isbn']);
    $genre = $conn->real_escape_string($_POST['genre']);
    $status = $conn->real_escape_string($_POST['status']);

    $sql = "UPDATE book SET title='$title', author='$author', isbn='$isbn', genre='$genre', status='$status' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<p class='text-success'>Book updated successfully. <a href='books.php'>Back to Books</a></p>";
        include 'footer.php';
        exit;
    } else {
        echo "<p class='text-danger'>Error updating book: " . $conn->error . "</p>";
    }
} else {
    $result = $conn->query("SELECT * FROM book WHERE id=$id");
    if ($result->num_rows != 1) {
        echo "<p>Book not found.</p>";
        include 'footer.php';
        exit;
    }
    $book = $result->fetch_assoc();
}
?>

<h2>Edit Book</h2>

<form method="POST" action="editbook.php?id=<?= $id ?>">
    <div class="mb-3">
        <label class="form-label">Title:</label>
        <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Author:</label>
        <input type="text" class="form-control" name="author" value="<?= htmlspecialchars($book['author']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">ISBN:</label>
        <input type="text" class="form-control" name="isbn" value="<?= htmlspecialchars($book['isbn']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Genre:</label>
        <input type="text" class="form-control" name="genre" value="<?= htmlspecialchars($book['genre']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Status:</label>
        <select name="status" class="form-select" required>
            <option value="available" <?= $book['status'] == 'available' ? 'selected' : '' ?>>Available</option>
            <option value="borrowed" <?= $book['status'] == 'borrowed' ? 'selected' : '' ?>>Borrowed</option>
        </select>
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update Book</button>
</form>

<p><a href="books.php">Back to Book Catalog</a></p>

<?php include 'footer.php'; ?>
