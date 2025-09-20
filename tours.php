
<?php
$page_title = "Our Tours - SN.SP Limited";
include 'includes/header.php';

$destinations = [
    'canada' => [
        'name' => 'Canada',
        'subtitle' => 'A December to Remember',
        'dates' => '18th December, 2025 - 3rd January, 2026',
        'single_price' => '₦3,315,480',
        'sharing_price' => '₦1,927,980',
        'image' => 'canada.jpg',
        'special' => 'World Cup 2026 Live'
    ],
    'jordan-israel' => [
        'name' => 'Jordan & Israel',
        'subtitle' => 'Holy Pilgrimage',
        'dates' => 'Always Available',
        'single_price' => '₦3.5m',
        'sharing_price' => 'Contact for rates',
        'image' => 'jordan-israel.jpg',
        'special' => false
    ],
    'egypt' => [
        'name' => 'Egypt',
        'subtitle' => 'Your December Destination - Cairo & Sharm el-Sheikh',
        'dates' => '28th December, 2025 - 3rd January, 2026',
        'single_price' => '₦1,700,000',
        'sharing_price' => '₦1,530,000',
        'image' => 'egypt.jpg',
        'special' => false
    ],
    'italy' => [
        'name' => 'Italy',
        'subtitle' => 'Explore Italy, Embrace Life',
        'dates' => '18th December, 2025 - 27th December, 2025',
        'single_price' => '₦2,110,000',
        'sharing_price' => '₦1,310,000',
        'image' => 'italy.jpg',
        'special' => false
    ],
    'mauritius' => [
        'name' => 'Mauritius',
        'subtitle' => 'Discover Mauritius This Festive Season',
        'dates' => '28th December, 2025 - 3rd January, 2026',
        'single_price' => '₦939,000',
        'sharing_price' => '₦543,100',
        'image' => 'mauritius.jpg',
        'special' => 'Personal Travel Allowance is $1,500'
    ],
    'turkey' => [
        'name' => 'Turkey',
        'subtitle' => 'Celebrate the Season in Turkey',
        'dates' => '28th December, 2025 - 3rd January, 2026',
        'single_price' => '₦2,988,000',
        'sharing_price' => '₦1,996,000',
        'image' => 'turkey.jpg',
        'special' => false
    ]
];
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Our Tour Packages</h1>
            <p>Discover the world with our carefully curated travel experiences</p>
        </div>
    </section>

    <section class="page-content">
        <div class="container">
            <div class="tours-grid">
                <?php foreach ($destinations as $key => $destination): ?>
                    <div class="tour-card">
                        <div class="tour-image">
                            <img src="assets/images/tours/<?php echo $destination['image']; ?>" 
                                 alt="<?php echo $destination['name']; ?> Tour">
                            <?php if ($destination['special']): ?>
                                <div class="special-badge"><?php echo $destination['special']; ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="tour-info">
                            <h3><?php echo $destination['name']; ?></h3>
                            <p class="tour-subtitle"><?php echo $destination['subtitle']; ?></p>
                            <p class="tour-dates"><?php echo $destination['dates']; ?></p>
                            
                            <div class="pricing">
                                <div class="price-option">
                                    <span class="price-label">Single</span>
                                    <span class="price"><?php echo $destination['single_price']; ?></span>
                                </div>
                                <div class="price-option">
                                    <span class="price-label">Sharing</span>
                                    <span class="price"><?php echo $destination['sharing_price']; ?></span>
                                </div>
                            </div>
                            
                            <div class="tour-actions">
                                <a href="tours/<?php echo $key; ?>.php" class="btn-primary">View Details</a>
                                <a href="tel:+2349015932925" class="btn-secondary">Book Now</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<style>
.tours-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
}

.tour-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
}

.tour-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.tour-image {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.tour-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.tour-card:hover .tour-image img {
    transform: scale(1.1);
}

.special-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: linear-gradient(45deg, #ff6b35, #f7931e);
    color: white;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.tour-info {
    padding: 25px;
}

.tour-info h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #2c5aa0;
    margin-bottom: 10px;
}

.tour-subtitle {
    color: #666;
    font-size: 0.95rem;
    margin-bottom: 10px;
    font-weight: 500;
}

.tour-dates {
    color: #888;
    font-size: 0.9rem;
    margin-bottom: 20px;
}

.pricing {
    display: flex;
    justify-content: space-between;
    margin-bottom: 25px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 10px;
}

.price-option {
    text-align: center;
    flex: 1;
}

.price-label {
    display: block;
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 5px;
    font-weight: 500;
}

.price {
    font-size: 1.1rem;
    font-weight: 700;
    color: #2c5aa0;
}

.tour-actions {
    display: flex;
    gap: 10px;
}

.btn-primary {
    flex: 1;
    background: linear-gradient(45deg, #2c5aa0, #1e3d6b);
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 8px;
    text-align: center;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(44, 90, 160, 0.3);
}

.btn-secondary {
    flex: 1;
    background: linear-gradient(45deg, #ff6b35, #f7931e);
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 8px;
    text-align: center;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.3);
}
</style>

<?php include 'includes/footer.php'; ?>
