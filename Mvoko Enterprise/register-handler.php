<?php
include 'db-connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $idNumber = $_POST['id-number'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Validate phone number
    if (!preg_match("/^\d{9}$/", $phone)) {
        echo "<script>alert('Phone number must be exactly 9 digits.'); window.history.back();</script>";
        exit();
    }

    $phone = '+27' . $phone; // Prepend +27 to the phone number

    // Check if email or ID number already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR id_number = ?");
    $stmt->bind_param("ss", $email, $idNumber);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script>alert('Email or ID Number already exists.'); window.history.back();</script>";
    } else {
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (name, email, phone, id_number, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $idNumber, $password);

        if ($stmt->execute()) {
            echo "<script>alert('Registration successful!'); window.location.href = 'login.html';</script>";
        } else {
            echo "<script>alert('An error occurred during registration. Please try again.'); window.history.back();</script>";
        }
    }

    $stmt->close();
    $conn->close();
}
?>
