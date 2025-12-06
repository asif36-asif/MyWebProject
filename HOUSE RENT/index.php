<?php
$pageTitle = 'Home';
require_once 'config/config.php';
require_once 'includes/header.php';

// Get featured properties
$featuredProperties = [];
try {
    // Check if is_featured column exists
    $columnCheck = $pdo->query("SHOW COLUMNS FROM properties LIKE 'is_featured'");
    $hasFeaturedColumn = $columnCheck->rowCount() > 0;
    
    $query = "SELECT p.*, 
             (SELECT image_url FROM property_images WHERE property_id = p.id LIMIT 1) as image_url
             FROM properties p ";
    $query .= $hasFeaturedColumn ? "WHERE p.is_featured = 1 " : "WHERE p.status = 'available' ";
    $query .= "ORDER BY p.created_at DESC LIMIT 6";
    
    $stmt = $pdo->query($query);
    $featuredProperties = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Error fetching featured properties: " . $e->getMessage());
}
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <div class="container">
            <div class="hero-text">
                <h1>Find Your Dream <span>Home</span> Today</h1>
                <p>Discover the perfect property that matches your lifestyle and budget</p>
                <a href="#featured" class="btn btn-primary">Explore Properties</a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Properties -->
<section id="featured" class="featured-properties">
    <div class="container">
        <div class="section-header">
            <h2>Featured Properties</h2>
            <a href="properties.php" class="btn btn-outline">View All</a>
        </div>
        
        <?php if (!empty($featuredProperties)): ?>
            <div class="property-grid">
                <?php foreach ($featuredProperties as $property): ?>
                    <div class="property-card">
                        <div class="property-image">
                            <?php if (!empty($property['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($property['image_url']); ?>" alt="<?php echo htmlspecialchars($property['title']); ?>">
                            <?php else: ?>
                                <div class="no-image">No Image Available</div>
                            <?php endif; ?>
                            <div class="property-status"><?php echo ucfirst($property['status']); ?></div>
                            <div class="property-price">$<?php echo number_format($property['price']); ?></div>
                        </div>
                        <div class="property-details">
                            <h3><a href="property-details.php?id=<?php echo $property['id']; ?>"><?php echo htmlspecialchars($property['title']); ?></a></h3>
                            <p class="property-address">
                                <i class="fas fa-map-marker-alt"></i> 
                                <?php echo htmlspecialchars($property['address']); ?>
                            </p>
                            <div class="property-features">
                                <span><i class="fas fa-bed"></i> <?php echo $property['bedrooms']; ?> Beds</span>
                                <span><i class="fas fa-bath"></i> <?php echo $property['bathrooms']; ?> Baths</span>
                                <span><i class="fas fa-vector-square"></i> <?php echo $property['area']; ?> sqft</span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-properties">
                <p>No featured properties available at the moment. Please check back later.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Why Choose Us -->
<section class="why-choose-us">
    <div class="container">
        <div class="section-header">
            <h2>Why Choose Us</h2>
            <p>We provide the best service for our customers</p>
        </div>
        <div class="features-grid">
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-home"></i>
                </div>
                <h3>Wide Range of Properties</h3>
                <p>Browse through thousands of properties to find your perfect match.</p>
            </div>
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <h3>Best Prices</h3>
                <p>Get the best deals and prices on properties across the country.</p>
            </div>
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>Our support team is always available to assist you with any queries.</p>
            </div>
        </div>
    </div>
</section>

<style>
/* Hero Section */
.hero {
    position: relative;
    height: 100vh;
    min-height: 100vh;
    background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                url('assets/homeImage.png') no-repeat center center/cover;
    display: flex;
    align-items: center;
    color: #fff;
    text-align: left;
    overflow: hidden;
    margin-top: 0;
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
}

.hero-content {
    width: 100%;
    padding: 0 5%;
    max-width: 1200px;
    margin: 0 auto;
}

.hero-text {
    max-width: 600px;
    animation: fadeInUp 1s ease-out;
}

.hero h1 {
    font-size: 3.5rem;
    margin-bottom: 20px;
    font-weight: 800;
    line-height: 1.2;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.hero h1 span {
    color: #4A6BFF;
}

.hero p {
    font-size: 1.3rem;
    margin-bottom: 30px;
    opacity: 0.9;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
}

.btn {
    display: inline-block;
    padding: 12px 30px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    cursor: pointer;
    border: none;
    font-size: 1rem;
}

.btn-primary {
    background-color: #4A6BFF;
    color: white;
    box-shadow: 0 4px 15px rgba(74, 107, 255, 0.3);
}

.btn-primary:hover {
    background-color: #3a5bef;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(74, 107, 255, 0.4);
}

/* Featured Properties */
.featured-properties {
    padding: 80px 0;
    background-color: #f9f9f9;
    background: #f8f9fa;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
}

.section-header h2 {
    font-size: 2rem;
    color: #333;
    margin: 0;
}

.section-header.text-center {
    text-align: center;
    flex-direction: column;
    gap: 10px;
}

.section-header.text-center p {
    color: #666;
    max-width: 600px;
    margin: 0 auto;
}

/* Property Card */
.property-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.property-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

.property-image {
    position: relative;
    height: 220px;
    overflow: hidden;
}

.property-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.property-card:hover .property-image img {
    transform: scale(1.05);
}

.no-image {
    width: 100%;
    height: 100%;
    background: #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #888;
    font-size: 0.9rem;
}

.property-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: #4A6BFF;
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.property-actions {
    position: absolute;
    top: 15px;
    right: 15px;
}

.favorite-btn {
    background: white;
    border: none;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: #666;
    transition: all 0.3s ease;
}

.favorite-btn:hover,
.favorite-btn.active {
    color: #ff4d4d;
}

.property-details {
    padding: 20px;
}

.property-details h3 {
    margin: 0 0 10px;
    font-size: 1.2rem;
}

.property-details h3 a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s ease;
}

.property-details h3 a:hover {
    color: #4A6BFF;
}

.property-location {
    color: #666;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.95rem;
}

.property-features {
    display: flex;
    gap: 15px;
    margin: 15px 0;
    padding: 15px 0;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
}

.property-features span {
    display: flex;
    align-items: center;
    gap: 5px;
    color: #666;
    font-size: 0.9rem;
}

.property-price {
    font-size: 1.3rem;
    font-weight: 700;
    color: #4A6BFF;
}

.property-price span {
    font-size: 0.9rem;
    color: #888;
    font-weight: normal;
}

/* Why Choose Us */
.why-choose-us {
    padding: 80px 0;
    background: white;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 40px;
}

.feature-card {
    text-align: center;
    padding: 40px 25px;
    border-radius: 10px;
    background: #f8f9fa;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
}

.feature-icon {
    width: 70px;
    height: 70px;
    background: #4A6BFF;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: white;
    font-size: 1.8rem;
}

.feature-card h3 {
    margin: 0 0 15px;
    font-size: 1.3rem;
    color: #333;
}

.feature-card p {
    color: #666;
    line-height: 1.6;
    margin: 0;
}

/* Testimonials */
.testimonials {
    padding: 80px 0;
    background: #f8f9fa;
}

.testimonials-slider {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 40px;
}

.testimonial-card {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

.testimonial-content {
    font-style: italic;
    color: #555;
    line-height: 1.7;
    margin-bottom: 20px;
    position: relative;
}

.testimonial-content:before {
    content: '"';
    font-size: 4rem;
    color: #4A6BFF;
    opacity: 0.2;
    position: absolute;
    top: -20px;
    left: -10px;
    font-family: serif;
    line-height: 1;
}

.testimonial-author {
    display: flex;
    align-items: center;
    gap: 15px;
}

.testimonial-author img {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}

.author-info h4 {
    margin: 0 0 5px;
    font-size: 1.1rem;
    color: #333;
}

.author-info span {
    color: #666;
    font-size: 0.9rem;
}

/* Call to Action */
.cta-section {
    background: linear-gradient(135deg, #4A6BFF 0%, #3a5bef 100%);
    color: white;
    padding: 80px 0;
    text-align: center;
}

.cta-content {
    max-width: 700px;
    margin: 0 auto;
}

.cta-content h2 {
    font-size: 2.2rem;
    margin-bottom: 15px;
}

.cta-content p {
    font-size: 1.1rem;
    margin-bottom: 30px;
    opacity: 0.9;
}

.cta-buttons {
    display: flex;
    gap: 15px;
    justify-content: center;
}

.cta-buttons .btn {
    min-width: 150px;
}

.cta-buttons .btn-outline {
    background: transparent;
    border-color: white;
    color: white;
}

.cta-buttons .btn-outline:hover {
    background: white;
    color: #4A6BFF;
}

/* Responsive Styles */
@media (max-width: 1200px) {
    .hero-content h1 {
        font-size: 2.5rem;
    }
    
    .property-search-form .search-fields {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .hero-section {
        padding: 80px 0;
    }
    
    .hero-content h1 {
        font-size: 2rem;
    }
    
    .property-search-form .search-fields {
        grid-template-columns: 1fr;
    }
    
    .section-header {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
    
    .features-grid,
    .testimonials-slider {
        grid-template-columns: 1fr;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .cta-buttons .btn {
        width: 100%;
        max-width: 250px;
    }
}

@media (max-width: 576px) {
    .hero-content h1 {
        font-size: 1.8rem;
    }
    
    .search-box {
        padding: 20px;
    }
    
    .property-features {
        flex-wrap: wrap;
        gap: 10px;
    }
}
</style>

<script>
// Initialize property search form
document.addEventListener('DOMContentLoaded', function() {
    const propertySearchForm = document.querySelector('.property-search-form');
    if (propertySearchForm) {
        propertySearchForm.addEventListener('submit', function(e) {
            const minPrice = this.querySelector('input[name="min_price"]').value;
            const maxPrice = this.querySelector('input[name="max_price"]').value;
            
            if (minPrice && maxPrice && parseFloat(minPrice) > parseFloat(maxPrice)) {
                e.preventDefault();
                alert('Minimum price cannot be greater than maximum price');
            }
        });
    }
    
    // Add animation on scroll
    const animateOnScroll = function() {
        const elements = document.querySelectorAll('.reveal');
        
        elements.forEach(element => {
            const elementPosition = element.getBoundingClientRect().top;
            const screenPosition = window.innerHeight / 1.3;
            
            if (elementPosition < screenPosition) {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }
        });
    };
    
    window.addEventListener('scroll', animateOnScroll);
    animateOnScroll(); // Run once on page load
});
</script>

<?php
require_once 'includes/footer.php';
?>