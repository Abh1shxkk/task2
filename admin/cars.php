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
    $result = $conn->query("SELECT image FROM cars WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $car = $result->fetch_assoc();
        if ($car['image'] && file_exists('../' . $car['image'])) {
            unlink('../' . $car['image']);
        }
        $conn->query("DELETE FROM cars WHERE id = $id");
        $success = 'Car deleted successfully!';
    }
}

// Handle Toggle Active
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $conn->query("UPDATE cars SET is_active = NOT is_active WHERE id = $id");
    $success = 'Car status updated!';
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $price = $conn->real_escape_string($_POST['price']);
    $category = $conn->real_escape_string($_POST['category']);
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    $imagePath = '';
    
    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = UPLOAD_PATH . 'cars/';
        $fileName = 'car_' . time() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = 'uploads/cars/' . $fileName;
        }
    }
    
    if ($id > 0) {
        // Update
        $sql = "UPDATE cars SET name = '$name', price = '$price', category = '$category'";
        if ($imagePath) {
            $old = $conn->query("SELECT image FROM cars WHERE id = $id")->fetch_assoc();
            if ($old['image'] && file_exists('../' . $old['image'])) {
                unlink('../' . $old['image']);
            }
            $sql .= ", image = '$imagePath'";
        }
        $sql .= " WHERE id = $id";
        $conn->query($sql);
        $success = 'Car updated successfully!';
    } else {
        // Insert
        if ($imagePath) {
            $conn->query("INSERT INTO cars (name, price, image, category) VALUES ('$name', '$price', '$imagePath', '$category')");
            $success = 'Car added successfully!';
        } else {
            $error = 'Please upload an image';
        }
    }
}

// Get car for editing
$editCar = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $result = $conn->query("SELECT * FROM cars WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $editCar = $result->fetch_assoc();
    }
}

// Filter
$filter = isset($_GET['filter']) ? $conn->real_escape_string($_GET['filter']) : '';
$whereClause = $filter ? "WHERE category = '$filter'" : '';

// Get all cars
$cars = $conn->query("SELECT * FROM cars $whereClause ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cars - CarsDekho Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex">
        <?php include 'includes/sidebar.php'; ?>
        
        <main class="flex-1 p-8">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Cars</h1>
                    <p class="text-gray-600">Manage car listings</p>
                </div>
                <button onclick="document.getElementById('addModal').classList.remove('hidden')" 
                    class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-2 px-6 rounded-lg transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Car
                </button>
            </div>
            
            <!-- Filter Tabs -->
            <div class="flex gap-2 mb-6">
                <a href="cars.php" 
                    class="px-4 py-2 rounded-lg transition <?= !$filter ? 'bg-orange-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' ?>">
                    All Cars
                </a>
                <a href="cars.php?filter=most_searched" 
                    class="px-4 py-2 rounded-lg transition <?= $filter == 'most_searched' ? 'bg-green-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' ?>">
                    Most Searched
                </a>
                <a href="cars.php?filter=latest" 
                    class="px-4 py-2 rounded-lg transition <?= $filter == 'latest' ? 'bg-purple-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' ?>">
                    Latest Cars
                </a>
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
            
            <!-- Cars Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php while ($car = $cars->fetch_assoc()): ?>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="relative">
                        <img src="../<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['name']) ?>" 
                            class="w-full h-40 object-cover">
                        <span class="absolute top-2 left-2 px-2 py-1 rounded text-xs font-bold <?= $car['category'] == 'most_searched' ? 'bg-green-500 text-white' : 'bg-purple-500 text-white' ?>">
                            <?= $car['category'] == 'most_searched' ? 'Most Searched' : 'Latest' ?>
                        </span>
                        <span class="absolute top-2 right-2 px-2 py-1 rounded text-xs font-bold <?= $car['is_active'] ? 'bg-blue-500 text-white' : 'bg-gray-500 text-white' ?>">
                            <?= $car['is_active'] ? 'Active' : 'Hidden' ?>
                        </span>
                    </div>
                    <div class="p-4">
                        <h3 class="font-bold text-lg text-gray-800"><?= htmlspecialchars($car['name']) ?></h3>
                        <p class="text-orange-500 font-semibold"><?= htmlspecialchars($car['price']) ?: 'Price TBD' ?></p>
                        
                        <div class="flex gap-2 mt-4">
                            <a href="?edit=<?= $car['id'] ?>" 
                                class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-center py-2 rounded-lg transition text-sm">
                                Edit
                            </a>
                            <a href="?toggle=<?= $car['id'] ?>&filter=<?= $filter ?>" 
                                class="flex-1 bg-gray-500 hover:bg-gray-600 text-white text-center py-2 rounded-lg transition text-sm">
                                Toggle
                            </a>
                            <a href="?delete=<?= $car['id'] ?>&filter=<?= $filter ?>" onclick="return confirm('Are you sure?')"
                                class="flex-1 bg-red-500 hover:bg-red-600 text-white text-center py-2 rounded-lg transition text-sm">
                                Delete
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            
            <?php if ($cars->num_rows == 0): ?>
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <p class="text-gray-500">No cars found. Click "Add Car" to create one.</p>
            </div>
            <?php endif; ?>
        </main>
    </div>
    
    <!-- Add/Edit Modal -->
    <div id="addModal" class="<?= ($editCar || isset($_GET['action'])) ? '' : 'hidden' ?> fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-lg">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-800"><?= $editCar ? 'Edit Car' : 'Add New Car' ?></h2>
                <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <?php if ($editCar): ?>
                <input type="hidden" name="id" value="<?= $editCar['id'] ?>">
                <?php endif; ?>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Car Image *</label>
                    <?php if ($editCar && $editCar['image']): ?>
                    <img src="../<?= htmlspecialchars($editCar['image']) ?>" alt="Current" class="h-24 object-cover rounded mb-2">
                    <?php endif; ?>
                    <input type="file" name="image" accept="image/*" <?= $editCar ? '' : 'required' ?>
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Car Name *</label>
                    <input type="text" name="name" required value="<?= $editCar ? htmlspecialchars($editCar['name']) : '' ?>" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition outline-none"
                        placeholder="e.g. Maruti Suzuki Swift">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Price Range</label>
                    <input type="text" name="price" value="<?= $editCar ? htmlspecialchars($editCar['price']) : '' ?>" 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition outline-none"
                        placeholder="e.g. ₹6.49 - 9.14 Lakh">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Category *</label>
                    <select name="category" required 
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition outline-none">
                        <option value="most_searched" <?= ($editCar && $editCar['category'] == 'most_searched') ? 'selected' : '' ?>>Most Searched</option>
                        <option value="latest" <?= ($editCar && $editCar['category'] == 'latest') ? 'selected' : '' ?>>Latest Cars</option>
                    </select>
                </div>
                
                <div class="flex gap-3 pt-4">
                    <button type="button" onclick="closeModal()" 
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 rounded-lg transition">
                        Cancel
                    </button>
                    <button type="submit" 
                        class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-lg transition">
                        <?= $editCar ? 'Update Car' : 'Add Car' ?>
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
