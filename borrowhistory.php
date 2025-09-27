<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'header.php';
include 'db.php';

$userRole = $_SESSION['role'];
$user = $_SESSION['username'];

$where = "";
if ($userRole == 'user') {
    $userResult = $conn->query("SELECT id FROM users WHERE username='$user'");
    $userId = $userResult->fetch_assoc()['id'];
    $where = " WHERE user_id=$userId";
}

$sql = "SELECT bh.id, b.title, u.username, bh.status, bh.borrow_date, bh.return_date
        FROM borrow_history bh
        JOIN book b ON bh.book_id = b.id
        JOIN users u ON bh.user_id = u.id
        $where
        ORDER BY bh.borrow_date DESC";

$result = $conn->query($sql);

echo "<h2>Borrow History</h2>";
echo "<p><a href='index.php'>Home</a> | <a href='logout.php'>Logout</a></p>";

if ($result->num_rows > 0) {
    echo "<table class='table table-bordered'>
        <thead><tr><th>Book</th><th>User</th><th>Status</th><th>Borrow Date</th><th>Return Date</th>";
    if ($userRole == 'librarian') {
        echo "<th>Action</th>";
    }
    echo "</tr></thead><tbody>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['title']) . "</td>
                <td>" . htmlspecialchars($row['username']) . "</td>
                <td>" . htmlspecialchars($row['status']) . "</td>
                <td>" . htmlspecialchars($row['borrow_date']) . "</td>
                <td>" . ($row['return_date'] ? htmlspecialchars($row['return_date']) : '-') . "</td>";

        if ($userRole == 'librarian') {
            if ($row['status'] == 'borrowed') {
                echo "<td><a class='btn btn-sm btn-success' href='returnbook.php?id=" . $row['id'] . "' onclick=\"return confirm('Mark this book as returned?');\">Return</a></td>";
            } else {
                echo "<td>-</td>";
            }
        }
        echo "</tr>";
    }
    echo "</tbody></table>";
} else {
    echo "<p>No borrow history found.</p>";
}

include 'footer.php';
