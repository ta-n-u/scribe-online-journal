<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: view_entries.php");
    exit;
}

$entry_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Delete only if entry belongs to user
$stmt = $conn->prepare("DELETE FROM entries WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $entry_id, $user_id);
$stmt->execute();

header("Location: view_entries.php");
exit;
?>
