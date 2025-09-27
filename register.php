<?php
session_start();
include 'db.php';

// Processing registration
if (isset($_POST['register'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $error = "Passwords do not match";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } else {
        $result = $conn->query("SELECT id FROM users WHERE username='$username'");
        if ($result->num_rows > 0) {
            $error = "Username already taken";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password_hash', 'user')";
            if ($conn->query($sql) === TRUE) {
                header('Location: login.php?registered=1');
                exit;
            } else {
                $error = "Error registering user: " . $conn->error;
            }
        }
    }
}

include 'header.php';
?>

<h2>Register</h2>

<?php if (isset($error)) { echo "<p class='text-danger'>$error</p>"; } ?>

<form method="POST" action="register.php">
    <div class="mb-3">
        <label for="username" class="form-label">Username:</label>
        <input id="username" type="text" class="form-control" name="username" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Password:</label>
        <input id="password" type="password" class="form-control" name="password" required>
    </div>
    <div class="mb-3">
        <label for="confirm_password" class="form-label">Confirm Password:</label>
        <input id="confirm_password" type="password" class="form-control" name="confirm_password" required>
    </div>
    <button type="submit" name="register" class="btn btn-primary">Register</button>
</form>

<p>Already have an account? <a href="login.php">Login here</a>.</p>

<?php include 'footer.php'; ?>
