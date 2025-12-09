<?php 
// 1. --- SET PAGE METADATA ---
$pageTitle = "About SnugliBunny - Our Story";
$metaDescription = "Learn about the story behind SnugliBunny and the love that goes into every handmade, custom-crocheted item.";

// 2. --- INCLUDE THE HEADER ---
require_once __DIR__ . '/_includes/header.php'; 
?>

<section class="about-hero">
    <div class="container">
        <h1>Handmade with love in every stitch.</h1>
    </div>
</section>

<section class="about-content">
    <div class="container">
        <div class="about-layout">
            
            <div class="about-text">
                <h2>How SnugliBunny Began</h2>
                <p>
                    <strong>Welcome! I'm Michelle, the creator and crocheter behind SnugliBunny.</strong>
                </p>
                <p>
                    This all started from a simple hobby and a deep love for creating things by hand. 
                    I picked up my first crochet hook a few years ago, during a cold winter
                    and I was instantly hooked. There's something magical about turning a simple skein of yarn 
                    into a cozy blanket, a cuddly friend, or a stylish accessory.
                </p>
                <p>
                    What began as gifts for friends and family quickly grew into SnugliBunny. Every item 
                    you see in the shop is designed, crafted, and packaged by me, ensuring that 
                    quality and care are at the heart of everything I do.
                </p>
                <h3>Quality in Every Stitch</h3>
                <p>
                    I believe in quality, craftsmanship, and the personal touch. 
                    Unlike mass-produced items, each piece from SnugliBunny is unique and 
                    made-to-order, just for you. I carefully select soft, durable yarns 
                    to make sure your new item is as cozy as it is beautiful.
                </p>
            </div>
            
            <div class="about-images">
                <div class="image-card">
                    <img src="/images/me-crocheting.jpg" alt="[Your Name] crocheting">
                </div>
                <div class="image-card">
                    <img src="/images/yarn-collection.jpg" alt="A collection of colorful yarn">
                </div>
                <p class="image-caption">My happy place!</p>
            </div>
            
        </div>
    </div>
</section>


<?php 
// 4. --- INCLUDE THE FOOTER ---
require_once __DIR__ . '/_includes/footer.php'; 
?>