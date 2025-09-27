<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'header.php';
include 'db.php';

$keyword = urldecode($_GET['keyword'] ?? '');
$keyword_escaped = $conn->real_escape_string($keyword);

$sql = "SELECT * FROM book";
if ($keyword != '') {
    $sql .= " WHERE title LIKE '%$keyword_escaped%' OR author LIKE '%$keyword_escaped%' OR genre LIKE '%$keyword_escaped%' OR isbn LIKE '%$keyword_escaped%'";
}

$result = $conn->query($sql);
?>

<h2>Book Catalog</h2>

<form method="GET" action="books.php" class="mb-3">
    <div class="input-group">
        <input type="text" name="keyword" class="form-control" placeholder="Search books..." value="<?= htmlspecialchars($keyword) ?>">
        <button class="btn btn-outline-secondary" type="submit">Search</button>
    </div>
</form>

<?php
if ($result && $result->num_rows > 0) {
    echo '<ul class="list-group">';
    while ($book = $result->fetch_assoc()) {
        echo '<li class="list-group-item d-flex justify-content-between align-items-center">';
        echo '<div><strong>' . htmlspecialchars($book['title']) . '</strong> by ' . htmlspecialchars($book['author']);
        echo ' - ' . htmlspecialchars($book['genre']) . ' - ISBN: ' . htmlspecialchars($book['isbn']) . ' - Status: ' . htmlspecialchars($book['status']);
        echo '</div>';
        echo '<div>';
        if ($_SESSION['role'] == 'librarian') {
            echo '<a class="btn btn-sm btn-warning me-2" href="editbook.php?id=' . $book['id'] . '">Edit</a>';
            echo '<a class="btn btn-sm btn-danger" href="deletebook.php?id=' . $book['id'] . '" onclick="return confirm(\'Delete this book?\');">Delete</a>';
        }
        if ($book['status'] == 'available' && $_SESSION['role'] == 'user') {
            echo '<a class="btn btn-sm btn-primary ms-2" href="borrowbook.php?id=' . $book['id'] . '">Borrow</a>';
        }
        echo '</div>';
        echo '</li>';
    }
    echo '</ul>';
} else {
    echo '<p>No books found.</p>';
}

include 'footer.php';
