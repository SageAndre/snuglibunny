<?php 
// 1. --- SET PAGE METADATA ---
$pageTitle = "Contact Us - SnugliBunny";
$metaDescription = "Get in touch with SnugliBunny for questions, collaborations, or help with an order. Contact us via email, social media, or our contact form.";

// 2. --- INCLUDE THE HEADER ---
require_once __DIR__ . '/_includes/header.php'; 
?>

<section class="contact-page">
    <div class="container">
        
        <div class="contact-header">
            <h2>Get In Touch</h2>
            <p>Have a question or a special request? We'd love to hear from you!</p>
        </div>

        <div class="contact-layout">

            <div class="contact-form-container">
                <h3>Send Us a Message</h3>
                <form action="mailto:your-email@snuglibunny.com" method="post" enctype="text/plain">
                    <div class="form-group">
                        <label for="contact_name">Your Name</label>
                        <input type="text" id="contact_name" name="Name">
                    </div>
                    <div class="form-group">
                        <label for="contact_email">Your Email</label>
                        <input type="email" id="contact_email" name="Email">
                    </div>
                    <div class="form-group">
                        <label for="contact_message">Message</label>
                        <textarea id="contact_message" name="Message" rows="6"></textarea>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">Send Email</button>
                    </div>
                </form>
            </div>

            <div class="contact-details">
                <h3>Other Ways to Reach Us</h3>
                
                <div class="contact-method">
                    <strong class.="contact-label">Quick Chat</strong>
                    <p>Click the floating green button on this page to chat with us directly on WhatsApp!</p>
                </div>

                <div class="contact-method">
                    <strong class="contact-label">Email</strong>
                    <p>For order questions or collaborations, you can email us at:</p>
                    <a href="mailto:your-email@snuglibunny.com">hello@snuglibunny.com</a>
                </div>

                <div class="contact-method">
                    <strong class.="contact-label">Social Media</strong>
                    <p>Follow us and send a DM on your favorite platform:</p>
                    <div class="social-links">
                        <a href="#" class="social-icon">Instagram</a>
                        <a href="#" class="social-icon">TikTok</a>
                        <a href="#" class="social-icon">Facebook</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<?php 
// 4. --- INCLUDE THE FOOTER ---
require_once __DIR__ . '/_includes/footer.php'; 
?>