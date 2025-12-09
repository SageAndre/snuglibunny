<?php
// 1. --- INITIAL SETUP & DB CONNECTION ---
require_once __DIR__ . '/_includes/db.php';

$product = null;
$productId = null;

// 2. --- VALIDATE & GET PRODUCT ID ---
// We must check if 'id' exists and is a number
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    
    $productId = (int)$_GET['id'];
    
    // 3. --- FETCH PRODUCT FROM DATABASE ---
    try {
        // Use a PREPARED STATEMENT to prevent SQL injection
        // **Change 'products'** to your table name if different
        $sql = "SELECT * FROM products WHERE id = ? AND is_visible = 1";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$productId]);
        
        // Fetch the product
        $product = $stmt->fetch();
        
    } catch (\PDOException $e) {
        // Handle database error
        error_log($e->getMessage());
        $product = null;
    }
}

// 4. --- HANDLE "NOT FOUND" ---
// If $product is still null (no ID, bad ID, or product not found),
// we set a 404 header and show a "Not Found" message.
if ($product === null) {
    http_response_code(404);
    $pageTitle = "Product Not Found - SnugliBunny";
    require_once __DIR__ . '/_includes/header.php';
    ?>
    <section class="container" style="text-align: center; padding: 60px 0;">
        <h2>404 - Product Not Found</h2>
        <p>Sorry, we couldn't find the product you're looking for.</p>
        <a href="shop.php" class="btn btn-primary">Back to Shop</a>
    </section>
    <?php
    require_once __DIR__ . '/_includes/footer.php';
    exit; // Stop the script from running further
}


// 5. --- SET PAGE METADATA (for a valid product) ---
// **Change column names** as needed (product_name, description)
$pageTitle = htmlspecialchars($product['product_name']) . " - SnugliBunny";
$metaDescription = htmlspecialchars(strip_tags($product['description'])); // A simple description
// You could also set the $metaOgImage to $product['image_path']


// 6. --- INCLUDE THE HEADER ---
require_once __DIR__ . '/_includes/header.php'; 
?>

<section class="product-detail-page">
    <div class="container">
        <div class="product-detail-layout">
            
            <div class="product-detail-image">
                <img src="<?php echo htmlspecialchars($product['image_path']); ?>" 
                     alt="<?php echo htmlspecialchars($product['product_name']); ?>">
            </div>
            
            <div class="product-detail-info">
                <h1><?php echo htmlspecialchars($product['product_name']); ?></h1>
                
                <span class="product-detail-price">
                    $<?php echo number_format($product['price'], 2); ?>
                </span>
                
                <div class="product-description">
                    <?php echo nl2br(htmlspecialchars($product['description'])); // nl2br turns line breaks into <br> tags ?>
                </div>
                
              <div class="product-actions">
                    <form action="cart.php?action=add&id=<?php echo $product['id']; ?>" method="POST" class="add-to-cart-form">
                        <label for="quantity">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" value="1" min="1" class="quantity-input-small">
                        <button type="submit" class="btn btn-primary">Add to Cart</button>
                    </form>
                    
                    <a href="custom.php?source_product=<?php echo $product['id']; ?>" class="btn btn-secondary">
                        Order Custom Version
                    </a>
                </div>
            </div>
            
        </div>
    </div>
</section>


<?php 
// 8. --- INCLUDE THE FOOTER ---
require_once __DIR__ . '/_includes/footer.php'; 
?>