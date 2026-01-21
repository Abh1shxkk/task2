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
    $result = $conn->query("SELECT logo FROM brands WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $brand = $result->fetch_assoc();
        if ($brand['logo'] && file_exists('../' . $brand['logo'])) {
            unlink('../' . $brand['logo']);
        }
        $conn->query("DELETE FROM brands WHERE id = $id");
        $success = 'Brand deleted successfully!';
    }
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $link = $conn->real_escape_string($_POST['link']);
    $sort_order = (int)$_POST['sort_order'];
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    $logoPath = '';
    
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = UPLOAD_PATH . 'brands/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = 'brand_' . time() . '_' . basename($_FILES['logo']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetPath)) {
            $logoPath = 'uploads/brands/' . $fileName;
        }
    }
    
    if ($id > 0) {
        $sql = "UPDATE brands SET name = '$name', link = '$link', sort_order = $sort_order";
        if ($logoPath) {
            $old = $conn->query("SELECT logo FROM brands WHERE id = $id")->fetch_assoc();
            if ($old['logo'] && file_exists('../' . $old['logo'])) {
                unlink('../' . $old['logo']);
            }
            $sql .= ", logo = '$logoPath'";
        }
        $sql .= " WHERE id = $id";
        $conn->query($sql);
        $success = 'Brand updated successfully!';
    } else {
        $conn->query("INSERT INTO brands (name, logo, link, sort_order) VALUES ('$name', '$logoPath', '$link', $sort_order)");
        $success = 'Brand added successfully!';
    }
}

// Get brand for editing
$editBrand = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = $conn->query("SELECT * FROM brands WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $editBrand = $result->fetch_assoc();
    }
}

// Get all brands
$brands = $conn->query("SELECT * FROM brands ORDER BY sort_order ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brands - CarsDekho Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Popular Brands</h1>
                    <p class="text-gray-600">Manage brand logos and links</p>
                </div>
                <button onclick="document.getElementById('addModal').classList.remove('hidden')" 
                    class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-6 rounded-lg transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Brand
                </button>
            </div>
            
            <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6"><?= $success ?></div>
            <?php endif; ?>
            
            <!-- Brands Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <?php while ($brand = $brands->fetch_assoc()): ?>
                <div class="bg-white rounded-xl shadow p-4 text-center">
                    <div class="w-16 h-16 mx-auto mb-3 rounded-full bg-gray-100 flex items-center justify-center overflow-hidden">
                        <?php if ($brand['logo']): ?>
                        <img src="../<?= htmlspecialchars($brand['logo']) ?>" alt="<?= htmlspecialchars($brand['name']) ?>" class="w-full h-full object-contain">
                        <?php else: ?>
                        <span class="text-2xl font-bold text-gray-400"><?= strtoupper(substr($brand['name'], 0, 1)) ?></span>
                        <?php endif; ?>
                    </div>
                    <h3 class="font-semibold text-gray-800 text-sm truncate"><?= htmlspecialchars($brand['name']) ?></h3>
                    <p class="text-xs text-gray-400">Order: <?= $brand['sort_order'] ?></p>
                    <div class="flex gap-1 mt-3">
                        <a href="?edit=<?= $brand['id'] ?>" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-xs py-1 rounded">Edit</a>
                        <a href="?delete=<?= $brand['id'] ?>" onclick="return confirm('Delete this brand?')" class="flex-1 bg-red-500 hover:bg-red-600 text-white text-xs py-1 rounded">Delete</a>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </main>
    </div>
    
    <!-- Add/Edit Modal -->
    <div id="addModal" class="<?= ($editBrand || isset($_GET['action'])) ? '' : 'hidden' ?> fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-md">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-800"><?= $editBrand ? 'Edit Brand' : 'Add New Brand' ?></h2>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">✕</button>
            </div>
            
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <?php if ($editBrand): ?>
                <input type="hidden" name="id" value="<?= $editBrand['id'] ?>">
                <?php endif; ?>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Brand Logo</label>
                    <?php if ($editBrand && $editBrand['logo']): ?>
                    <img src="../<?= htmlspecialchars($editBrand['logo']) ?>" alt="Current" class="h-16 object-contain mb-2">
                    <?php endif; ?>
                    <input type="file" name="logo" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-orange-50 file:text-orange-700">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Brand Name *</label>
                    <input type="text" name="name" required value="<?= $editBrand ? htmlspecialchars($editBrand['name']) : '' ?>" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Link URL</label>
                    <input type="text" name="link" value="<?= $editBrand ? htmlspecialchars($editBrand['link']) : '#' ?>" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 outline-none">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="<?= $editBrand ? $editBrand['sort_order'] : 0 ?>" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 outline-none">
                </div>
                
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal()" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 rounded-lg">Cancel</button>
                    <button type="submit" class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg"><?= $editBrand ? 'Update' : 'Add Brand' ?></button>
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
