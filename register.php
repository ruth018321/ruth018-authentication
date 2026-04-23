<?php
session_start();
require_once("db.php");

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (email, username, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $email, $username, $hashedPassword);

        if ($stmt->execute()) {
            $success = "You have successfully registered! Please log in.";
        } else {
            $error = "Registration failed. Try a different email or username.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - BMYS School</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function checkStrength(password) {
            let strengthBar = document.getElementById("strength-bar");
            let strength = 0;

            if (password.match(/[a-z]+/)) strength++;
            if (password.match(/[A-Z]+/)) strength++;
            if (password.match(/[0-9]+/)) strength++;
            if (password.match(/[$@#&!]+/)) strength++;
            if (password.length >= 8) strength++;

            strengthBar.value = strength;
        }
    </script>
</head>
<body class="login-body">
    <div class="login-container">
        <form method="POST">
            <h2>Register</h2>
            <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
            <?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required onkeyup="checkStrength(this.value)">
            <meter max="5" id="strength-bar"></meter>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <button type="submit">Register</button>
            <p>Already have an account? <a href="index.php">Login</a></p>
        </form>
    </div>
</body>
</html>