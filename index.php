<?php
require_once 'config.php';

// Get active banner
$bannerResult = $conn->query("SELECT * FROM banners WHERE is_active = 1 ORDER BY created_at DESC LIMIT 1");
$banner = $bannerResult->fetch_assoc();

// Get most searched cars
$mostSearchedCars = $conn->query("SELECT * FROM cars WHERE category = 'most_searched' AND is_active = 1 ORDER BY created_at DESC LIMIT 8");

// Get latest cars
$latestCars = $conn->query("SELECT * FROM cars WHERE category = 'latest' AND is_active = 1 ORDER BY created_at DESC LIMIT 8");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(getSetting('site_name')) ?> - Find Your Perfect Car</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#e53935'
                    }
                }
            }
        }
    </script>
    <style>
        .car-card:hover { transform: translateY(-5px); }
        .gradient-overlay { background: linear-gradient(to right, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 50%, transparent 100%); }
        .placeholder-car { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <?php include 'includes/header.php'; ?>
    
    <!-- Hero Banner Section -->
    <section class="relative">
        <div class="relative h-[450px] md:h-[500px] overflow-hidden">
            <?php if ($banner && $banner['image']): ?>
            <img src="<?= htmlspecialchars($banner['image']) ?>" alt="<?= htmlspecialchars($banner['title']) ?>" class="w-full h-full object-cover">
            <?php else: ?>
            <!-- Default gradient banner -->
            <div class="w-full h-full bg-gradient-to-r from-gray-900 via-gray-800 to-gray-700"></div>
            <?php endif; ?>
            <div class="absolute inset-0 gradient-overlay"></div>
            
            <div class="absolute inset-0 flex items-center">
                <div class="container mx-auto px-4">
                    <div class="max-w-md">
                        <!-- Search Box -->
                        <div class="bg-white rounded-lg p-5 shadow-2xl">
                            <h2 class="text-xl font-bold text-gray-800 mb-4">Find your right car</h2>
                            
                            <div class="space-y-3">
                                <select class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary outline-none text-gray-600">
                                    <option>Select Brand</option>
                                    <option>Maruti Suzuki</option>
                                    <option>Hyundai</option>
                                    <option>Tata</option>
                                    <option>Mahindra</option>
                                    <option>Kia</option>
                                    <option>Toyota</option>
                                </select>
                                
                                <select class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary outline-none text-gray-600">
                                    <option>Select Model</option>
                                </select>
                                
                                <select class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-primary outline-none text-gray-600">
                                    <option>Select Budget</option>
                                    <option>Under ₹5 Lakh</option>
                                    <option>₹5-10 Lakh</option>
                                    <option>₹10-15 Lakh</option>
                                    <option>₹15-25 Lakh</option>
                                    <option>Above ₹25 Lakh</option>
                                </select>
                                
                                <button class="w-full bg-primary hover:bg-red-700 text-white font-bold py-3 px-6 rounded-lg transition">
                                    Search Car
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right side promo -->
            <div class="hidden lg:block absolute right-12 top-1/2 transform -translate-y-1/2 text-white text-right">
                <p class="text-lg opacity-80">NEW LAUNCH</p>
                <h3 class="text-4xl font-bold mb-2"><?= $banner ? htmlspecialchars($banner['title']) : 'Mahindra Thar' ?></h3>
                <p class="text-xl opacity-90"><?= $banner ? htmlspecialchars($banner['subtitle']) : 'Roxx Edition' ?></p>
            </div>
        </div>
    </section>
    
    <!-- Most Searched Cars Section -->
    <section class="py-10 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl md:text-2xl font-bold text-gray-800">Most Searched Cars</h2>
                <a href="#" class="text-primary hover:underline font-medium text-sm">View All →</a>
            </div>
            
            <?php if ($mostSearchedCars->num_rows > 0): ?>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <?php while ($car = $mostSearchedCars->fetch_assoc()): ?>
                <div class="car-card bg-white rounded-lg border border-gray-100 overflow-hidden transition duration-300 hover:shadow-lg group">
                    <div class="relative overflow-hidden">
                        <?php if ($car['image']): ?>
                        <img src="<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['name']) ?>" class="w-full h-32 md:h-40 object-cover group-hover:scale-105 transition duration-300">
                        <?php else: ?>
                        <div class="w-full h-32 md:h-40 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                            <span class="text-white text-4xl">🚗</span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="p-3">
                        <h3 class="font-semibold text-gray-800 text-sm md:text-base truncate"><?= htmlspecialchars($car['name']) ?></h3>
                        <p class="text-primary font-bold text-sm mt-1"><?= htmlspecialchars($car['price']) ?: 'Price on Request' ?></p>
                        <div class="flex items-center gap-1 mt-2 text-xs text-gray-500">
                            <span class="bg-gray-100 px-2 py-1 rounded">Petrol</span>
                            <span class="bg-gray-100 px-2 py-1 rounded">Manual</span>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="bg-gray-100 rounded-lg p-8 text-center">
                <p class="text-gray-500">No cars added yet. <a href="admin/" class="text-primary underline">Add from admin panel</a></p>
            </div>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- Latest Cars Section -->
    <section class="py-10 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl md:text-2xl font-bold text-gray-800">Latest Cars</h2>
                <a href="#" class="text-primary hover:underline font-medium text-sm">View All →</a>
            </div>
            
            <?php if ($latestCars->num_rows > 0): ?>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <?php while ($car = $latestCars->fetch_assoc()): ?>
                <div class="car-card bg-white rounded-lg border border-gray-100 overflow-hidden transition duration-300 hover:shadow-lg group">
                    <div class="relative overflow-hidden">
                        <?php if ($car['image']): ?>
                        <img src="<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['name']) ?>" class="w-full h-32 md:h-40 object-cover group-hover:scale-105 transition duration-300">
                        <?php else: ?>
                        <div class="w-full h-32 md:h-40 bg-gradient-to-br from-green-400 to-teal-500 flex items-center justify-center">
                            <span class="text-white text-4xl">🚙</span>
                        </div>
                        <?php endif; ?>
                        <span class="absolute top-2 left-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded">NEW</span>
                    </div>
                    <div class="p-3">
                        <h3 class="font-semibold text-gray-800 text-sm md:text-base truncate"><?= htmlspecialchars($car['name']) ?></h3>
                        <p class="text-primary font-bold text-sm mt-1"><?= htmlspecialchars($car['price']) ?: 'Price on Request' ?></p>
                        <div class="flex items-center gap-1 mt-2 text-xs text-gray-500">
                            <span class="bg-gray-100 px-2 py-1 rounded">Petrol</span>
                            <span class="bg-gray-100 px-2 py-1 rounded">Automatic</span>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="bg-gray-100 rounded-lg p-8 text-center">
                <p class="text-gray-500">No cars added yet. <a href="admin/" class="text-primary underline">Add from admin panel</a></p>
            </div>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- Popular Brands Section -->
    <section class="py-10 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-6">Popular Brands</h2>
            
            <?php 
            $brands = $conn->query("SELECT * FROM brands WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 6");
            $brandColors = ['from-blue-500 to-blue-600', 'from-blue-600 to-blue-700', 'from-indigo-500 to-indigo-600', 'from-red-500 to-red-600', 'from-red-600 to-red-700', 'from-gray-600 to-gray-700'];
            $colorIndex = 0;
            ?>
            <div class="grid grid-cols-3 md:grid-cols-6 gap-4">
                <?php if ($brands && $brands->num_rows > 0): ?>
                    <?php while ($brand = $brands->fetch_assoc()): ?>
                    <a href="<?= htmlspecialchars($brand['link']) ?>" class="bg-gray-50 hover:bg-gray-100 rounded-lg p-4 text-center transition group">
                        <?php if ($brand['logo']): ?>
                        <div class="w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-2 overflow-hidden bg-white shadow">
                            <img src="<?= htmlspecialchars($brand['logo']) ?>" alt="<?= htmlspecialchars($brand['name']) ?>" class="w-10 h-10 object-contain">
                        </div>
                        <?php else: ?>
                        <div class="w-12 h-12 bg-gradient-to-br <?= $brandColors[$colorIndex % count($brandColors)] ?> rounded-full flex items-center justify-center mx-auto mb-2 shadow group-hover:shadow-md transition">
                            <span class="text-xl font-bold text-white"><?= strtoupper(substr($brand['name'], 0, 1)) ?></span>
                        </div>
                        <?php endif; ?>
                        <span class="text-sm text-gray-700"><?= htmlspecialchars($brand['name']) ?></span>
                    </a>
                    <?php $colorIndex++; endwhile; ?>
                <?php else: ?>
                    <p class="col-span-6 text-center text-gray-500">No brands added yet</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <!-- Why Choose Us Section -->
    <section class="py-10 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-xl md:text-2xl font-bold text-gray-800 text-center mb-8">Why Choose Us</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="bg-red-100 w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 text-sm">Trusted Dealers</h3>
                    <p class="text-gray-500 text-xs mt-1">100% verified dealers</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-blue-100 w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 text-sm">Best Prices</h3>
                    <p class="text-gray-500 text-xs mt-1">Guaranteed best price</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-green-100 w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-7 h-7 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 text-sm">Quick Process</h3>
                    <p class="text-gray-500 text-xs mt-1">Hassle-free buying</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-purple-100 w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-7 h-7 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-bold text-gray-800 text-sm">24/7 Support</h3>
                    <p class="text-gray-500 text-xs mt-1">Always here to help</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>
</body>
</html>
