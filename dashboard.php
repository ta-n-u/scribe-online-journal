<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'], $_POST['content'])) {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (!empty($title) && !empty($content)) {
        $stmt = $conn->prepare("INSERT INTO entries (user_id, title, content) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $title, $content);
        $stmt->execute();
    }

    header("Location: dashboard.php");
    exit();
}

?>
<?php if (isset($_SESSION['success'])): ?>
  <div class="bg-green-100 text-green-800 px-6 py-3 rounded mb-4">
    <?= $_SESSION['success']; ?>
  </div>
  <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard – Scribe</title>

  <!-- Fonts + Tailwind -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>

  <script>
    tailwind.config = { darkMode: 'class' }
  </script>

  <style>
    .font-serif { font-family: 'Playfair Display', serif; }
    .font-sans { font-family: 'Inter', sans-serif; }

    .animate-fade-up {
      animation: fadeUp 0.6s ease-out forwards;
    }
    @keyframes fadeUp {
      0% { opacity: 0; transform: translateY(20px); }
      100% { opacity: 1; transform: translateY(0); }
    }
  </style>

</head>
<body class="bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-gray-200 font-sans">

<!-- Navbar -->
<header class="fixed top-0 w-full bg-white/80 dark:bg-gray-800/80 backdrop-blur-md shadow-sm z-50">
  <div class="max-w-7xl mx-auto flex justify-between items-center p-4 lg:px-8">
    <div class="text-2xl md:text-3xl font-bold font-serif text-indigo-700 dark:text-indigo-400">Scribe</div>
    <nav class="hidden md:flex gap-6 items-center">
      <a href="index.php" class="hover:text-indigo-700 dark:hover:text-indigo-400 transition">Home</a>
      <a href="view_entries.php" class="hover:text-indigo-700 dark:hover:text-indigo-400 transition">Entries</a>
      <a href="logout.php" class="px-5 py-2 text-sm bg-red-500 text-white rounded-full hover:bg-red-600">Logout</a>
    </nav>
  </div>
</header>

<!-- Page Content -->
<section class="pt-28 pb-16">
  <div class="max-w-4xl mx-auto animate-fade-up px-4">

    <!-- Greeting Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 mb-10">
      <h1 class="text-3xl font-serif font-bold text-gray-900 dark:text-white mb-4">
        Welcome back 👋
      </h1>
      <p class="text-gray-600 dark:text-gray-300 text-lg">
        What would you like to write today?
      </p>
    </div>

    <!-- Entry Form -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8">
      <h2 class="text-2xl font-serif font-bold mb-6 text-gray-900 dark:text-white">📝 New Journal Entry</h2>

      <form method="POST" action="dashboard.php" class="space-y-4">

      <input
  type="text"
  name="title"
  placeholder="Entry title..."
  class="w-full p-4 border border-gray-300 dark:border-gray-700 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700"
  required
/>

        <textarea
          name="content"
          rows="7"
          placeholder="Write your thoughts here..."
          class="w-full p-4 border border-gray-300 dark:border-gray-700 rounded-xl shadow-sm focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 resize-none"
        ></textarea>

        <button
          type="submit"
          class="w-full bg-indigo-700 text-white py-3 rounded-full shadow-md hover:bg-indigo-800 transition hover:scale-[1.02]"
        >
          Save Entry
        </button>
      </form>

      <div class="text-center mt-6">
        <a
          href="view_entries.php"
          class="inline-block bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 px-5 py-2 rounded-full hover:bg-indigo-200 dark:hover:bg-indigo-800 transition"
        >
          📚 View Previous Entries
        </a>
      </div>
    </div>

  </div>
</section>

</body>
</html>
