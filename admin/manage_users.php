<?php 
// SECURITY CHECK: Includes config.php and checks admin status
include 'check_admin.php'; 

// Function to handle database updates
function update_admin_status($conn, $user_id, $status) {
    $status = ($status == 1) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE users SET is_admin = ? WHERE id = ?");
    $stmt->bind_param("ii", $status, $user_id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "User ID $user_id privileges updated successfully.";
    } else {
        $_SESSION['error'] = "Error updating user privileges: " . $conn->error;
    }
    $stmt->close();
}

// --------------------
// Handle POST Actions
// --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id']) && isset($_POST['action'])) {

    $target_user_id = (int)$_POST['user_id'];
    $action = $_POST['action'];

    if ($target_user_id === $_SESSION['user_id']) {
        $_SESSION['error'] = "You cannot change your own admin role.";
    } else {
        if ($action === 'grant_admin') update_admin_status($conn, $target_user_id, 1);
        if ($action === 'remove_admin') update_admin_status($conn, $target_user_id, 0);
    }

    header("Location: manage_users.php");
    exit();
}

// --------------------
// Fetch All Users
// --------------------
$sql = "SELECT id, name, email, is_admin, created_at
        FROM users
        ORDER BY is_admin DESC, created_at ASC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- HEADER -->
    <header class="bg-white shadow p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-indigo-600">Manage User Accounts</h1>
        <a href="index.php" class="text-sm px-4 py-2 bg-gray-700 text-white rounded hover:bg-gray-900 transition">
            ← Back to Dashboard
        </a>
    </header>

    <div class="max-w-6xl mx-auto mt-8 bg-white p-6 rounded-xl shadow-lg">

        <!-- Messages -->
        <?php if (isset($_SESSION['message'])): ?>
            <p class="mb-4 p-3 bg-green-100 border border-green-300 text-green-700 rounded">
                <?= $_SESSION['message']; unset($_SESSION['message']); ?>
            </p>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <p class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded">
                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            </p>
        <?php endif; ?>

        <!-- TABLE -->
        <?php if ($result->num_rows > 0): ?>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse bg-white">
                <thead>
                    <tr class="bg-indigo-600 text-white">
                        <th class="p-3 text-left">ID</th>
                        <th class="p-3 text-left">Name</th>
                        <th class="p-3 text-left">Email</th>
                        <th class="p-3 text-left">Registered On</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="border-b hover:bg-gray-100 <?= $row['is_admin'] ? 'bg-yellow-50 font-semibold' : '' ?>">
                        <td class="p-3"><?= htmlspecialchars($row['id']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($row['name']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($row['email']) ?></td>
                        <td class="p-3"><?= htmlspecialchars($row['created_at']) ?></td>

                        <td class="p-3">
                            <?= $row['is_admin'] ? 'Admin 👑' : 'User' ?>
                        </td>

                        <td class="p-3 text-center">

                            <!-- Prevent changing your own access -->
                            <?php if ($row['id'] != $_SESSION['user_id']): ?>

                                <?php if ($row['is_admin']): ?>
                                    <!-- Remove Admin -->
                                    <form method="POST" class="inline-block">
                                        <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="action" value="remove_admin">
                                        <button 
                                            class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-700 transition">
                                            Remove Admin
                                        </button>
                                    </form>

                                <?php else: ?>
                                    <!-- Grant Admin -->
                                    <form method="POST" class="inline-block">
                                        <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="action" value="grant_admin">
                                        <button 
                                            class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-700 transition">
                                            Grant Admin
                                        </button>
                                    </form>
                                <?php endif; ?>

                            <?php else: ?>
                                <span class="text-gray-500 italic">Current User</span>
                            <?php endif; ?>

                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>

        </div>
        <?php else: ?>
            <p class="text-gray-600 mt-4">No users registered yet.</p>
        <?php endif; ?>

    </div>

</body>
</html>
