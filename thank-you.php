<?php
// 1. --- SETUP AND DB ---
require_once __DIR__ . '/_includes/db.php';
require_once __DIR__ . '/_includes/header.php'; // For session_start()

// 2. --- GET ORDER ID ---
$order_id = $_SESSION['last_order_id'] ?? null;

if ($order_id === null) {
    // No order ID found, redirect to home
    header('Location: index.php');
    exit;
}

// 3. --- FETCH ORDER DETAILS ---
try {
    $sql = "SELECT * FROM orders WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();
} catch (\PDOException $e) {
    error_log($e->getMessage());
    $order = null;
}

// 4. --- CLEAR THE SESSION ID ---
// (So they can't refresh and see this page again for an old order)
unset($_SESSION['last_order_id']);


// 5. --- SET PAGE METADATA ---
$pageTitle = "Thank You For Your Order! - SnugliBunny";
$metaDescription = "Your order has been confirmed.";
?>

<section class="thank-you-page">
    <div class="container">
        <?php if ($order): ?>
            <h2>Thank You, <?php echo htmlspecialchars($order['customer_name']); ?>!</h2>
            <p>Your order has been confirmed. A confirmation email has been sent to <?php echo htmlspecialchars($order['customer_email']); ?>.</p>
            <div class="order-receipt">
                <strong>Order Number:</strong> <?php echo $order['id']; ?><br>
                <strong>Order Total:</strong> $<?php echo number_format($order['order_total'], 2); ?><br>
                <strong>Shipping To:</strong> <?php echo htmlspecialchars($order['customer_address']); ?>
            </div>
            <a href="shop.php" class="btn btn-primary">Continue Shopping</a>
        <?php else: ?>
            <h2>Thank You!</h2>
            <p>Your order has been placed.</p>
            <a href="shop.php" class="btn btn-primary">Continue Shopping</a>
        <?php endif; ?>
    </div>
</section>

<?php 
// 7. --- INCLUDE THE FOOTER ---
require_once __DIR__ . '/_includes/footer.php'; 
?>