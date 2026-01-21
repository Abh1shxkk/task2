<?php
require_once '../config.php';
require_once 'includes/auth.php';
requireLogin();

if (isset($_GET['logout'])) {
    logout();
}

$success = '';
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'header';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM nav_links WHERE id = $id");
    $success = 'Link deleted!';
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $url = $conn->real_escape_string($_POST['url']);
    $location = $conn->real_escape_string($_POST['location']);
    $sort_order = (int)$_POST['sort_order'];
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    if ($id > 0) {
        $conn->query("UPDATE nav_links SET title = '$title', url = '$url', location = '$location', sort_order = $sort_order WHERE id = $id");
        $success = 'Link updated!';
    } else {
        $conn->query("INSERT INTO nav_links (title, url, location, sort_order) VALUES ('$title', '$url', '$location', $sort_order)");
        $success = 'Link added!';
    }
    $tab = $location;
}

// Get link for editing
$editLink = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = $conn->query("SELECT * FROM nav_links WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $editLink = $result->fetch_assoc();
        $tab = $editLink['location'];
    }
}

// Get links
$headerLinks = $conn->query("SELECT * FROM nav_links WHERE location = 'header' ORDER BY sort_order ASC");
$footerLinks = $conn->query("SELECT * FROM nav_links WHERE location = 'footer' ORDER BY sort_order ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation Links - CarsDekho Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Navigation Links</h1>
                    <p class="text-gray-600">Manage header and footer navigation</p>
                </div>
                <button onclick="document.getElementById('addModal').classList.remove('hidden')" 
                    class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-6 rounded-lg transition">
                    + Add Link
                </button>
            </div>
            
            <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6"><?= $success ?></div>
            <?php endif; ?>
            
            <!-- Tabs -->
            <div class="flex gap-2 mb-6">
                <a href="?tab=header" class="px-4 py-2 rounded-lg <?= $tab == 'header' ? 'bg-orange-500 text-white' : 'bg-white text-gray-700' ?>">Header Links</a>
                <a href="?tab=footer" class="px-4 py-2 rounded-lg <?= $tab == 'footer' ? 'bg-orange-500 text-white' : 'bg-white text-gray-700' ?>">Footer Links</a>
            </div>
            
            <!-- Links Table -->
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">URL</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php 
                        $links = $tab == 'header' ? $headerLinks : $footerLinks;
                        while ($link = $links->fetch_assoc()): 
                        ?>
                        <tr>
                            <td class="px-6 py-4 text-sm text-gray-500"><?= $link['sort_order'] ?></td>
                            <td class="px-6 py-4 font-medium text-gray-800"><?= htmlspecialchars($link['title']) ?></td>
                            <td class="px-6 py-4 text-sm text-blue-500"><?= htmlspecialchars($link['url']) ?></td>
                            <td class="px-6 py-4">
                                <a href="?edit=<?= $link['id'] ?>" class="text-blue-500 hover:underline mr-3">Edit</a>
                                <a href="?delete=<?= $link['id'] ?>&tab=<?= $tab ?>" onclick="return confirm('Delete?')" class="text-red-500 hover:underline">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <!-- Add/Edit Modal -->
    <div id="addModal" class="<?= $editLink ? '' : 'hidden' ?> fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-800"><?= $editLink ? 'Edit Link' : 'Add New Link' ?></h2>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">✕</button>
            </div>
            
            <form method="POST" class="space-y-4">
                <?php if ($editLink): ?>
                <input type="hidden" name="id" value="<?= $editLink['id'] ?>">
                <?php endif; ?>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Title *</label>
                    <input type="text" name="title" required value="<?= $editLink ? htmlspecialchars($editLink['title']) : '' ?>" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">URL *</label>
                    <input type="text" name="url" required value="<?= $editLink ? htmlspecialchars($editLink['url']) : '#' ?>" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Location</label>
                    <select name="location" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 outline-none">
                        <option value="header" <?= ($editLink && $editLink['location'] == 'header') ? 'selected' : '' ?>>Header</option>
                        <option value="footer" <?= ($editLink && $editLink['location'] == 'footer') ? 'selected' : '' ?>>Footer</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="<?= $editLink ? $editLink['sort_order'] : 0 ?>" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 outline-none">
                </div>
                
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 rounded-lg">Cancel</button>
                    <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg">Save</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function closeModal() {
            document.getElementById('addModal').classList.add('hidden');
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    </script>
</body>
</html>
