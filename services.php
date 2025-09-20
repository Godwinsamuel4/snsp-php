
<?php
$page_title = "Our Services - SN.SP Limited";
include 'includes/header.php';

$services = [
    [
        'title' => 'Flight Booking Service',
        'subtitle' => 'Flight Booking Services',
        'icon' => '✈️',
        'description' => 'Experience seamless flight booking with our comprehensive airline reservation services. We work with major airlines worldwide to offer you the best deals and flexible options.',
        'features' => [
            'Domestic and international flight bookings',
            'Best price guarantee and fare comparison',
            'Flexible booking options and date changes',
            'Group bookings with special discounts',
            '24/7 support for flight emergencies',
            'Seat selection and meal preferences'
        ],
        'fee' => 'Affordable - Depends on destination and complexity',
        'cta' => 'Book Flight Now'
    ],
    [
        'title' => 'Hotel Booking Service',
        'subtitle' => 'Hotel Reservations',
        'icon' => '🏨',
        'description' => 'Find and book the perfect accommodation for your stay. From budget-friendly options to luxury resorts, we have partnerships with hotels worldwide to ensure you get the best rates.',
        'features' => [
            'Wide selection from budget to luxury hotels',
            'Best rate guarantee and price matching',
            'Free cancellation on most bookings',
            'Room upgrades and special amenities',
            'Airport transfer arrangements',
            'Extended stay discounts'
        ],
        'fee' => 'Affordable - Based on hotel category and duration',
        'cta' => 'Book Hotel Now'
    ],
    [
        'title' => 'Visa Application Service',
        'subtitle' => 'Visa Application Services',
        'icon' => '📋',
        'description' => 'Navigate the complex world of visa applications with our expert assistance. We have a high success rate and deep knowledge of requirements for different countries.',
        'features' => [
            'Complete document preparation and review',
            'Application form completion assistance',
            'Embassy appointment scheduling',
            'Interview preparation and coaching',
            'Follow-up and status tracking',
            'Urgent/express processing options'
        ],
        'fee' => 'Affordable - Varies by country and visa type',
        'cta' => 'Start Visa Process'
    ],
    [
        'title' => 'Study Abroad Service',
        'subtitle' => 'Study Abroad Programs',
        'icon' => '🎓',
        'description' => 'Transform your future with global educational opportunities. We provide comprehensive support for students planning to study internationally, from application to arrival.',
        'features' => [
            'University selection and application guidance',
            'Scholarship search and application assistance',
            'Student visa processing and documentation',
            'Accommodation arrangement assistance',
            'Pre-departure orientation sessions',
            'Ongoing support throughout your studies'
        ],
        'fee' => 'Affordable - Comprehensive package including all services',
        'cta' => 'Get Study Info'
    ],
    [
        'title' => 'Holiday Packages',
        'subtitle' => 'Holiday Packages',
        'icon' => '🏖️',
        'description' => 'Create unforgettable memories with our customized holiday packages. Whether you\'re planning a romantic getaway, family vacation, or adventure trip, we\'ll design the perfect itinerary.',
        'features' => [
            'Customized itinerary planning',
            'All-inclusive package options',
            'Local tour guide arrangements',
            'Activity and excursion bookings',
            'Travel insurance recommendations',
            '24/7 travel support during your trip'
        ],
        'fee' => 'Affordable - Customized based on destination and preferences',
        'cta' => 'Plan Holiday'
    ],
    [
        'title' => 'Travel Advisory',
        'subtitle' => 'Travel Advisory Services',
        'icon' => '📰',
        'description' => 'Stay informed with the latest travel updates, safety information, and destination insights. Our travel advisory services keep you updated on travel restrictions, health requirements, and safety guidelines.',
        'features' => [
            'Real-time travel alerts and updates',
            'Health and vaccination requirements',
            'Safety and security briefings',
            'Cultural and etiquette guidance',
            'Currency and payment information',
            'Emergency contact information'
        ],
        'fee' => 'Complimentary for all our clients',
        'cta' => 'Get Advisory'
    ]
];

$process_steps = [
    [
        'number' => '1',
        'title' => 'Consultation',
        'description' => 'Contact us to discuss your travel needs and preferences. We\'ll understand your requirements and provide expert recommendations.'
    ],
    [
        'number' => '2',
        'title' => 'Planning',
        'description' => 'We create a customized travel plan with options that fit your budget, timeline, and preferences. Review and approve the proposal.'
    ],
    [
        'number' => '3',
        'title' => 'Booking',
        'description' => 'Once approved, we handle all bookings, documentation, and arrangements. You\'ll receive confirmation and all necessary travel documents.'
    ],
    [
        'number' => '4',
        'title' => 'Support',
        'description' => 'Enjoy your trip with peace of mind. We provide 24/7 support throughout your journey for any assistance needed.'
    ]
];
?>

<main>
    <section class="page-header">
        <div class="container">
            <div class="service-icons">
                <span class="service-emoji">✈️</span>
                <span class="service-emoji">☁️</span>
                <span class="service-emoji">✨</span>
                <span class="service-emoji">✨</span>
            </div>
            <h1>Our Travel Services</h1>
            <p>Comprehensive travel solutions tailored to your unique needs</p>
        </div>
    </section>

    <section class="page-content">
        <div class="container">
            <div class="services-detailed">
                <?php foreach ($services as $service): ?>
                    <div class="service-detail">
                        <div class="service-header">
                            <div class="service-icon-large"><?php echo $service['icon']; ?></div>
                            <div class="service-header-text">
                                <h2><?php echo $service['title']; ?></h2>
                                <h3 class="service-subtitle"><?php echo $service['subtitle']; ?></h3>
                                <p><?php echo $service['description']; ?></p>
                            </div>
                        </div>
                        
                        <div class="service-features">
                            <h4>What We Offer:</h4>
                            <ul>
                                <?php foreach ($service['features'] as $feature): ?>
                                    <li><?php echo $feature; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        
                        <div class="service-pricing">
                            <div class="pricing-info">
                                <strong>Service Fee: <?php echo $service['fee']; ?></strong>
                            </div>
                        </div>
                        
                        <div class="service-cta">
                            <a href="contact.php" class="btn-service"><?php echo $service['cta']; ?></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- How We Work Section -->
    <section class="how-we-work">
        <div class="container">
            <div class="section-header">
                <h2>How We Work</h2>
                <p>Our simple 4-step process to make your travel dreams reality</p>
            </div>
            
            <div class="process-grid">
                <?php foreach ($process_steps as $step): ?>
                    <div class="process-step">
                        <div class="step-number"><?php echo $step['number']; ?></div>
                        <h3><?php echo $step['title']; ?></h3>
                        <p><?php echo $step['description']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="services-cta">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Plan Your Next Adventure?</h2>
                <p>Let our experienced team create the perfect travel experience for you. Contact us today for personalized service and competitive pricing.</p>
                <div class="cta-buttons">
                    <a href="contact.php" class="btn-primary">Get Quote</a>
                    <a href="https://wa.me/2349015932925" class="btn-whatsapp" target="_blank">Chat on WhatsApp</a>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.service-icons {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-bottom: 20px;
}

.service-emoji {
    font-size: 3rem;
    animation: float 3s ease-in-out infinite;
}

.service-emoji:nth-child(2) { animation-delay: 0.5s; }
.service-emoji:nth-child(3) { animation-delay: 1s; }
.service-emoji:nth-child(4) { animation-delay: 1.5s; }

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

.services-detailed {
    display: grid;
    gap: 40px;
}

.service-detail {
    background: white;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    border: 1px solid #f0f0f0;
    transition: all 0.3s ease;
}

.service-detail:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.15);
}

.service-header {
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 30px;
    align-items: start;
    margin-bottom: 30px;
}

.service-icon-large {
    font-size: 4rem;
    background: linear-gradient(45deg, #ff6b35, #f7931e);
    padding: 20px;
    border-radius: 20px;
    text-align: center;
    min-width: 100px;
}

.service-header-text h2 {
    font-size: 2rem;
    color: #2c5aa0;
    margin-bottom: 5px;
}

.service-subtitle {
    font-size: 1.3rem;
    color: #ff6b35;
    margin-bottom: 15px;
    font-weight: 600;
}

.service-header-text p {
    font-size: 1.1rem;
    line-height: 1.6;
    color: #666;
}

.service-features h4 {
    color: #2c5aa0;
    margin-bottom: 15px;
    font-size: 1.2rem;
}

.service-features ul {
    display: grid;
    gap: 12px;
    list-style: none;
}

.service-features li {
    padding: 12px 0;
    border-left: 4px solid #ff6b35;
    padding-left: 20px;
    color: #555;
    background: #f8f9fa;
    border-radius: 0 8px 8px 0;
    position: relative;
}

.service-features li:before {
    content: '✓';
    position: absolute;
    left: -2px;
    top: 50%;
    transform: translateY(-50%);
    background: #ff6b35;
    color: white;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
}

.service-pricing {
    margin: 25px 0;
    padding: 20px;
    background: linear-gradient(45deg, #f8f9fa, #e9ecef);
    border-radius: 10px;
    border-left: 5px solid #2c5aa0;
}

.pricing-info {
    color: #2c5aa0;
    font-size: 1.1rem;
}

.service-cta {
    text-align: center;
}

.btn-service {
    display: inline-block;
    background: linear-gradient(45deg, #2c5aa0, #1e3d6b);
    color: white;
    padding: 15px 35px;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.3s ease;
    box-shadow: 0 5px 15px rgba(44, 90, 160, 0.3);
}

.btn-service:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(44, 90, 160, 0.4);
}

/* How We Work Section */
.how-we-work {
    padding: 80px 0;
    background: #f8f9fa;
}

.process-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin-top: 50px;
}

.process-step {
    background: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.process-step:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.step-number {
    width: 60px;
    height: 60px;
    background: linear-gradient(45deg, #ff6b35, #f7931e);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: bold;
    margin: 0 auto 20px;
}

.process-step h3 {
    color: #2c5aa0;
    margin-bottom: 15px;
    font-size: 1.3rem;
}

.process-step p {
    color: #666;
    line-height: 1.6;
}

/* Services CTA Section */
.services-cta {
    padding: 80px 0;
    background: linear-gradient(135deg, #2c5aa0 0%, #1e3d6b 100%);
    color: white;
    text-align: center;
}

.cta-content h2 {
    font-size: 2.5rem;
    margin-bottom: 20px;
}

.cta-content p {
    font-size: 1.2rem;
    margin-bottom: 30px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.cta-buttons {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-primary {
    background: linear-gradient(45deg, #ff6b35, #f7931e);
    color: white;
    padding: 15px 30px;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255, 107, 53, 0.3);
}

.btn-whatsapp {
    background: #25D366;
    color: white;
    padding: 15px 30px;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-whatsapp:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(37, 211, 102, 0.3);
}

/* Responsive Design */
@media (max-width: 768px) {
    .service-header {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .service-icon-large {
        justify-self: center;
        margin-bottom: 20px;
    }
    
    .process-grid {
        grid-template-columns: 1fr;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .cta-content h2 {
        font-size: 2rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
