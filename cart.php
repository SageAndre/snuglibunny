<?php
// 1. --- START SESSION & DB CONNECTION ---
// (We don't need session_start() here because the header will do it)
require_once __DIR__ . '/_includes/db.php';

// 2. --- INITIALIZE THE CART ---
// If the cart doesn't exist in the session, create it as an empty array.
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// 3. --- CART ACTION HANDLER ---
// This block checks if the URL has an 'action' (e.g., cart.php?action=add)
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = (int)($_GET['id'] ?? 0); // Get the product ID
    
    // --- ACTION: ADD TO CART ---
    if ($action === 'add' && $id > 0) {
        // Get quantity (default to 1)
        $quantity = (int)($_POST['quantity'] ?? 1); 
        
        // If product is already in cart, increase quantity
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] += $quantity;
        } else {
            // Otherwise, add it to the cart
            $_SESSION['cart'][$id] = $quantity;
        }
        
        // Redirect back to the cart to show the updated list
        header('Location: cart.php');
        exit;
    }
    
    // --- ACTION: UPDATE QUANTITY ---
    if ($action === 'update' && $id > 0) {
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        if ($quantity > 0) {
            $_SESSION['cart'][$id] = $quantity;
        } else {
            // If quantity is 0 or less, remove it
            unset($_SESSION['cart'][$id]);
        }
        
        header('Location: cart.php');
        exit;
    }

    // --- ACTION: REMOVE FROM CART ---
    if ($action === 'remove' && $id > 0) {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: cart.php');
        exit;
    }
    
    // --- ACTION: EMPTY CART ---
    if ($action === 'empty') {
        $_SESSION['cart'] = [];
        header('Location: cart.php');
        exit;
    }
} // --- END OF ACTION HANDLER ---


// 4. --- FETCH CART PRODUCTS FROM DB ---
$cart_items = [];
$cart_total = 0;

if (!empty($_SESSION['cart'])) {
    // Get all product IDs from the cart
    $product_ids = array_keys($_SESSION['cart']);
    
    // Create placeholders for the SQL query (?, ?, ?)
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    
    try {
        // Fetch all products in the cart in one go
        $sql = "SELECT * FROM products WHERE id IN ($placeholders)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($product_ids);
        
        while ($product = $stmt->fetch()) {
            $id = $product['id'];
            $quantity = $_SESSION['cart'][$id];
            $subtotal = $product['price'] * $quantity;
            
            $cart_items[] = [
                'id' => $id,
                'name' => $product['product_name'],
                'price' => $product['price'],
                'image' => $product['image_path'],
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
            
            $cart_total += $subtotal;
        }
    } catch (\PDOException $e) {
        error_log($e->getMessage());
        // Handle error (e.g., clear cart if products are missing)
    }
}

// 5. --- SET PAGE METADATA ---
$pageTitle = "Your Shopping Cart - SnugliBunny";
$metaDescription = "Review the items in your shopping cart and proceed to checkout.";

// 6. --- INCLUDE THE HEADER ---
require_once __DIR__ . '/_includes/header.php';
?>

<section class="cart-page">
    <div class="container">
        <h1>Your Shopping Cart</h1>
        
        <?php if (empty($cart_items)): ?>
            <div class="cart-empty">
                <p>Your cart is currently empty.</p>
                <a href="shop.php" class="btn btn-primary">Start Shopping</a>
            </div>
            
        <?php else: ?>
            <form action="cart.php?action=update" method="POST"> <table class="cart-table">
                    <thead>
                        <tr>
                            <th class="col-product">Product</th>
                            <th class="col-price">Price</th>
                            <th class="col-quantity">Quantity</th>
                            <th class="col-subtotal">Subtotal</th>
                            <th class="col-remove"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td class="col-product">
                                <div class="product-info">
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                    <a href="product-detail.php?id=<?php echo $item['id']; ?>">
                                        <?php echo htmlspecialchars($item['name']); ?>
                                    </a>
                                </div>
                            </td>
                            <td class="col-price">$<?php echo number_format($item['price'], 2); ?></td>
                            <td class="col-quantity">
                                <form action="cart.php?action=update&id=<?php echo $item['id']; ?>" method="POST">
                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="0" class="quantity-input">
                                    <button type="submit" class="btn-update">Update</button>
                                </form>
                            </td>
                            <td class="col-subtotal">$<?php echo number_format($item['subtotal'], 2); ?></td>
                            <td class="col-remove">
                                <a href="cart.php?action=remove&id=<?php echo $item['id']; ?>" class="btn-remove">&times;</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div class="cart-summary">
                    <div class="cart-actions">
                        <a href="shop.php" class="btn btn-secondary">Continue Shopping</a>
                        <a href="cart.php?action=empty" class="btn-remove-all">Empty Cart</a>
                    </div>
                    <div class="cart-total">
                        <strong>Total: $<?php echo number_format($cart_total, 2); ?></strong>
                        <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
                    </div>
                </div>
                
            </form>
        <?php endif; ?>
        
    </div>
</section>

<?php 
// 8. --- INCLUDE THE FOOTER ---
require_once __DIR__ . '/_includes/footer.php'; 
?>