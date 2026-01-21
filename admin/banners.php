<?php
require_once '../config.php';
require_once 'includes/auth.php';
requireLogin();

if (isset($_GET['logout'])) {
    logout();
}

$success = '';
$error = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Get image to delete
    $result = $conn->query("SELECT image FROM banners WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $banner = $result->fetch_assoc();
        if ($banner['image'] && file_exists('../' . $banner['image'])) {
            unlink('../' . $banner['image']);
        }
        $conn->query("DELETE FROM banners WHERE id = $id");
        $success = 'Banner deleted successfully!';
    }
}

// Handle Toggle Active
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $conn->query("UPDATE banners SET is_active = NOT is_active WHERE id = $id");
    $success = 'Banner status updated!';
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $subtitle = $conn->real_escape_string($_POST['subtitle']);
    $link = $conn->real_escape_string($_POST['link']);
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    $imagePath = '';
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = UPLOAD_PATH . 'banners/';
        $fileName = 'banner_' . time() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = 'uploads/banners/' . $fileName;
        }
    }
    
    if ($id > 0) {
        // Update
        $sql = "UPDATE banners SET title = '$title', subtitle = '$subtitle', link = '$link'";
        if ($imagePath) {
            // Delete old image
            $old = $conn->query("SELECT image FROM banners WHERE id = $id")->fetch_assoc();
            if ($old['image'] && file_exists('../' . $old['image'])) {
                unlink('../' . $old['image']);
            }
            $sql .= ", image = '$imagePath'";
        }
        $sql .= " WHERE id = $id";
        $conn->query($sql);
        $success = 'Banner updated successfully!';
    } else {
        // Insert
        if ($imagePath) {
            $conn->query("INSERT INTO banners (title, subtitle, image, link) VALUES ('$title', '$subtitle', '$imagePath', '$link')");
            $success = 'Banner added successfully!';
        } else {
            $error = 'Please upload an image';
        }
    }
}

// Get banner for editing
$editBanner = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = $conn->query("SELECT * FROM banners WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $editBanner = $result->fetch_assoc();
    }
}

// Get all banners
$banners = $conn->query("SELECT * FROM banners ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banners - CarsDekho Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Banners</h1>
                    <p class="text-gray-600">Manage homepage banners</p>
                </div>
                <button onclick="document.getElementById('addModal').classList.remove('hidden')" 
                    class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-6 rounded-lg transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Banner
                </button>
            </div>
            
            <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                <?= htmlspecialchars($success) ?>
            </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>
            
            <!-- Banners Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php while ($banner = $banners->fetch_assoc()): ?>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="relative">
                        <img src="../<?= htmlspecialchars($banner['image']) ?>" alt="<?= htmlspecialchars($banner['title']) ?>" 
                            class="w-full h-48 object-cover">
                        <span class="absolute top-2 right-2 px-2 py-1 rounded text-xs font-bold <?= $banner['is_active'] ? 'bg-green-500 text-white' : 'bg-gray-500 text-white' ?>">
                            <?= $banner['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg text-gray-800"><?= htmlspecialchars($banner['title']) ?: 'No Title' ?></h3>
                        <p class="text-gray-500 text-sm"><?= htmlspecialchars($banner['subtitle']) ?: 'No Subtitle' ?></p>
                        
                        <div class="flex gap-2 mt-4">
                            <a href="?edit=<?= $banner['id'] ?>" 
                                class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-center py-2 rounded-lg transition text-sm">
                                Edit
                            </a>
                            <a href="?toggle=<?= $banner['id'] ?>" 
                                class="flex-1 bg-gray-500 hover:bg-gray-600 text-white text-center py-2 rounded-lg transition text-sm">
                                Toggle
                            </a>
                            <a href="?delete=<?= $banner['id'] ?>" onclick="return confirm('Are you sure?')"
                                class="flex-1 bg-red-500 hover:bg-red-600 text-white text-center py-2 rounded-lg transition text-sm">
                                Delete
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            
            <?php if ($banners->num_rows == 0): ?>
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="text-gray-500">No banners yet. Click "Add Banner" to create one.</p>
            </div>
            <?php endif; ?>
        </main>
    </div>
    
    <!-- Add/Edit Modal -->
    <div id="addModal" class="<?= ($editBanner || isset($_GET['action'])) ? '' : 'hidden' ?> fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-lg">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-800"><?= $editBanner ? 'Edit Banner' : 'Add New Banner' ?></h2>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <?php if ($editBanner): ?>
                <input type="hidden" name="id" value="<?= $editBanner['id'] ?>">
                <?php endif; ?>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Banner Image *</label>
                    <?php if ($editBanner && $editBanner['image']): ?>
                    <img src="../<?= htmlspecialchars($editBanner['image']) ?>" alt="Current" class="h-24 object-cover rounded mb-2">
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/*" <?= $editBanner ? '' : 'required' ?>
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Title</label>
                    <input type="text" name="title" value="<?= $editBanner ? htmlspecialchars($editBanner['title']) : '' ?>" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Subtitle</label>
                    <input type="text" name="subtitle" value="<?= $editBanner ? htmlspecialchars($editBanner['subtitle']) : '' ?>" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Link URL</label>
                    <input type="url" name="link" value="<?= $editBanner ? htmlspecialchars($editBanner['link']) : '' ?>" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition outline-none"
                        placeholder="https://example.com">
                </div>
                
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal()" 
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 rounded-lg transition">
                        Cancel
                    </button>
                    <button type="submit" 
                        class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition">
                        <?= $editBanner ? 'Update Banner' : 'Add Banner' ?>
                    </button>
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
