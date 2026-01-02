<?php 
// 1. SECURITY CHECK: Includes config.php and checks admin status
include 'check_admin.php'; 

// Check if an entry ID was provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Error: No entry ID provided for deletion.";
    header("Location: manage_entries.php");
    exit();
}

// Ensure the ID is a safe integer
$entry_id = (int)$_GET['id'];

// 2. Perform the Database Deletion
$stmt = $conn->prepare("DELETE FROM entries WHERE id = ?");
$stmt->bind_param("i", $entry_id);

if ($stmt->execute()) {
    // Check if any row was actually deleted
    if ($stmt->affected_rows > 0) {
        $_SESSION['message'] = "Entry ID **{$entry_id}** successfully deleted.";
    } else {
        $_SESSION['error'] = "Error: Entry ID **{$entry_id}** not found or already deleted.";
    }
} else {
    $_SESSION['error'] = "Database error during deletion: " . $stmt->error;
}

$stmt->close();

// 3. Redirect back to the entry management page
header("Location: manage_entries.php");
exit();

?>