<?php
session_start();
include 'config.php'; // make sure this file connects correctly to MySQL

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $message = trim($_POST['message']);

    // Simple validation
    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $_SESSION['msg'] = "Message sent successfully!";
        } else {
            $_SESSION['msg'] = "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $_SESSION['msg'] = "Please fill all the fields.";
    }

    header("Location: index.php");
    exit;
}
?>
