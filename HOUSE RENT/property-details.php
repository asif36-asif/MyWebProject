<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

// Check if property ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: properties.php');
    exit();
}

$propertyId = (int)$_GET['id'];

try {
    // Get property details
    $stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
    $stmt->execute([$propertyId]);
    $property = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$property) {
        header('Location: 404.php');
        exit();
    }
    
    // Get property features
    $featuresStmt = $pdo->prepare("SELECT * FROM property_features WHERE property_id = ?");
    $featuresStmt->execute([$propertyId]);
    $features = $featuresStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get property images (if you have a separate table for images)
    $imagesStmt = $pdo->prepare("SELECT * FROM property_images WHERE property_id = ?");
    $imagesStmt->execute([$propertyId]);
    $images = $imagesStmt->fetchAll(PDO::FETCH_COLUMN, 'image_url');
    
    // If no additional images, use the main image
    if (empty($images) && !empty($property['image_url'])) {
        $images = [$property['image_url']];
    }
    
    // Get related properties
    $relatedStmt = $pdo->prepare(
        "SELECT * FROM properties 
         WHERE id != ? AND location LIKE ? 
         ORDER BY RAND() LIMIT 3"
    );
    $relatedStmt->execute([$propertyId, "%{$property['location']}%"]);
    $relatedProperties = $relatedStmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log('Database error: ' . $e->getMessage());
    header('Location: error.php');
    exit();
}

// Set page title
$pageTitle = $property['title'] . ' - Property Details';
?>

<?php include 'includes/header.php'; ?>

<div class="property-details-page">
    <div class="container">
        <!-- Property Gallery -->
        <div class="property-gallery">
            <div class="main-image">
                <img src="<?php echo htmlspecialchars($images[0] ?? '/HOUSE%20RENT/assets/images/property-placeholder.jpg'); ?>" 
                     alt="<?php echo htmlspecialchars($property['title']); ?>">
            </div>
            <?php if (count($images) > 1): ?>
                <div class="thumbnail-gallery">
                    <?php foreach (array_slice($images, 0, 4) as $index => $image): ?>
                        <div class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>" 
                             data-image="<?php echo htmlspecialchars($image); ?>">
                            <img src="<?php echo htmlspecialchars($image); ?>" 
                                 alt="<?php echo htmlspecialchars($property['title'] . ' - Image ' . ($index + 1)); ?>">
                        </div>
                    <?php endforeach; ?>
                    <?php if (count($images) > 4): ?>
                        <div class="thumbnail more-images">
                            +<?php echo count($images) - 4; ?> more
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="property-content">
            <div class="property-main">
                <div class="property-header">
                    <h1><?php echo htmlspecialchars($property['title']); ?></h1>
                    <p class="property-location">
                        <i class="fas fa-map-marker-alt"></i>
                        <?php echo htmlspecialchars($property['location']); ?>
                    </p>
                    <div class="property-price">
                        ৳<?php echo number_format($property['price']); ?>
                        <?php if (!empty($property['price_suffix'])): ?>
                            <span class="price-suffix"><?php echo htmlspecialchars($property['price_suffix']); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="property-features">
                    <div class="feature">
                        <i class="fas fa-bed"></i>
                        <span><?php echo $property['bedrooms'] ?? 'N/A'; ?> Bedrooms</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-bath"></i>
                        <span><?php echo $property['bathrooms'] ?? 'N/A'; ?> Bathrooms</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-vector-square"></i>
                        <span><?php echo $property['area'] ? $property['area'] . ' sqft' : 'N/A'; ?></span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-home"></i>
                        <span><?php echo ucfirst(htmlspecialchars($property['type'] ?? 'Property')); ?></span>
                    </div>
                </div>
                
                <div class="property-description">
                    <h3>Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($property['description'] ?? 'No description available.')); ?></p>
                </div>
                
                <?php if (!empty($features)): ?>
                    <div class="property-amenities">
                        <h3>Features & Amenities</h3>
                        <div class="amenities-grid">
                            <?php foreach ($features as $feature): ?>
                                <div class="amenity">
                                    <i class="fas fa-check"></i>
                                    <span><?php echo htmlspecialchars($feature['feature_name']); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="property-location">
                    <h3>Location</h3>
                    <div id="propertyMap" class="property-map" 
                         data-lat="<?php echo htmlspecialchars($property['latitude'] ?? '23.8103'); ?>" 
                         data-lng="<?php echo htmlspecialchars($property['longitude'] ?? '90.4125'); ?>">
                        <!-- Map will be loaded here via JavaScript -->
                    </div>
                    <p class="map-note">
                        <i class="fas fa-info-circle"></i>
                        The exact location will be provided after booking.
                    </p>
                </div>
            </div>
            
            <div class="property-sidebar">
                <div class="contact-agent">
                    <h3>Contact Agent</h3>
                    <div class="agent-info">
                        <div class="agent-avatar">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <div class="agent-details">
                            <h4>Agent Name</h4>
                            <p><i class="fas fa-phone"></i> +88 017XXXXXXXX</p>
                        </div>
                    </div>
                    
                    <form id="contactForm" class="contact-form">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Your Email" required>
                        </div>
                        <div class="form-group">
                            <input type="tel" name="phone" placeholder="Your Phone" required>
                        </div>
                        <div class="form-group">
                            <textarea name="message" placeholder="Your Message" rows="4" required>I'm interested in <?php echo htmlspecialchars($property['title']); ?> (ID: <?php echo $property['id']; ?>)</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
                
                <div class="safety-tips">
                    <h3>Safety Tips</h3>
                    <ul>
                        <li>Always meet in a public place</li>
                        <li>Never pay with cash or wire transfer</li>
                        <li>Inspect the property before paying any deposit</li>
                        <li>Verify ownership documents</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <?php if (!empty($relatedProperties)): ?>
            <section class="related-properties">
                <h2>Similar Properties</h2>
                <div class="properties-grid">
                    <?php foreach ($relatedProperties as $related): ?>
                        <div class="property-card">
                            <div class="property-image">
                                <img src="<?php echo htmlspecialchars($related['image_url'] ?: '/HOUSE%20RENT/assets/images/property-placeholder.jpg'); ?>" 
                                     alt="<?php echo htmlspecialchars($related['title']); ?>">
                                <span class="property-type"><?php echo ucfirst(htmlspecialchars($related['type'] ?: 'Property')); ?></span>
                                <span class="property-price">৳<?php echo number_format($related['price']); ?></span>
                            </div>
                            <div class="property-details">
                                <h3><a href="property-details.php?id=<?php echo $related['id']; ?>">
                                    <?php echo htmlspecialchars($related['title']); ?>
                                </a></h3>
                                <p class="property-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <?php echo htmlspecialchars($related['location']); ?>
                                </p>
                                <div class="property-features">
                                    <span><i class="fas fa-bed"></i> <?php echo $related['bedrooms'] ?: 'N/A'; ?> Beds</span>
                                    <span><i class="fas fa-bath"></i> <?php echo $related['bathrooms'] ?: 'N/A'; ?> Baths</span>
                                    <span><i class="fas fa-vector-square"></i> <?php echo $related['area'] ? $related['area'] . ' sqft' : 'N/A'; ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</div>

<?php 
$additionalStyles = <<<CSS
.property-details-page {
    padding: 40px 0 60px;
}

.property-gallery {
    margin-bottom: 40px;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.main-image {
    height: 500px;
    overflow: hidden;
}

.main-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.thumbnail-gallery {
    display: flex;
    background: #fff;
    padding: 10px;
    overflow-x: auto;
}

.thumbnail {
    width: 100px;
    height: 75px;
    margin-right: 10px;
    border: 2px solid transparent;
    border-radius: 4px;
    overflow: hidden;
    cursor: pointer;
    flex-shrink: 0;
    transition: all 0.3s ease;
}

.thumbnail:hover, .thumbnail.active {
    border-color: var(--primary-color);
}

.thumbnail img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.more-images {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f5f5f5;
    font-weight: bold;
    color: var(--primary-color);
}

.property-content {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 40px;
    margin-bottom: 60px;
}

.property-header {
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.property-header h1 {
    font-size: 2rem;
    margin-bottom: 10px;
    color: var(--text-color);
}

.property-location {
    color: var(--dark-gray);
    margin-bottom: 15px;
    display: flex;
    align-items: center;
}

.property-location i {
    margin-right: 8px;
    color: var(--primary-color);
}

.property-price {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--primary-color);
    margin: 15px 0;
}

.price-suffix {
    font-size: 1rem;
    font-weight: normal;
    color: var(--dark-gray);
}

.property-features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 20px;
    margin: 30px 0;
    padding: 20px 0;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
}

.feature {
    display: flex;
    align-items: center;
}

.feature i {
    width: 30px;
    height: 30px;
    background: #f5f5f5;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 10px;
    color: var(--primary-color);
}

.property-description {
    margin: 30px 0;
}

.property-description h3,
.property-amenities h3,
.property-location h3 {
    font-size: 1.5rem;
    margin-bottom: 20px;
    color: var(--text-color);
    position: relative;
    padding-bottom: 10px;
}

.property-description h3:after,
.property-amenities h3:after,
.property-location h3:after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 60px;
    height: 3px;
    background: var(--primary-color);
}

.property-description p {
    line-height: 1.8;
    color: #555;
}

.amenities-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 15px;
    margin-top: 20px;
}

.amenity {
    display: flex;
    align-items: center;
    margin-bottom: 10px;
}

.amenity i {
    color: var(--primary-color);
    margin-right: 10px;
}

.property-map {
    height: 300px;
    background: #f5f5f5;
    border-radius: 8px;
    margin-bottom: 15px;
    position: relative;
    overflow: hidden;
}

.map-note {
    font-size: 0.9rem;
    color: #666;
    display: flex;
    align-items: center;
}

.map-note i {
    margin-right: 8px;
    color: var(--primary-color);
}

.contact-agent {
    background: #fff;
    border-radius: 8px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    margin-bottom: 30px;
}

.contact-agent h3 {
    font-size: 1.5rem;
    margin-bottom: 20px;
    color: var(--text-color);
    position: relative;
    padding-bottom: 10px;
}

.contact-agent h3:after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 60px;
    height: 3px;
    background: var(--primary-color);
}

.agent-info {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.agent-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #f5f5f5;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    font-size: 2rem;
    color: var(--primary-color);
}

.agent-details h4 {
    margin: 0 0 5px;
    font-size: 1.1rem;
}

.agent-details p {
    margin: 0;
    color: var(--dark-gray);
    display: flex;
    align-items: center;
}

.agent-details i {
    margin-right: 5px;
}

.contact-form .form-group {
    margin-bottom: 15px;
}

.contact-form input,
.contact-form textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

.contact-form input:focus,
.contact-form textarea:focus {
    border-color: var(--primary-color);
    outline: none;
}

.contact-form textarea {
    resize: vertical;
    min-height: 100px;
}

.safety-tips {
    background: #f9f9f9;
    border-radius: 8px;
    padding: 25px;
    border-left: 4px solid var(--primary-color);
}

.safety-tips h3 {
    font-size: 1.2rem;
    margin-bottom: 15px;
    color: var(--text-color);
}

.safety-tips ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.safety-tips li {
    padding: 8px 0;
    padding-left: 25px;
    position: relative;
    color: #555;
}

.safety-tips li:before {
    content: '•';
    color: var(--primary-color);
    font-weight: bold;
    position: absolute;
    left: 10px;
}

.related-properties {
    margin-top: 60px;
    padding-top: 40px;
    border-top: 1px solid #eee;
}

.related-properties h2 {
    font-size: 1.8rem;
    margin-bottom: 30px;
    color: var(--text-color);
    position: relative;
    padding-bottom: 15px;
}

.related-properties h2:after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 60px;
    height: 3px;
    background: var(--primary-color);
}

@media (max-width: 992px) {
    .property-content {
        grid-template-columns: 1fr;
    }
    
    .property-sidebar {
        margin-top: 40px;
    }
}

@media (max-width: 768px) {
    .main-image {
        height: 350px;
    }
    
    .property-features {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 576px) {
    .main-image {
        height: 250px;
    }
    
    .property-features {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .amenities-grid {
        grid-template-columns: 1fr;
    }
}
CSS;

$additionalScripts = <<<JS
// Initialize image gallery
const mainImage = document.querySelector('.main-image img');
const thumbnails = document.querySelectorAll('.thumbnail:not(.more-images)');

if (mainImage && thumbnails.length > 0) {
    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', function() {
            // Update active thumbnail
            document.querySelector('.thumbnail.active')?.classList.remove('active');
            this.classList.add('active');
            
            // Update main image
            const newImageSrc = this.getAttribute('data-image');
            if (newImageSrc) {
                mainImage.style.opacity = '0';
                setTimeout(() => {
                    mainImage.src = newImageSrc;
                    mainImage.style.opacity = '1';
                }, 200);
            }
        });
    });
}

// Initialize map
function initMap() {
    const mapElement = document.getElementById('propertyMap');
    if (!mapElement) return;
    
    const lat = parseFloat(mapElement.getAttribute('data-lat')) || 23.8103;
    const lng = parseFloat(mapElement.getAttribute('data-lng')) || 90.4125;
    
    const location = { lat, lng };
    
    const map = new google.maps.Map(mapElement, {
        zoom: 15,
        center: location,
        styles: [
            {
                "featureType": "all",
                "elementType": "labels.text.fill",
                "stylers": [{"saturation": 36}, {"color": "#333333"}, {"lightness": 40}]
            },
            {
                "featureType": "all",
                "elementType": "labels.text.stroke",
                "stylers": [{"visibility": "on"}, {"color": "#ffffff"}, {"lightness": 16}]
            },
            {
                "featureType": "all",
                "elementType": "labels.icon",
                "stylers": [{"visibility": "off"}]
            },
            {
                "featureType": "administrative",
                "elementType": "geometry.fill",
                "stylers": [{"color": "#fefefe"}, {"lightness": 20}]
            },
            {
                "featureType": "administrative",
                "elementType": "geometry.stroke",
                "stylers": [{"color": "#fefefe"}, {"lightness": 17}, {"weight": 1.2}]
            },
            {
                "featureType": "landscape",
                "elementType": "geometry",
                "stylers": [{"color": "#f5f5f5"}, {"lightness": 20}]
            },
            {
                "featureType": "poi",
                "elementType": "geometry",
                "stylers": [{"color": "#f5f5f5"}, {"lightness": 21}]
            },
            {
                "featureType": "poi.park",
                "elementType": "geometry",
                "stylers": [{"color": "#dedede"}, {"lightness": 21}]
            },
            {
                "featureType": "road.highway",
                "elementType": "geometry.fill",
                "stylers": [{"color":"#ffffff"}, {"lightness": 17}]
            },
            {
                "featureType": "road.highway",
                "elementType": "geometry.stroke",
                "stylers": [{"color": "#ffffff"}, {"lightness": 29}, {"weight": 0.2}]
            },
            {
                "featureType": "road.arterial",
                "elementType": "geometry",
                "stylers": [{"color": "#ffffff"}, {"lightness": 18}]
            },
            {
                "featureType": "road.local",
                "elementType": "geometry",
                "stylers": [{"color": "#ffffff"}, {"lightness": 16}]
            },
            {
                "featureType": "transit",
                "elementType": "geometry",
                "stylers": [{"color": "#f2f2f2"}, {"lightness": 19}]
            },
            {
                "featureType": "water",
                "elementType": "geometry",
                "stylers": [{"color": "#e9e9e9"}, {"lightness": 17}]
            }
        ]
    });
    
    // Add marker
    new google.maps.Marker({
        position: location,
        map: map,
        title: 'Property Location'
    });
}

// Load Google Maps API
function loadGoogleMaps() {
    const script = document.createElement('script');
    script.src = `https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&callback=initMap`;
    script.async = true;
    script.defer = true;
    document.head.appendChild(script);
}

// Contact form submission
const contactForm = document.getElementById('contactForm');
if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Get form data
        const formData = new FormData(this);
        
        // Here you would typically send the form data to your server
        console.log('Form submitted:', Object.fromEntries(formData));
        
        // Show success message
        alert('Thank you for your message! We will contact you soon.');
        this.reset();
    });
}

// Load Google Maps when the page loads
// Note: Replace YOUR_GOOGLE_MAPS_API_KEY with your actual Google Maps API key
// loadGoogleMaps();

// For demo purposes, we'll just show an alert
const propertyMap = document.getElementById('propertyMap');
if (propertyMap) {
    propertyMap.style.display = 'flex';
    propertyMap.style.alignItems = 'center';
    propertyMap.style.justifyContent = 'center';
    propertyMap.style.background = '#f0f0f0';
    propertyMap.style.color = '#666';
    propertyMap.innerHTML = '<div style="text-align: center; padding: 20px;"><i class="fas fa-map-marked-alt" style="font-size: 3rem; margin-bottom: 10px; color: var(--primary-color);"></i><p>Interactive map would be displayed here with a valid Google Maps API key</p></div>';
}
JS;

include 'includes/footer.php';
?>
