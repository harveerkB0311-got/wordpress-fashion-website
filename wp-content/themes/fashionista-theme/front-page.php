<?php get_header(); ?>

<section class="hero">
    <div class="hero-content">
        <h1>Style That Speaks Before You Do</h1>
        <p>Discover modern fashion collections designed for confidence, elegance, and everyday comfort.</p>
        <a class="btn" href="#collections">Explore Collection</a>
    </div>
</section>

<section id="collections" class="section">
    <div class="container">
        <div class="section-title">
            <h2>Featured Collections</h2>
            <p>Curated styles for every occasion.</p>
        </div>

        <div class="grid-3">
            <div class="card">
                <div class="card-content">
                    <h3>Women Collection</h3>
                    <p>Elegant outfits, seasonal trends, and everyday essentials.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-content">
                    <h3>Accessories</h3>
                    <p>Bags, jewelry, and details that complete the look.</p>
                </div>
            </div>
            <div class="card">
                <div class="card-content">
                    <h3>Street Style</h3>
                    <p>Bold fashion for modern lifestyle and personal expression.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section feature-band">
    <div class="container">
        <div class="section-title">
            <h2>Popular Picks</h2>
            <p>Best-selling fashion pieces customers love.</p>
        </div>

        <div class="grid-3">
            <div class="card"><div class="card-content"><h3>Classic Blazer</h3><p>Premium everyday blazer with modern fit.</p><p class="product-price">$89.99</p></div></div>
            <div class="card"><div class="card-content"><h3>Designer Handbag</h3><p>Stylish handbag for work, events, and daily wear.</p><p class="product-price">$129.99</p></div></div>
            <div class="card"><div class="card-content"><h3>Summer Dress</h3><p>Lightweight dress for effortless seasonal style.</p><p class="product-price">$69.99</p></div></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-box">
            <h2>Need Styling Help?</h2>
            <p>Connect with our fashion experts for personalized recommendations.</p>
            <a class="btn" href="<?php echo esc_url(home_url('/contact')); ?>">Contact Us</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
