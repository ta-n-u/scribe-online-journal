<?php 
// **SECURITY CHECK**: Includes config.php and checks admin status
include 'check_admin.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Entries - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- HEADER -->
    <header class="bg-white shadow p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-indigo-600">Manage Journal Entries</h1>
        <a href="index.php" class="text-sm px-4 py-2 bg-gray-700 text-white rounded hover:bg-gray-900 transition">
            ← Back to Dashboard
        </a>
    </header>

    <div class="max-w-6xl mx-auto mt-8 bg-white p-6 rounded-xl shadow-lg">

        <!-- PAGE TITLE -->
        <h2 class="text-xl font-semibold mb-4">All Journal Entries</h2>

        <?php
        // Fetch all entries from DB
        $sql = "SELECT e.id, e.title, e.content, u.name AS author 
                FROM entries e 
                JOIN users u ON e.user_id = u.id 
                ORDER BY e.created_at DESC";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
        ?>

        <!-- TABLE -->
        <div class="overflow-x-auto">
            <table class="w-full border-collapse bg-white">
                <thead>
                    <tr class="bg-indigo-600 text-white">
                        <th class="p-3 text-left">ID</th>
                        <th class="p-3 text-left">Title</th>
                        <th class="p-3 text-left">Author</th>
                        <th class="p-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>

                <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="border-b hover:bg-gray-100">
                        <td class="p-3"><?= htmlspecialchars($row['id']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($row['title']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($row['author']) ?></td>

                        <td class="p-3 flex gap-3 justify-center">

                            <!-- Edit Button -->
                            <a href="edit_entry.php?id=<?= $row['id'] ?>" 
                               class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-700 transition">
                                Edit
                            </a>

                            <!-- Delete Button -->
                            <a href="delete_entry.php?id=<?= $row['id'] ?>" 
                               onclick="return confirm('Are you sure you want to delete this entry?')"
                               class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-700 transition">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>

                </tbody>
            </table>
        </div>

        <?php
        } else {
            echo "<p class='text-gray-600 mt-4'>No entries found.</p>";
        }
        ?>

    </div>

</body>
</html>
