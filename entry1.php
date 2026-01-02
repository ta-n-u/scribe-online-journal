<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Write Journal - Scribe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white p-6">
    <h2 class="text-2xl font-bold mb-4">Write Your Journal</h2>
    
    <form method="POST" action="entry.php" class="max-w-2xl mx-auto">
        <textarea
            name="content"
            rows="10"
            placeholder="Start writing your thoughts here..."
            class="w-full p-4 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
        ></textarea>
        <div class="flex justify-end mt-4">
            <button
                type="submit"
                name="submit"
                class="bg-indigo-700 text-white px-6 py-2 rounded-full hover:bg-indigo-800"
            >
                Save Entry
            </button>
        </div>
    </form>

    <div class="mt-4">
        <a href="view_entries.php" class="text-indigo-600 underline">View Previous Entries</a> |
        <a href="logout.php" class="text-red-600 underline">Logout</a>
    </div>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    require_once 'config.php';
    $user_id = $_SESSION['user_id'];
    $content = trim($_POST['content']);

    if (!empty($content)) {
        $stmt = $conn->prepare("INSERT INTO entries (user_id, content) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $content);
        if ($stmt->execute()) {
            echo "<script>alert('Journal entry saved!');</script>";
        } else {
            echo "<script>alert('Failed to save entry');</script>";
        }
    }
}
?>
