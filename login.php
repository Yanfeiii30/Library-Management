<?php
session_start();
include 'db.php';

// Redirect already logged-in users
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

// Handle login form
if (isset($_POST['login'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $user = $result->fetch_assoc();
        // You can use password_hash for real passwords, or plain match if your database is plain text
        if (password_verify($password, $user['password']) || $password === $user['password']) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    } else {
        $error = "Invalid username or password.";
    }
}
include 'header.php';
?>

<h2>Login</h2>
<?php if (isset($error)) { echo "<p class='text-danger'>$error</p>"; } ?>

<form method="POST" action="login.php">
    <div class="mb-3">
        <label for="username" class="form-label">Username:</label>
        <input id="username" type="text" class="form-control" name="username" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password:</label>
        <input id="password" type="password" class="form-control" name="password" required>
    </div>
    <button type="submit" name="login" class="btn btn-primary">Login</button>
</form>

<p>Don't have an account? <a href="register.php">Register here</a>.</p>

<?php include 'footer.php'; ?>
