<?php
$page_title = "Mauritius Tour - Discover Mauritius This Festive Season | SN.SP Limited";
include '../includes/header.php';
?>

<main>
    <section class="tour-hero">
        <div class="tour-hero-image">
            <img src="../assets/images/tours/mauritius.jpg" alt="Mauritius Tour">
            <div class="tour-hero-overlay">
                <div class="container">
                    <div class="tour-hero-content">
                        <h1>Mauritius</h1>
                        <p class="tour-hero-subtitle">Discover Mauritius This Festive Season</p>
                        <div class="tour-dates">28th December, 2025 - 3rd January, 2026</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="tour-details">
        <div class="container">
            <div class="tour-content">
                <div class="tour-info-section">
                    <h2>Paradise in the Indian Ocean</h2>
                    <p class="tour-description">
                        Escape to the tropical paradise of Mauritius for the perfect festive season getaway. 
                        With pristine beaches, crystal-clear waters, luxury resorts, and rich cultural heritage, 
                        Mauritius offers the ideal blend of relaxation and adventure.
                    </p>

                    <div class="special-feature">
                        <h3>💰 Special Note: Personal Travel Allowance is $1,500</h3>
                        <p>Enjoy additional spending money for your Mauritius adventure with our generous travel allowance.</p>
                    </div>

                    <div class="tour-pricing">
                        <h3>Tour Pricing</h3>
                        <div class="pricing-options">
                            <div class="price-card">
                                <h4>Single Occupancy</h4>
                                <div class="price">₦939,000</div>
                                <p>Private accommodation throughout the journey</p>
                            </div>
                            <div class="price-card">
                                <h4>Sharing</h4>
                                <div class="price">₦543,100</div>
                                <p>Shared accommodation with fellow travelers</p>
                            </div>
                        </div>
                    </div>

                    <div class="inclusions">
                        <h3>What's Included</h3>
                        <ul>
                            <li>✈️ <strong>VISA</strong> - Complete visa processing assistance</li>
                            <li>🏨 <strong>HOTEL</strong> - Premium accommodation throughout your stay</li>
                            <li>🚗 <strong>AIRPORT TRANSFER</strong> - Seamless transportation to and from airport</li>
                            <li>🗺️ <strong>TOURS</strong> - Guided tours to Mauritius' beautiful attractions</li>
                            <li>🏖️ <strong>Beach Activities</strong> - Snorkeling, diving, and water sports</li>
                            <li>🌺 <strong>Island Tours</strong> - Explore botanical gardens and natural wonders</li>
                            <li>🍹 <strong>Local Experiences</strong> - Rum tasting and cultural experiences</li>
                            <li>💵 <strong>$1,500 Travel Allowance</strong> - Additional spending money included</li>
                        </ul>
                    </div>

                    <div class="tour-highlights">
                        <h3>Tour Highlights</h3>
                        <div class="highlights-grid">
                            <div class="highlight-item">
                                <h4>Pristine Beaches</h4>
                                <p>Relax on some of the world's most beautiful beaches</p>
                            </div>
                            <div class="highlight-item">
                                <h4>Water Activities</h4>
                                <p>Snorkeling, diving, and swimming in crystal-clear waters</p>
                            </div>
                            <div class="highlight-item">
                                <h4>Cultural Heritage</h4>
                                <p>Experience the unique blend of cultures and traditions</p>
                            </div>
                            <div class="highlight-item">
                                <h4>Luxury Resorts</h4>
                                <p>Stay at world-class resorts with exceptional service</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="booking-sidebar">
                    <div class="booking-card">
                        <h3>Ready to Book?</h3>
                        <p>Your tropical paradise awaits!</p>
                        
                        <div class="quick-info">
                            <div class="info-item">
                                <strong>Duration:</strong> 6 Days
                            </div>
                            <div class="info-item">
                                <strong>Group Size:</strong> Small Groups
                            </div>
                            <div class="info-item">
                                <strong>Difficulty:</strong> Easy
                            </div>
                        </div>

                        <div class="contact-buttons">
                            <a href="tel:+2349015932925" class="btn-book-now">Call to Book Now</a>
                            <a href="../index.php#tours" class="btn-back">View All Tours</a>
                        </div>

                        <div class="contact-info">
                            <h4>Contact Us</h4>
                            <p><strong>Phone:</strong></p>
                            <p>+234 901 593 2925</p>
                            <p>+234 807 040 9733</p>
                            <p>+234 805 092 2468</p>
                            <p><strong>Website:</strong> www.ssgtravels.com</p>
                        </div>

                        <div class="terms">
                            <p><small>Terms & Conditions Apply</small></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
/* Mauritius-specific styling with purple theme from promotional material */
.tour-hero-overlay {
    background: linear-gradient(45deg, rgba(109, 40, 217, 0.8), rgba(88, 28, 135, 0.8));
}

.special-feature {
    background: linear-gradient(45deg, #6d28d9, #581c87);
    color: white;
    padding: 25px;
    border-radius: 15px;
    margin: 30px 0;
}

.special-feature h3 {
    margin-bottom: 15px;
    font-size: 1.3rem;
}

.price-card:hover {
    border-color: #6d28d9;
}

.price-card h4 {
    color: #6d28d9;
}

.highlight-item {
    border-left: 4px solid #6d28d9;
}

.highlight-item h4 {
    color: #6d28d9;
}

.btn-back {
    color: #6d28d9;
    border: 2px solid #6d28d9;
}

.btn-back:hover {
    background: #6d28d9;
}

.contact-info h4 {
    color: #6d28d9;
}

/* Reuse other styles from previous tour pages */
.tour-hero {
    position: relative;
    height: 60vh;
    margin-top: 80px;
    overflow: hidden;
}

.tour-hero-image {
    position: relative;
    height: 100%;
}

.tour-hero-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.tour-hero-content {
    color: white;
    text-align: center;
}

.tour-hero-content h1 {
    font-size: 4rem;
    font-weight: 700;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.tour-hero-subtitle {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    opacity: 0.9;
}

.tour-dates {
    font-size: 1.2rem;
    font-weight: 500;
    background: rgba(255, 255, 255, 0.2);
    padding: 10px 20px;
    border-radius: 25px;
    display: inline-block;
}

.tour-details {
    padding: 60px 0;
}

.tour-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 40px;
}

.tour-description {
    font-size: 1.1rem;
    line-height: 1.8;
    margin-bottom: 30px;
    color: #666;
}

.tour-pricing {
    margin: 40px 0;
}

.pricing-options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-top: 20px;
}

.price-card {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.price-card .price {
    font-size: 1.8rem;
    font-weight: 700;
    color: #ff6b35;
    margin-bottom: 10px;
}

.inclusions ul {
    list-style: none;
    margin-top: 20px;
}

.inclusions li {
    padding: 10px 0;
    border-bottom: 1px solid #e9ecef;
    font-size: 1.05rem;
}

.highlights-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-top: 20px;
}

.highlight-item {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.booking-sidebar {
    position: sticky;
    top: 100px;
    height: fit-content;
}

.booking-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 1px solid #e9ecef;
}

.quick-info {
    margin: 20px 0;
}

.info-item {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.contact-buttons {
    margin: 20px 0;
}

.btn-book-now {
    display: block;
    background: linear-gradient(45deg, #ff6b35, #f7931e);
    color: white;
    padding: 15px;
    text-decoration: none;
    border-radius: 10px;
    text-align: center;
    font-weight: 600;
    margin-bottom: 10px;
    transition: all 0.3s ease;
}

.btn-book-now:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.3);
}

.contact-info {
    margin: 25px 0;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
}

.contact-info p {
    margin-bottom: 5px;
    font-size: 0.95rem;
}

.terms {
    text-align: center;
    margin-top: 20px;
}

@media (max-width: 768px) {
    .tour-content {
        grid-template-columns: 1fr;
    }
    
    .tour-hero-content h1 {
        font-size: 2.5rem;
    }
    
    .pricing-options {
        grid-template-columns: 1fr;
    }
    
    .highlights-grid {
        grid-template-columns: 1fr;
    }
    
    .booking-sidebar {
        position: static;
    }
}
</style>

<?php include '../includes/footer.php'; ?>