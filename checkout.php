<?php
// 1. --- SETUP AND DB ---
// session_start() will be called by header.php
require_once __DIR__ . '/_includes/db.php';
require_once __DIR__ . '/_includes/header.php'; // We MUST include header first for session_start()

// 2. --- LOAD CART & CHECK IF EMPTY ---
if (empty($_SESSION['cart'])) {
    // If cart is empty, redirect them to the shop.
    header('Location: shop.php');
    exit;
}

// 3. --- FETCH CART ITEMS & CALCULATE TOTALS ---
// (This is the same logic from cart.php)
$cart_items = [];
$subtotal = 0;

$product_ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($product_ids), '?'));

try {
    $sql = "SELECT * FROM products WHERE id IN ($placeholders)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($product_ids);
    
    while ($product = $stmt->fetch()) {
        $id = $product['id'];
        $quantity = $_SESSION['cart'][$id];
        
        $cart_items[] = [
            'id'       => $id,
            'name'     => $product['product_name'],
            'price'    => $product['price'],
            'image'    => $product['image_path'],
            'quantity' => $quantity,
            'subtotal' => $product['price'] * $quantity
        ];
        $subtotal += $product['price'] * $quantity;
    }
} catch (\PDOException $e) {
    error_log($e->getMessage()); // Log error
    echo "There was an error fetching cart items. Please try again.";
    exit;
}

// Set shipping and total
$shipping_cost = 5.00; // Example shipping cost
$total = $subtotal + $shipping_cost;


// 4. --- PROCESS FORM SUBMISSION ---
$form_message = '';
$errors = [];
$form_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // --- Get & Sanitize Data ---
    $name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['customer_email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $zipcode = trim($_POST['zipcode'] ?? '');
    $country = trim($_POST['country'] ?? '');
    
    // --- Validation ---
    if (empty($name)) { $errors[] = 'Your name is required.'; }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'A valid email is required.'; }
    if (empty($address)) { $errors[] = 'Your address is required.'; }
    if (empty($city)) { $errors[] = 'Your city is required.'; }
    if (empty($zipcode)) { $errors[] = 'Your zip/postal code is required.'; }
    if (empty($country)) { $errors[] = 'Your country is required.'; }
    
    // --- PAYMENT SIMULATION ---
    // In a real app, this is where you'd call the Stripe or PayPal API.
    // For now, we'll just pretend the payment was successful.
    $payment_approved = true;
    $payment_id = 'simulated_payment_' . uniqid();
    
    // --- INSERT INTO DATABASE (if no errors) ---
    if (empty($errors) && $payment_approved) {
        
        // Use a transaction to ensure all queries succeed or fail together
        $pdo->beginTransaction();
        
        try {
            // 1. Insert into 'orders' table
            $sql = "INSERT INTO orders (customer_name, customer_email, customer_address, customer_city, customer_zipcode, customer_country, order_total, payment_id, order_status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name, $email, $address, $city, $zipcode, $country,
                $total, $payment_id, 'Processing'
            ]);
            
            // 2. Get the new Order ID
            $order_id = $pdo->lastInsertId();
            
            // 3. Insert each item into 'order_items' table
            $sql_items = "INSERT INTO order_items (order_id, product_id, product_name, quantity, price_each)
                          VALUES (?, ?, ?, ?, ?)";
            $stmt_items = $pdo->prepare($sql_items);
            
            foreach ($cart_items as $item) {
                $stmt_items->execute([
                    $order_id,
                    $item['id'],
                    $item['name'],
                    $item['quantity'],
                    $item['price']
                ]);
            }
            
            // 4. All good? Commit the transaction.
            $pdo->commit();
            
            // 5. Success! Clear cart and redirect to Thank You page
            $_SESSION['cart'] = [];
            $_SESSION['last_order_id'] = $order_id; // Store ID for thank-you page
            
            header('Location: thank-you.php');
            exit;
            
        } catch (\PDOException $e) {
            // Something went wrong. Roll back the transaction.
            $pdo->rollBack();
            error_log($e->getMessage());
            $form_message = 'A database error occurred. Your order was not placed. Please try again.';
        }
    } else {
        // Build the error message
        $form_message = 'Please fix the following issues: <ul>';
        foreach ($errors as $error) { $form_message .= '<li>' . $error . '</li>'; }
        $form_message .= '</ul>';
    }
}

// 5. --- SET PAGE METADATA ---
$pageTitle = "Checkout - SnugliBunny";
$metaDescription = "Enter your shipping and payment details to complete your order.";

// We've already included the header, so we just show the content.
?>

<section class="checkout-page">
    <div class="container">
        <h1>Checkout</h1>
        
        <?php
        // Show the Error Message (if any)
        if (!empty($form_message)):
        ?>
            <div class="form-message error">
                <?php echo $form_message; ?>
            </div>
        <?php endif; ?>

        <div class="checkout-layout">
            
            <div class="checkout-form-container">
                <form action="checkout.php" method="POST" class="order-form">
                    
                    <h3>Shipping Information</h3>
                    <div class="form-group">
                        <label for="customer_name">Full Name *</label>
                        <input type="text" id="customer_name" name="customer_name" required>
                    </div>
                    <div class="form-group">
                        <label for="customer_email">Email *</label>
                        <input type="email" id="customer_email" name="customer_email" required>
                    </div>
                    <div class="form-group">
                        <label for="address">Address *</label>
                        <input type="text" id="address" name="address" required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City *</label>
                            <input type="text" id="city" name="city" required>
                        </div>
                        <div class="form-group">
                            <label for="zipcode">Zip/Postal Code *</label>
                            <input type="text" id="zipcode" name="zipcode" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="country">Country *</label>
                        <input type="text" id="country" name="country" required>
                    </div>

                    <h3>Payment Information</h3>
                    <div class="payment-simulation">
                        <p>This is a simulated checkout. No real payment will be processed.</p>
                        <label><input type="radio" name="payment" checked> Simulate Successful Payment</label>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Place Order ($<?php echo number_format($total, 2); ?>)</button>
                    </div>
                </form>
            </div>
            
            <div class="checkout-summary-container">
                <h3>Your Order</h3>
                <div class="summary-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="summary-item">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <div class="summary-item-info">
                                <span><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['quantity']; ?>)</span>
                                <strong>$<?php echo number_format($item['subtotal'], 2); ?></strong>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <hr>
                <div class="summary-totals">
                    <div class="summary-line">
                        <span>Subtotal:</span>
                        <strong>$<?php echo number_format($subtotal, 2); ?></strong>
                    </div>
                    <div class="summary-line">
                        <span>Shipping:</span>
                        <strong>$<?php echo number_format($shipping_cost, 2); ?></strong>
                    </div>
                    <hr>
                    <div class="summary-line total">
                        <span>Total:</span>
                        <strong>$<?php echo number_format($total, 2); ?></strong>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<?php 
// 7. --- INCLUDE THE FOOTER ---
require_once __DIR__ . '/_includes/footer.php'; 
?>