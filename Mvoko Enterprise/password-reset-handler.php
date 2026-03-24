<?php
include 'db-connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $newPassword = $_POST['new-password'];

    // Check if the email exists in the database
    $stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($oldPasswordHash);

    if ($stmt->fetch()) {
        // Compare the new password with the current one
        if (password_verify($newPassword, $oldPasswordHash)) {
            echo "<script>alert('New password cannot be the same as the old password.'); window.history.back();</script>";
        } else {
            $stmt->close();

            // Hash the new password
            $newPasswordHash = password_hash($newPassword, PASSWORD_BCRYPT);

            // Update the password in the database
            $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
            $updateStmt->bind_param("ss", $newPasswordHash, $email);

            if ($updateStmt->execute()) {
                echo "<script>alert('Password successfully updated. You can now log in with your new password.'); window.location.href = 'login.html';</script>";
            } else {
                echo "<script>alert('An error occurred while updating the password. Please try again later.'); window.history.back();</script>";
            }

            $updateStmt->close();
        }
    } else {
        echo "<script>alert('Email not found. Please check your input or register for an account.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
