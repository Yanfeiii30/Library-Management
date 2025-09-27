<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'header.php';
?>

<h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
<p>Your role: <?= htmlspecialchars($_SESSION['role']) ?></p>

<p><a href="books.php" class="btn btn-primary">View Book Catalog</a></p>

<?php include 'footer.php'; ?>
