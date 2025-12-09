<?php 
// 1. --- CONNECT TO DATABASE ---
// This file ($pdo) is now available for us to use.
require_once __DIR__ . '/_includes/db.php';


// 2. --- SET PAGE METADATA ---
$pageTitle = "Shop All Products - SnugliBunny";
$metaDescription = "Browse our full collection of handmade crochet plushies, clothing, accessories, and blankets. Find your next cozy, custom-made item.";


// 3. --- FETCH PRODUCTS FROM DATABASE ---
try {
    // Write your SQL query. 
    // **Change 'products'** to your table name.
    $sql = "SELECT * FROM products WHERE is_visible = 1 ORDER BY created_at DESC";
    
    // Prepare and execute the query
    $stmt = $pdo->query($sql);
    
    // Fetch all products into an array
    $products = $stmt->fetchAll();
    
} catch (\PDOException $e) {
    // If the query fails, $products will be empty
    $products = [];
    // You could also log this error
    // error_log($e->getMessage());
}


// 4. --- INCLUDE THE HEADER ---
require_once __DIR__ . '/_includes/header.php'; 
?>

<section class="shop-header">
    <div class="container">
        <h2>Our Collection</h2>
        <p>Browse all handmade items, or filter by category.</p>
    </div>
</section>

<section class="shop-categories">
    <div class="container">
        <h3>Categories</h3>
        <div class="category-list">
            <a href="shop.php" class="category-btn active">All</a>
            <a href="shop.php?category=plushies" class="category-btn">Plushies</a>
            <a href="shop.php?category=clothing" class="category-btn">Clothing</a>
            <a href="shop.php?category=accessories" class="category-btn">Accessories</a>
            <a href="shop.php?category=blankets" class="category-btn">Blankets</a>
        </div>
    </div>
</section>

<section class="product-grid">
    <div class="container">
        
        <div class="grid-container">
            <?php
            // Check if we have any products
            if (count($products) > 0):
                // Loop through each product and create a card
                foreach ($products as $product):
                    // **IMPORTANT:** Change 'product_name', 'image_path', and 'price'
                    // to match your actual column names in the database.
            ?>
                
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

            <?php
                endforeach;
            else:
                // If the $products array is empty, show a message
            ?>
                <p>No products found at this time. Please check back soon!</p>
            <?php
            endif;
            ?>
        </div>

    </div>
</section>

<?php 
// 5. --- INCLUDE THE FOOTER ---
require_once __DIR__ . '/_includes/footer.php'; 
?>