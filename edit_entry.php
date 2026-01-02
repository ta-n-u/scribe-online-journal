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

// Fetch entry
$stmt = $conn->prepare("SELECT content FROM entries WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $entry_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$entry = $result->fetch_assoc();

if (!$entry) {
    header("Location: view_entries.php");
    exit;
}

// Update logic
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $updated_content = $_POST['content'];

    $update = $conn->prepare("UPDATE entries SET content = ? WHERE id = ? AND user_id = ?");
    $update->bind_param("sii", $updated_content, $entry_id, $user_id);
    $update->execute();

    header("Location: view_entries.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Edit Entry</title>
</head>
<body class="bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 min-h-screen">

<div class="max-w-3xl mx-auto mt-20 bg-white p-8 rounded-2xl shadow-lg">
  <h1 class="text-2xl font-bold text-indigo-700">Edit Entry</h1>

  <form method="POST" class="mt-6 space-y-4">
    <textarea name="content" class="w-full p-4 border rounded-xl bg-purple-50 min-h-[200px]"><?= htmlspecialchars($entry['content']) ?></textarea>

    <button class="px-6 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700">
      Save Changes
    </button>

    <a href="view_entries.php" class="ml-3 text-gray-700 underline">Cancel</a>
  </form>
</div>

</body>
</html>
