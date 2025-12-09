<?php session_start();
    // === DEFAULT METADATA ===
    // We use the 'isset' logic from your sageandre.com file
    $siteName = "SnugliBunny";
    $pageTitle = isset($pageTitle) ? $pageTitle : "SnugliBunny - Hand-crocheted with love";
    $metaDescription = isset($metaDescription) ? $metaDescription : "Shop for unique, handmade crocheted items. We sell plushies, clothing, blankets, and take custom orders. Hand-crocheted with love in every stitch.";
    $metaKeywords = isset($metaKeywords) ? $metaKeywords : "crochet, handmade, snuglibunny, plushies, custom crochet, handmade gifts";

    // --- Dynamic URL & Image Paths (from sageandre.com logic) ---
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];
    $canonicalUrl = $protocol . $host . $_SERVER['REQUEST_URI'];
    // You should create this image
    $ogImageUrl = $protocol . $host . "/images/snuglibunny-social-card.jpg"; 

    // Get the current page for active nav highlighting
    $currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($metaDescription); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($metaKeywords); ?>">
    
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl); ?>" />
    
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($metaDescription); ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl); ?>" />
    <meta property="og:image" content="<?php echo htmlspecialchars($ogImageUrl); ?>" />
    <meta property="og:site_name" content="<?php echo $siteName; ?>" />
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($metaDescription); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($ogImageUrl); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Raleway:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
    
    </head>
<body>

    <header class="site-header">
        <div class="container">
      <a href="/index.php" class="logo-link">
    <img src="/images/snuglibunny_logo.png" alt="SnugliBunny Logo" class="logo-img">
    <span class="logo-text">SnugliBunny</span>
</a>
            <button class="nav-toggle" aria-label="toggle navigation">
                <span class="hamburger"></span>
            </button>
            <nav class="nav">
                <ul>
                    <li><a href="/index.php" class="<?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">Home</a></li>
                    <li><a href="/shop.php" class="<?php echo ($currentPage == 'shop.php') ? 'active' : ''; ?>">Shop</a></li>
                    <li><a href="/custom.php" class="<?php echo ($currentPage == 'custom.php') ? 'active' : ''; ?>">Custom Orders</a></li>
                    <li><a href="/about.php" class="<?php echo ($currentPage == 'about.php') ? 'active' : ''; ?>">About</a></li>
                    <li><a href="/contact.php" class="<?php echo ($currentPage == 'contact.php') ? 'active' : ''; ?>">Contact</a></li>
                    <li><a href="/cart.php" class="<?php echo ($currentPage == 'cart.php') ? 'active' : ''; ?>">Cart (0)</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>