<?php
$page_title = "Italy Tour - Explore Italy, Embrace Life | SN.SP Limited";
include '../includes/header.php';
?>

<main>
    <section class="tour-hero">
        <div class="tour-hero-image">
            <img src="../assets/images/tours/italy.jpg" alt="Italy Tour">
            <div class="tour-hero-overlay">
                <div class="container">
                    <div class="tour-hero-content">
                        <h1>Italy</h1>
                        <p class="tour-hero-subtitle">Explore Italy, Embrace Life</p>
                        <div class="tour-dates">18th December, 2025 - 27th December, 2025</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="tour-details">
        <div class="container">
            <div class="tour-content">
                <div class="tour-info-section">
                    <h2>Discover the Beauty of Italy</h2>
                    <p class="tour-description">
                        Experience the magic of Italy during the festive season. From the romantic canals of Venice 
                        to the historic streets of Rome, discover art, culture, cuisine, and Christmas markets that 
                        make Italy a perfect winter destination.
                    </p>

                    <div class="tour-pricing">
                        <h3>Tour Pricing</h3>
                        <div class="pricing-options">
                            <div class="price-card">
                                <h4>Single Occupancy</h4>
                                <div class="price">₦2,110,000</div>
                                <p>Private accommodation throughout the journey</p>
                            </div>
                            <div class="price-card">
                                <h4>Sharing</h4>
                                <div class="price">₦1,310,000</div>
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
                            <li>🗺️ <strong>TOURS</strong> - Guided tours to Italy's most iconic attractions</li>
                            <li>🏛️ <strong>Vatican City</strong> - Visit the Sistine Chapel and St. Peter's Basilica</li>
                            <li>🎨 <strong>Art & Culture</strong> - Renaissance art and historic sites</li>
                            <li>🍝 <strong>Italian Cuisine</strong> - Authentic pasta, pizza, and gelato experiences</li>
                            <li>🎄 <strong>Christmas Markets</strong> - Festive holiday shopping and atmosphere</li>
                        </ul>
                    </div>

                    <div class="tour-highlights">
                        <h3>Tour Highlights</h3>
                        <div class="highlights-grid">
                            <div class="highlight-item">
                                <h4>Rome & Vatican</h4>
                                <p>Explore ancient Rome and the Vatican's artistic treasures</p>
                            </div>
                            <div class="highlight-item">
                                <h4>Venice & Florence</h4>
                                <p>Experience romantic canals and Renaissance art</p>
                            </div>
                            <div class="highlight-item">
                                <h4>Christmas Markets</h4>
                                <p>Shop at festive markets and enjoy holiday traditions</p>
                            </div>
                            <div class="highlight-item">
                                <h4>Italian Cuisine</h4>
                                <p>Savor authentic Italian food and wine experiences</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="booking-sidebar">
                    <div class="booking-card">
                        <h3>Ready to Book?</h3>
                        <p>Experience the Renaissance in person!</p>
                        
                        <div class="quick-info">
                            <div class="info-item">
                                <strong>Duration:</strong> 9 Days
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
/* Tour page specific styles */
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

.tour-hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(26, 150, 65, 0.8), rgba(19, 120, 52, 0.8));
    display: flex;
    align-items: center;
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

.price-card:hover {
    border-color: #1a9641;
    transform: translateY(-5px);
}

.price-card h4 {
    color: #1a9641;
    margin-bottom: 10px;
    font-size: 1.2rem;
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
    border-left: 4px solid #1a9641;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.highlight-item h4 {
    color: #1a9641;
    margin-bottom: 10px;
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

.btn-back {
    display: block;
    background: transparent;
    color: #1a9641;
    padding: 12px;
    text-decoration: none;
    border: 2px solid #1a9641;
    border-radius: 10px;
    text-align: center;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: #1a9641;
    color: white;
}

.contact-info {
    margin: 25px 0;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
}

.contact-info h4 {
    color: #1a9641;
    margin-bottom: 15px;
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