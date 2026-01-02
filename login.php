<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. MODIFICATION: Fetch id, name, password hash, and the is_admin status
    $stmt = $conn->prepare("SELECT id, name, password, is_admin FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        // 2. MODIFICATION: Bind the new is_admin result variable
        $stmt->bind_result($user_id, $name, $hash, $is_admin);
        $stmt->fetch();

        if (password_verify($password, $hash)) {
            $_SESSION['user_id']   = $user_id;
            $_SESSION['user_name'] = $name;
            // 3. MODIFICATION: Store the admin status in the session
            $_SESSION['is_admin']  = (bool)$is_admin; 
            
            // Check if the user is an admin and redirect to the admin panel
            if ($_SESSION['is_admin']) {
                 header("Location: admin/index.php"); 
                 exit;
            }
            
            // Default redirection for regular users
            header("Location: dashboard.php"); // or index.php
            exit;
        } else {
            $_SESSION['error'] = "Invalid password.";
        }
    } else {
        $_SESSION['error'] = "User not found.";
    }

    // Redirect back to the login page (assuming index.php shows the login form)
    header("Location: index.php"); 
    exit;
}
?>