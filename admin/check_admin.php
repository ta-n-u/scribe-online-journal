<?php
session_start();
include '../config.php'; // Important: Use relative path to config.php

// 1. Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Not logged in: Redirect to main login page
    $_SESSION['error'] = "Please log in to access the admin panel.";
    header("Location: ../login.php");
    exit();
}

// 2. Check if the logged-in user has admin rights
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    // Logged in, but not an admin: Redirect away
    $_SESSION['error'] = "Access denied. You do not have administrative privileges.";
    header("Location: ../dashboard.php"); // Send them back to their regular dashboard
    exit();
}
// If both checks pass, the script continues to the admin page content
?>