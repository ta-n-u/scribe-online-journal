<?php 
// SECURITY CHECK – must be first
include 'check_admin.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard – Scribe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 min-h-screen text-gray-800 font-sans">

    <!-- Header -->
    <header class="bg-white/80 backdrop-blur-md shadow-md py-4 px-6 flex justify-between items-center fixed top-0 left-0 w-full z-50">
        <h1 class="text-3xl font-extrabold text-indigo-700 tracking-wide">Scribe Admin</h1>

        <nav class="space-x-6 text-lg">
            <a href="../index.php" class="text-gray-700 hover:text-indigo-600 transition">Home</a>
            <a href="../logout.php" class="text-red-600 hover:text-red-700 transition font-medium">Logout</a>
        </nav>
    </header>

    <!-- Content Wrapper (push down from header) -->
    <div class="pt-28 pb-16 px-4">

        <div class="max-w-4xl mx-auto">
            <!-- Welcome Section -->
            <div class="bg-white/80 backdrop-blur-md p-8 rounded-2xl shadow-lg border border-white/30 mb-8">
                <h2 class="text-3xl font-semibold text-indigo-800 mb-3">
                    Welcome, Administrator <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
                </h2>
                <p class="text-gray-700 text-lg leading-relaxed">
                    This is your central control panel for managing the Scribe Journal website.
                </p>
            </div>

            <!-- Admin Tasks -->
            <div class="grid md:grid-cols-2 gap-6">

                <!-- Manage Entries Card -->
                <a href="manage_entries.php" 
                   class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-md hover:shadow-xl border border-white/30 transition transform hover:-translate-y-1">
                    <h3 class="text-xl font-semibold text-indigo-700 mb-2 flex items-center gap-2">
                        📚 Manage Journal Entries
                    </h3>
                    <p class="text-gray-700">
                        Edit or delete entries created by any user.
                    </p>
                </a>

                <!-- Manage Users Card -->
                <a href="manage_users.php"
                   class="bg-white/80 backdrop-blur-md p-6 rounded-2xl shadow-md hover:shadow-xl border border-white/30 transition transform hover:-translate-y-1">
                    <h3 class="text-xl font-semibold text-indigo-700 mb-2 flex items-center gap-2">
                        👤 Manage User Accounts
                    </h3>
                    <p class="text-gray-700">
                        View users and assign roles such as admin or standard user.
                    </p>
                </a>

            </div>
        </div>

    </div>

</body>
</html>
