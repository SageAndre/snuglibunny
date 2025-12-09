<?php
// 1. --- INITIAL SETUP & DB CONNECTION ---
require_once __DIR__ . '/_includes/db.php';

// Form processing variables
$form_message = '';
$form_success = false;
$errors = [];

// 2. --- PROCESS FORM SUBMISSION ---
// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // --- Get & Sanitize Data ---
    $name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['customer_email'] ?? '');
    $item_type = trim($_POST['item_type'] ?? '');
    $preferences = trim($_POST['preferences'] ?? '');
    $delivery = trim($_POST['delivery'] ?? '');
    
    // --- Validation ---
    if (empty($name)) { $errors[] = 'Your name is required.'; }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email is required.';
    }
    if (empty($item_type)) { $errors[] = 'Please select an item type.'; }
    
    // --- File Upload Handling ---
    $image_path = null; // Default to no image
    if (isset($_FILES['reference_image']) && $_FILES['reference_image']['error'] === 0) {
        
        $upload_dir = __DIR__ . '/uploads/';
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        // Ensure it's a valid file type
        if (in_array($_FILES['reference_image']['type'], $allowed_types)) {
            
            // Create a unique filename to prevent overwrites
            $ext = pathinfo($_FILES['reference_image']['name'], PATHINFO_EXTENSION);
            $filename = 'upload_' . uniqid() . '_' . time() . '.' . $ext;
            $destination = $upload_dir . $filename;
            
            // Move the file from temp location to your 'uploads' folder
            if (move_uploaded_file($_FILES['reference_image']['tmp_name'], $destination)) {
                // Store the *web-accessible* path in the database
                $image_path = '/uploads/' . $filename;
            } else {
                $errors[] = 'Could not save the uploaded image. Please try again.';
            }
        } else {
            $errors[] = 'Invalid file type. Please upload a JPG, PNG, GIF, or WEBP.';
        }
    }
    
    // --- Insert into Database (if no errors) ---
    if (empty($errors)) {
        try {
            $sql = "INSERT INTO custom_orders 
                    (customer_name, customer_email, item_type, preferences, reference_image, delivery_preference, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name,
                $email,
                $item_type,
                $preferences,
                $image_path,
                $delivery,
                'Pending' // Default status
            ]);
            
            // Success!
            $form_success = true;
            $form_message = "Thank you, " . htmlspecialchars($name) . "! Your custom order request has been sent. We will email you with a quote soon.";
            
            // You could also send an email notification to yourself here
            // mail('your-email@snuglibunny.com', 'New Custom Order', ...);

        } catch (\PDOException $e) {
            error_log($e->getMessage()); // Log the real error
            $form_message = 'There was a database error. Please try again.';
        }
    } else {
        // If there were validation errors, build the error message
        $form_message = 'Please fix the following issues: <ul>';
        foreach ($errors as $error) {
            $form_message .= '<li>' . $error . '</li>';
        }
        $form_message .= '</ul>';
    }
} // --- END OF FORM PROCESSING ---


// 3. --- SET PAGE METADATA ---
$pageTitle = "Custom Orders - SnugliBunny";
$metaDescription = "Have a special idea? We can crochet it! Submit a custom order request for plushies, clothing, and more, made just for you.";

// 4. --- INCLUDE THE HEADER ---
require_once __DIR__ . '/_includes/header.php';
?>

<section class="custom-order-page">
    <div class="container">
        <div class="form-container">
            <h2>Create Your Custom Order</h2>
            <p>Fill out the form below to get a quote for your unique, handmade item. We'll get back to you as soon as possible!</p>
            <hr>

            <?php
            // --- Show the Success/Error Message ---
            if (!empty($form_message)):
            ?>
                <div class="form-message <?php echo $form_success ? 'success' : 'error'; ?>">
                    <?php echo $form_message; ?>
                </div>
            <?php endif; ?>


            <?php
            // --- Only show the form if submission was NOT successful ---
            if (!$form_success):
            ?>
                <form action="custom.php" method="POST" enctype="multipart/form-data" class="order-form">
                    
                    <div class="form-group">
                        <label for="customer_name">Your Name *</label>
                        <input type="text" id="customer_name" name="customer_name" required>
                    </div>

                    <div class="form-group">
                        <label for="customer_email">Your Email *</label>
                        <input type="email" id="customer_email" name="customer_email" required>
                    </div>

                    <div class="form-group">
                        <label for="item_type">Type of Item *</label>
                        <select id="item_type" name="item_type" required>
                            <option value="" disabled selected>-- Select an item type --</option>
                            <option value="Plushie">Plushie / Amigurumi</option>
                            <option value="Clothing">Clothing (e.g., sweater, beanie)</option>
                            <option value="Accessory">Accessory (e.g., scarf, bag)</option>
                            <option value="Blanket">Blanket</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="preferences">Preferences</label>
                        <textarea id="preferences" name="preferences" rows="6" placeholder="Describe your idea... What size, colors, or yarn type?"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="reference_image">Reference Image (Optional)</label>
                        <p class="form-hint">Upload a sketch, photo, or inspiration image (JPG, PNG, GIF, WEBP).</p>
                        <input type="file" id="reference_image" name="reference_image" accept="image/jpeg,image/png,image/gif,image/webp">
                    </div>

                    <div class="form-group">
                        <label>Delivery or Pickup?</label>
                        <div class="radio-group">
                            <label><input type="radio" name="delivery" value="Delivery" checked> Delivery</label>
                            <label><input type="radio" name="delivery" value="Pickup"> Pickup</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Request a Quote</button>
                    </div>

                </form>
            <?php endif; // End of "if(!$form_success)" ?>
        </div>
    </div>
</section>

<?php 
// 6. --- INCLUDE THE FOOTER ---
require_once __DIR__ . '/_includes/footer.php'; 
?>