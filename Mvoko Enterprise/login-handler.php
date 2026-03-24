<?php
include 'db-connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch user data based on email
    $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($hashedPassword);

    if ($stmt->fetch()) {
        // Verify the entered password against the hashed password in the database
        if (password_verify($password, $hashedPassword)) {
            echo "<script>alert('Login successful!'); window.location.href = 'dashboard.html';</script>";
        } else {
            echo "<script>alert('Invalid password. Please try again.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Email not found. Please register first.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
