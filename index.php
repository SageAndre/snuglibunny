<?php 
// === PAGE-SPECIFIC METADATA ===
$pageTitle = "SnugliBunny - Custom Handmade Crochet Plushies & Gifts";

// === 1. CONNECT TO DATABASE & GET CONTENT ===
require_once __DIR__ . '/_includes/db.php';

$featured_products = [];
$categories = [];
$testimonials = [];

try {
    // Get 3 random featured products
    $sql_featured = "SELECT * FROM products 
                     WHERE is_featured = 1 AND is_visible = 1 
                     ORDER BY RAND() 
                     LIMIT 3";
    $stmt_featured = $pdo->query($sql_featured);
    $featured_products = $stmt_featured->fetchAll();
    
    // Get 4 categories for the new grid
    $sql_cats = "SELECT * FROM categories LIMIT 4";
    $stmt_cats = $pdo->query($sql_cats);
    $categories = $stmt_cats->fetchAll();
    
    // Get 2 random approved testimonials
    $sql_testimonials = "SELECT * FROM testimonials 
                         WHERE is_approved = 1 
                         ORDER BY RAND() 
                         LIMIT 2";
    $stmt_testimonials = $pdo->query($sql_testimonials);
    $testimonials = $stmt_testimonials->fetchAll();
    
} catch (\PDOException $e) {
    error_log($e->getMessage()); // Log any errors
}

// Hard-code category images (since our DB table doesn't have them)
// **IMPORTANT:** You must upload images with these names!
$category_images = [
    'plushies' => '/images/category-plushies.jpg',
    'clothing' => '/images/category-clothing.jpg',
    'accessories' => '/images/category-accessories.jpg',
    'blankets' => '/images/category-blankets.jpg'
];


// === 2. INCLUDE THE HEADER ===
require_once __DIR__ . '/_includes/header.php'; 
?>

<section class="hero">
    <div class="container">
        <h2>Hand-crocheted with love in every stitch.</h2>
        <p>Welcome to SnugliBunny! We create unique, handmade crochet items just for you.</p>
        <a href="shop.php" class="btn btn-primary">Shop All Products</a>
    </div>
</section>

<section class="category-grid-section">
    <div class="container">
        <h3 class="section-subheading">Start Your Journey</h3>
        <h2 class="section-heading">Shop by Category</h2>
        
        <div class="category-grid">
            <?php foreach ($categories as $category): ?>
                <?php $img_path = $category_images[$category['slug']] ?? '/images/placeholder.jpg'; ?>
                <a href="shop.php?category=<?php echo $category['slug']; ?>" class="category-card">
                    <div class="category-card-image" style="background-image: url('<?php echo htmlspecialchars($img_path); ?>');"></div>
                    <div class="category-card-title">
                        <?php echo htmlspecialchars($category['name']); ?>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="featured-products">
    <div class="container">
        <h3 class="section-subheading">Our Favorites</h3>
        <h2 class="section-heading">Featured Products</h2>

        <div class="grid-container">
            <?php if (!empty($featured_products)): ?>
                <?php foreach ($featured_products as $product): ?>
                    <div class="product-item-card">
                        <div class="product-image-placeholder" 
                             style="background-image: url('<?php echo htmlspecialchars($product['image_path']); ?>');">
                        </div>
                        <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                        <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                        <a href="product-detail.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary">
                            View Details
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No featured products available right now. Check back soon!</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="custom-order-cta">
    <div class="container">
        <h3>Have a special idea?</h3>
        <p>We love bringing your vision to life. Order a fully custom piece today.</p>
        <a href="custom.php" class="btn btn-secondary">Order Something Custom</a>
    </div>
</section>

<section class="testimonials">
    <div class="container">
        <h3 class="section-subheading">Don't take our word for it</h3>
        <h2 class="section-heading">What Our Customers Say</h2>
        
        <div class="testimonial-grid">
            <?php if (!empty($testimonials)): ?>
                <?php foreach ($testimonials as $testimonial): ?>
                    <div class="testimonial-card">
                        <p class="testimonial-quote">
                            "<?php echo htmlspecialchars($testimonial['quote']); ?>"
                        </p>
                        <span class="testimonial-author">
                            - <?php echo htmlspecialchars($testimonial['customer_name']); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="testimonial-card">
                    <p class="testimonial-quote">"The quality and care are just amazing!"</p>
                    <span class="testimonial-author">- A Happy Customer</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php 
// Include the footer
require_once __DIR__ . '/_includes/footer.php'; 
?>