<?php 
// 1. SECURITY CHECK & CONFIG
include 'check_admin.php'; 

$entry_id = null;
$entry = null;

// ------------------------------------------------------------------
// A. HANDLE FORM SUBMISSION (UPDATE ENTRY)
// ------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['entry_id'])) {
    $entry_id = (int)$_POST['entry_id'];
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (empty($title) || empty($content)) {
        $_SESSION['error'] = "Title and content fields cannot be empty.";
        // Fall through to display the form again with error
    } else {
        // Prepare and execute the UPDATE query
        $stmt = $conn->prepare("UPDATE entries SET title = ?, content = ? WHERE id = ?");
        $stmt->bind_param("ssi", $title, $content, $entry_id);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Entry ID **{$entry_id}** updated successfully!";
            // Redirect back to the entry list after successful update
            header("Location: manage_entries.php");
            exit();
        } else {
            $_SESSION['error'] = "Database error during update: " . $stmt->error;
        }
        $stmt->close();
    }
} 
// ------------------------------------------------------------------
// B. HANDLE PAGE LOAD (FETCH ENTRY DATA)
// ------------------------------------------------------------------
else if (isset($_GET['id'])) {
    $entry_id = (int)$_GET['id'];

    // Fetch the entry data along with the author's name
    $stmt = $conn->prepare("SELECT e.id, e.title, e.content, u.name AS author FROM entries e JOIN users u ON e.user_id = u.id WHERE e.id = ?");
    $stmt->bind_param("i", $entry_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $entry = $result->fetch_assoc();
    } else {
        $_SESSION['error'] = "Error: Entry not found.";
        header("Location: manage_entries.php");
        exit();
    }
    $stmt->close();
} else {
    $_SESSION['error'] = "Error: No entry ID specified for editing.";
    header("Location: manage_entries.php");
    exit();
}
// If we reach here, we have either fetched the data or failed a POST submission, 
// so we continue to the HTML part to display the form.

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Entry #<?php echo $entry_id; ?></title>
</head>
<body>
    <h1>Edit Journal Entry</h1>
    <p><a href="manage_entries.php">← Back to Manage Entries</a></p>

    <?php 
    // Display error messages from failed POST submission or initial checks
    if (isset($_SESSION['error'])) {
        echo '<p style="color: red;">' . $_SESSION['error'] . '</p>';
        unset($_SESSION['error']);
    }
    
    // If we have the entry data (fetched by GET or failed POST), display the form
    if ($entry): 
    ?>
    
    <p>Editing Entry by: <strong><?php echo htmlspecialchars($entry['author']); ?></strong></p>

    <form method="POST">
        <input type="hidden" name="entry_id" value="<?php echo htmlspecialchars($entry['id']); ?>">

        <label for="title">Title:</label><br>
        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($entry['title']); ?>" required style="width: 80%; padding: 10px;"><br><br>

        <label for="content">Content:</label><br>
        <textarea id="content" name="content" rows="15" required style="width: 80%; padding: 10px;"><?php echo htmlspecialchars($entry['content']); ?></textarea><br><br>

        <button type="submit" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; cursor: pointer;">Save Changes</button>
    </form>

    <?php endif; ?>

</body>
</html>