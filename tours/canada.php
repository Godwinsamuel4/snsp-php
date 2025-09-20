<?php
$page_title = "Canada Tour - A December to Remember | SN.SP Limited";
include '../includes/header.php';
?>

<main>
    <section class="tour-hero">
        <div class="tour-hero-image">
            <img src="../assets/images/tours/canada.jpg" alt="Canada Tour">
            <div class="tour-hero-overlay">
                <div class="container">
                    <div class="tour-hero-content">
                        <h1>Canada</h1>
                        <p class="tour-hero-subtitle">A December to Remember</p>
                        <div class="tour-dates">18th December, 2025 - 3rd January, 2026</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="tour-details">
        <div class="container">
            <div class="tour-content">
                <div class="tour-info-section">
                    <h2>Experience the Magic of Canada</h2>
                    <p class="tour-description">
                        Join us for an unforgettable winter journey through Canada's most beautiful destinations. 
                        Experience the festive season like never before with our comprehensive tour package that 
                        includes everything you need for a perfect Canadian adventure.
                    </p>

                    <div class="special-feature">
                        <h3>🏆 Special Feature: World Cup 2026 Live in Canada!</h3>
                        <p>Cheer for your team by day, explore Canada's beauty by night! This exclusive package 
                        combines the excitement of the World Cup with the wonder of Canadian tourism.</p>
                    </div>

                    <div class="tour-pricing">
                        <h3>Tour Pricing</h3>
                        <div class="pricing-options">
                            <div class="price-card">
                                <h4>Single Occupancy</h4>
                                <div class="price">₦3,315,480</div>
                                <p>Private accommodation throughout the journey</p>
                            </div>
                            <div class="price-card">
                                <h4>Sharing</h4>
                                <div class="price">₦1,927,980</div>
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
                            <li>🗺️ <strong>TOURS</strong> - Guided tours to Canada's most beautiful attractions</li>
                            <li>🎫 <strong>World Cup Access</strong> - Experience the 2026 World Cup live</li>
                            <li>❄️ <strong>Winter Activities</strong> - Ice skating, skiing, and winter festivals</li>
                            <li>🍽️ <strong>Select Meals</strong> - Experience authentic Canadian cuisine</li>
                        </ul>
                    </div>

                    <div class="tour-highlights">
                        <h3>Tour Highlights</h3>
                        <div class="highlights-grid">
                            <div class="highlight-item">
                                <h4>Toronto & Niagara Falls</h4>
                                <p>Visit Canada's largest city and witness the magnificent Niagara Falls</p>
                            </div>
                            <div class="highlight-item">
                                <h4>World Cup 2026</h4>
                                <p>Be part of history at the FIFA World Cup 2026</p>
                            </div>
                            <div class="highlight-item">
                                <h4>Winter Wonderland</h4>
                                <p>Experience Canada's beautiful winter landscapes and festivities</p>
                            </div>
                            <div class="highlight-item">
                                <h4>Cultural Experiences</h4>
                                <p>Immerse yourself in Canadian culture and traditions</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="booking-sidebar">
                    <div class="booking-card">
                        <h3>Ready to Book?</h3>
                        <p>Don't miss this once-in-a-lifetime opportunity!</p>
                        
                        <div class="quick-info">
                            <div class="info-item">
                                <strong>Duration:</strong> 16 Days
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
    background: linear-gradient(45deg, rgba(44, 90, 160, 0.8), rgba(30, 61, 107, 0.8));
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

.special-feature {
    background: linear-gradient(45deg, #ff6b35, #f7931e);
    color: white;
    padding: 25px;
    border-radius: 15px;
    margin: 30px 0;
}

.special-feature h3 {
    margin-bottom: 15px;
    font-size: 1.3rem;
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
    border-color: #2c5aa0;
    transform: translateY(-5px);
}

.price-card h4 {
    color: #2c5aa0;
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
    border-left: 4px solid #2c5aa0;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.highlight-item h4 {
    color: #2c5aa0;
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
    color: #2c5aa0;
    padding: 12px;
    text-decoration: none;
    border: 2px solid #2c5aa0;
    border-radius: 10px;
    text-align: center;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-back:hover {
    background: #2c5aa0;
    color: white;
}

.contact-info {
    margin: 25px 0;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
}

.contact-info h4 {
    color: #2c5aa0;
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