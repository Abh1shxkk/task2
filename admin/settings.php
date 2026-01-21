<?php
require_once '../config.php';
require_once 'includes/auth.php';
requireLogin();

if (isset($_GET['logout'])) {
    logout();
}

// Handle form submission
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    updateSetting('site_name', $_POST['site_name']);
    updateSetting('phone', $_POST['phone']);
    updateSetting('email', $_POST['email']);
    updateSetting('footer_text', $_POST['footer_text']);
    updateSetting('footer_about', $_POST['footer_about']);
    
    // Handle logo upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = UPLOAD_PATH;
        $fileName = 'logo_' . time() . '_' . basename($_FILES['logo']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetPath)) {
            updateSetting('logo', 'uploads/' . $fileName);
        }
    }
    
    $success = 'Settings updated successfully!';
}

// Get current settings
$siteName = getSetting('site_name');
$phone = getSetting('phone');
$email = getSetting('email');
$footerText = getSetting('footer_text');
$footerAbout = getSetting('footer_about');
$logo = getSetting('logo');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - CarsDekho Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Site Settings</h1>
                <p class="text-gray-600">Manage header and footer content</p>
            </div>
            
            <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                <?= htmlspecialchars($success) ?>
            </div>
            <?php endif; ?>
            
            <div class="bg-white rounded-xl shadow-lg p-6">
                <form method="POST" enctype="multipart/form-data" class="space-y-6">
                    <h3 class="text-lg font-bold text-gray-700 border-b pb-2">Header Settings</h3>
                    
                    <!-- Logo -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Site Logo</label>
                        <div class="flex items-center gap-4">
                            <?php if ($logo): ?>
                            <img src="../<?= htmlspecialchars($logo) ?>" alt="Logo" class="h-16 object-contain bg-gray-100 rounded p-2">
                            <?php endif; ?>
                            <input type="file" name="logo" accept="image/*" 
                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                        </div>
                    </div>
                    
                    <!-- Site Name -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Site Name</label>
                        <input type="text" name="site_name" value="<?= htmlspecialchars($siteName) ?>" 
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition outline-none">
                    </div>
                    
                    <!-- Phone -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Phone Number</label>
                        <input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>" 
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition outline-none">
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" 
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition outline-none">
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-700 border-b pb-2 pt-4">Footer Settings</h3>
                    
                    <!-- Footer About -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Footer About Text</label>
                        <textarea name="footer_about" rows="3" 
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition outline-none"
                            placeholder="Description about your website..."><?= htmlspecialchars($footerAbout) ?></textarea>
                    </div>
                    
                    <!-- Footer Copyright -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Footer Copyright Text</label>
                        <textarea name="footer_text" rows="2" 
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition outline-none"><?= htmlspecialchars($footerText) ?></textarea>
                    </div>
                    
                    <button type="submit" 
                        class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-lg transition">
                        Save Settings
                    </button>
                </form>
            </div>
            
            <!-- Quick Links -->
            <div class="mt-6 bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Quick Links</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="nav_links.php" class="bg-blue-50 hover:bg-blue-100 p-4 rounded-lg text-center transition">
                        <span class="text-blue-600 font-medium">Manage Nav Links</span>
                    </a>
                    <a href="brands.php" class="bg-green-50 hover:bg-green-100 p-4 rounded-lg text-center transition">
                        <span class="text-green-600 font-medium">Manage Brands</span>
                    </a>
                    <a href="banners.php" class="bg-purple-50 hover:bg-purple-100 p-4 rounded-lg text-center transition">
                        <span class="text-purple-600 font-medium">Manage Banners</span>
                    </a>
                    <a href="cars.php" class="bg-orange-50 hover:bg-orange-100 p-4 rounded-lg text-center transition">
                        <span class="text-orange-600 font-medium">Manage Cars</span>
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
