<?php
$siteName = getSetting('site_name');
$phone = getSetting('phone');
$logo = getSetting('logo');

// Get header nav links from database
$headerLinks = $conn->query("SELECT * FROM nav_links WHERE location = 'header' AND is_active = 1 ORDER BY sort_order ASC");
?>
<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between py-3">
            <!-- Logo -->
            <a href="<?= BASE_URL ?>" class="flex items-center gap-2">
                <?php if ($logo): ?>
                <img src="<?= BASE_URL . htmlspecialchars($logo) ?>" alt="<?= htmlspecialchars($siteName) ?>" class="h-8 object-contain">
                <?php else: ?>
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-red-500">Cars</span><span class="text-2xl font-bold text-gray-800">Dekho</span>
                </div>
                <?php endif; ?>
            </a>
            
            <!-- Navigation - Desktop -->
            <nav class="hidden lg:flex items-center gap-6">
                <?php if ($headerLinks && $headerLinks->num_rows > 0): ?>
                    <?php while ($link = $headerLinks->fetch_assoc()): ?>
                    <a href="<?= htmlspecialchars($link['url']) ?>" class="text-gray-700 hover:text-red-500 transition font-medium text-sm">
                        <?= htmlspecialchars($link['title']) ?>
                    </a>
                    <?php endwhile; ?>
                <?php endif; ?>
            </nav>
            
            <!-- Right Side -->
            <div class="flex items-center gap-4">
                <!-- Phone -->
                <a href="tel:<?= htmlspecialchars($phone) ?>" class="hidden sm:flex items-center gap-2 bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-lg transition">
                    <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span class="font-medium text-sm text-gray-700"><?= htmlspecialchars($phone) ?></span>
                </a>
                
                <!-- Mobile menu button -->
                <button id="mobileMenuBtn" class="lg:hidden text-gray-700 p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Mobile Navigation -->
        <nav id="mobileMenu" class="hidden lg:hidden pb-4 border-t border-gray-100 pt-3">
            <div class="flex flex-col gap-1">
                <?php 
                // Reset pointer for mobile menu
                $headerLinks->data_seek(0);
                while ($link = $headerLinks->fetch_assoc()): 
                ?>
                <a href="<?= htmlspecialchars($link['url']) ?>" class="text-gray-700 hover:text-red-500 hover:bg-gray-50 transition font-medium py-2 px-3 rounded">
                    <?= htmlspecialchars($link['title']) ?>
                </a>
                <?php endwhile; ?>
                <a href="tel:<?= htmlspecialchars($phone) ?>" class="text-red-500 font-medium py-2 px-3 flex items-center gap-2">
                    📞 <?= htmlspecialchars($phone) ?>
                </a>
            </div>
        </nav>
    </div>
</header>

<script>
document.getElementById('mobileMenuBtn').addEventListener('click', function() {
    document.getElementById('mobileMenu').classList.toggle('hidden');
});
</script>
