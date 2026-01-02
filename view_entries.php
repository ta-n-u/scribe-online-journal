<?php
session_start();
include 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch entries with ID added
$stmt = $conn->prepare("
    SELECT id, title, content, created_at
    FROM entries
    WHERE user_id = ?
    ORDER BY created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Your Journal Entries – Scribe</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 min-h-screen font-sans text-gray-800">

  <!-- Header -->
  <header class="bg-white/80 backdrop-blur-md shadow-md py-4 px-6 flex justify-between items-center fixed top-0 left-0 w-full z-50">
    <h1 class="text-3xl font-extrabold text-indigo-700 tracking-wide">Scribe</h1>
    <div class="space-x-6 text-lg">
        <a href="index.php" class="text-gray-700 hover:text-indigo-600 transition">Home</a>
        <a href="dashboard.php" class="text-indigo-600 font-semibold hover:text-indigo-700 transition">Dashboard</a>
        <a href="logout.php" class="text-red-600 hover:text-red-700 transition">Logout</a>
    </div>
  </header>

  <!-- Page Content -->
  <div class="pt-24 pb-10 max-w-4xl mx-auto px-4">

    <!-- Back Button -->
    <a href="dashboard.php" class="inline-flex items-center bg-white/70 backdrop-blur-md text-gray-700 px-4 py-2 rounded-full shadow hover:bg-white transition">
      ← Back to Dashboard
    </a>

    <main class="mt-8">

      <?php if ($result->num_rows > 0): ?>
        <h2 class="text-2xl font-semibold text-indigo-800 mb-6">Your Journal Entries</h2>

        <div class="space-y-6">
          <?php while ($row = $result->fetch_assoc()): ?>
            <div class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-lg border border-white/30">

              <p class="whitespace-pre-wrap text-gray-800 text-lg leading-relaxed">
                <?= htmlspecialchars($row['content']) ?>
              </p>

              <p class="mt-4 text-sm text-gray-600">
                🕒 <?= date("F j, Y, g:i a", strtotime($row['created_at'])) ?>
              </p>

              <!-- Edit + Delete Buttons -->
              <div class="mt-4 flex space-x-3">
                <a href="edit_entry.php?id=<?= $row['id'] ?>"
                   class="px-4 py-2 bg-indigo-500 text-white rounded-lg hover:bg-indigo-600 transition">
                  ✏️ Edit
                </a>

                <a href="delete_entry.php?id=<?= $row['id'] ?>"
                   onclick="return confirm('Are you sure you want to delete this entry?');"
                   class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                  🗑️ Delete
                </a>
              </div>

            </div>
          <?php endwhile; ?>
        </div>

      <?php else: ?>

        <div class="text-center mt-20">
          <h2 class="text-2xl font-semibold text-gray-700 mb-3">No Entries Yet</h2>
          <p class="text-gray-600 text-lg">Start writing your thoughts and memories today!</p>
          <a href="dashboard.php" class="mt-6 inline-block bg-indigo-600 text-white px-6 py-3 rounded-full shadow-lg">
            ✍️ Write Your First Entry
          </a>
        </div>

      <?php endif; ?>

    </main>

  </div>

</body>
</html>
