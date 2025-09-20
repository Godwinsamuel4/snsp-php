
<?php
$page_title = "SN.SP Limited - Your Trusted Travel Partner";
include 'includes/header.php';

// Tour destinations data
$featured_tours = [
    'canada' => [
        'name' => 'Canada',
        'description' => 'Explore the stunning landscapes and vibrant cities of Canada',
        'image' => 'canada.jpg'
    ],
    'jordan-israel' => [
        'name' => 'Jordan & Israel',
        'description' => 'Discover ancient history and religious sites in the Holy Land',
        'image' => 'jordan-israel.jpg'
    ],
    'mauritius' => [
        'name' => 'Mauritius',
        'description' => 'Relax on pristine beaches and enjoy tropical paradise',
        'image' => 'mauritius.jpg'
    ],
    'egypt' => [
        'name' => 'Egypt',
        'description' => 'Experience the wonders of ancient pyramids and pharaohs',
        'image' => 'egypt.jpg'
    ],
    'italy' => [
        'name' => 'Italy',
        'description' => 'Immerse yourself in art, culture, and culinary delights',
        'image' => 'italy.jpg'
    ],
    'nigeria' => [
        'name' => 'Nigeria',
        'description' => 'Discover the rich culture and natural beauty of Nigeria',
        'image' => 'nigeria.jpg'
    ]
];

$services = [
    [
        'title' => 'Flight Booking',
        'description' => 'Seamless flight booking for your global travel needs with competitive pricing and flexible options.',
        'icon' => '✈️'
    ],
    [
        'title' => 'Hotel Booking',
        'description' => 'Book top-rated hotels worldwide with our extensive network of trusted accommodation partners.',
        'icon' => '🏨'
    ],
    [
        'title' => 'Visa Application',
        'description' => 'Expert visa application assistance for stress-free travel with high success rates.',
        'icon' => '📋'
    ],
    [
        'title' => 'Holiday Packages',
        'description' => 'Customized holiday packages for unforgettable travel experiences tailored to your preferences.',
        'icon' => '🏖️'
    ],
    [
        'title' => 'Study Abroad',
        'description' => 'Transform your future with global educational experiences and comprehensive support.',
        'icon' => '🎓'
    ],
    [
        'title' => 'Travel Advisories',
        'description' => 'Get the latest updates on travel advisories and safety information for informed decisions.',
        'icon' => '📰'
    ]
];
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Discover Your Next Adventure</h1>
                <p class="hero-subtitle">Your Trusted Travel Partner for Unforgettable Journeys</p>
                <p class="hero-description">Experience seamless travel planning with our expert team, tailored to your dream destinations.</p>
                <div class="hero-buttons">
                    <a href="#services" class="cta-button">Explore Services</a>
                    <a href="#quote" class="cta-button-secondary">Get a Quote</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Flight Booking Form Section -->
    <section id="quote" class="flight-booking">
        <div class="container">
            <div class="booking-header">
                <h2>Book Your Flight</h2>
                <p>Fill out your details and we'll get back to you within 24 hours</p>
            </div>
            
            <form class="flight-form" action="process-booking.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="fullname">Full Name</label>
                        <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="your@email.com" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="tel" id="phone" name="phone" placeholder="+234..." required>
                    </div>
                    <div class="form-group">
                        <label for="passengers">Passengers</label>
                        <select id="passengers" name="passengers">
                            <option value="1">1 Passenger</option>
                            <option value="2">2 Passengers</option>
                            <option value="3">3 Passengers</option>
                            <option value="4">4 Passengers</option>
                            <option value="5+">5+ Passengers</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="from">From</label>
                        <input type="text" id="from" name="from" placeholder="Type airport name, city, or code..." required autocomplete="off">
                    </div>
                    <div class="form-group">
                        <label for="to">To</label>
                        <input type="text" id="to" name="to" placeholder="Type airport name, city, or code..." required autocomplete="off">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="departure">Departure Date</label>
                        <input type="date" id="departure" name="departure" required>
                    </div>
                    <div class="form-group">
                        <label for="return">Return Date</label>
                        <input type="date" id="return" name="return">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="class">Class</label>
                        <select id="class" name="class">
                            <option value="economy">Economy</option>
                            <option value="premium">Premium Economy</option>
                            <option value="business">Business</option>
                            <option value="first">First Class</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group full-width">
                    <label for="special">Special Requests (Optional)</label>
                    <textarea id="special" name="special" placeholder="Dietary requirements, accessibility needs, etc." rows="3"></textarea>
                </div>
                
                <button type="submit" class="btn-search-flights">Search Flights</button>
                <p class="form-note">We'll contact you within 24 hours with personalized flight options</p>
            </form>
        </div>
    </section>

    <!-- Recent Tours Section -->
    <section class="recent-tours">
        <div class="container">
            <div class="section-header">
                <h2>Recent Tours</h2>
            </div>
            
            <div class="tours-grid">
                <?php foreach ($featured_tours as $key => $tour): ?>
                    <div class="tour-card">
                        <div class="tour-image">
                            <img src="assets/images/tours/<?php echo $tour['image']; ?>" alt="<?php echo $tour['name']; ?>">
                        </div>
                        <div class="tour-info">
                            <h3><?php echo $tour['name']; ?></h3>
                            <p><?php echo $tour['description']; ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="view-all">
                <a href="tours.php" class="btn-view-all">View All Tours</a>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <div class="section-header">
                <h2>Our Services</h2>
                <p>Comprehensive travel solutions tailored to your unique needs</p>
            </div>
            
            <div class="services-grid">
                <?php foreach ($services as $service): ?>
                    <div class="service-card">
                        <div class="service-icon"><?php echo $service['icon']; ?></div>
                        <h3><?php echo $service['title']; ?></h3>
                        <p><?php echo $service['description']; ?></p>
                        <a href="services.php" class="service-link">Learn More</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <h2>Who We Are</h2>
                    <p>Snowy Spring Global Travels and Tours (SSG Travels) is a privately owned travel management company headquartered in Ibadan, Nigeria. The vision for SSG Travels was conceived in 2017 by our CEO, Oluwaseun Abioye—a seasoned travel professional with years of experience working alongside global leaders in the travel industry.</p>
                    
                    <p>Officially launched in May 2020, SSG Travels was founded with a commitment to delivering quality, reliable, and customer-centered travel solutions. Our mission is to make every journey seamless, memorable, and tailored to meet the unique needs of our clients.</p>
                    
                    <a href="about.php" class="btn-learn-more">Get Started Today</a>
                </div>
                
                <div class="about-images">
                    <div class="office-image">
                        <img src="assets/images/happy-travelers.png" alt="Happy Travelers with SN.SP Limited">
                        <p>Happy Travelers with SN.SP Limited</p>
                    </div>
                </div>
            </div>
            
            <div class="ceo-section">
                <div class="ceo-content">
                    <div class="ceo-image">
                        <img src="assets/images/ceo-oluwaseun.jpg" alt="Oluwaseun Abioye, CEO of SSG Travels">
                    </div>
                    <div class="ceo-info">
                        <h3>Oluwaseun Abioye</h3>
                        <p class="ceo-title">CEO, SSG Travels</p>
                        <h4>Leadership Excellence</h4>
                        <p>Under the visionary leadership of Oluwaseun Abioye, SSG Travels has grown from a concept to a trusted name in the Nigerian travel industry. With extensive experience in travel management and a deep understanding of customer needs, our CEO ensures that every client receives world-class service.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
