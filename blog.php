
<?php
$page_title = "Travel Blog - SN.SP Limited";
include 'includes/header.php';

$blog_posts = [
    [
        'title' => 'Top 10 Destinations for 2025',
        'excerpt' => 'Discover the most exciting travel destinations to visit in 2025, from hidden gems to popular hotspots.',
        'date' => 'January 15, 2025',
        'image' => 'blog-destinations.jpg'
    ],
    [
        'title' => 'Travel Tips for First-Time International Travelers',
        'excerpt' => 'Essential advice for those embarking on their first international journey, including visa requirements and packing tips.',
        'date' => 'January 10, 2025',
        'image' => 'blog-tips.jpg'
    ],
    [
        'title' => 'Experience the Magic of African Tourism',
        'excerpt' => 'Explore the diverse cultures, stunning landscapes, and incredible wildlife that Africa has to offer.',
        'date' => 'January 5, 2025',
        'image' => 'blog-africa.jpg'
    ]
];
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Travel Blog</h1>
            <p>Inspiration and insights for your next adventure</p>
        </div>
    </section>

    <section class="page-content">
        <div class="container">
            <div class="blog-grid">
                <?php foreach ($blog_posts as $post): ?>
                    <article class="blog-post">
                        <div class="post-image">
                            <img src="assets/images/<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>">
                        </div>
                        <div class="post-content">
                            <div class="post-date"><?php echo $post['date']; ?></div>
                            <h2><?php echo $post['title']; ?></h2>
                            <p><?php echo $post['excerpt']; ?></p>
                            <a href="#" class="read-more">Read More</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            
            <div class="blog-cta">
                <h2>Stay Updated</h2>
                <p>Subscribe to our newsletter for the latest travel tips and destination guides.</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Enter your email address" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>
    </section>
</main>

<style>
.blog-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 60px;
}

.blog-post {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.blog-post:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.post-image {
    height: 200px;
    overflow: hidden;
}

.post-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.blog-post:hover .post-image img {
    transform: scale(1.1);
}

.post-content {
    padding: 25px;
}

.post-date {
    color: #ff6b35;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 10px;
}

.post-content h2 {
    color: #2c5aa0;
    margin-bottom: 15px;
    font-size: 1.3rem;
}

.post-content p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 20px;
}

.read-more {
    color: #ff6b35;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.read-more:hover {
    color: #f7931e;
}

.blog-cta {
    text-align: center;
    background: #f8f9fa;
    padding: 40px;
    border-radius: 15px;
}

.blog-cta h2 {
    color: #2c5aa0;
    margin-bottom: 15px;
}

.blog-cta p {
    margin-bottom: 25px;
    color: #666;
}

.newsletter-form {
    display: flex;
    max-width: 400px;
    margin: 0 auto;
    gap: 10px;
}

.newsletter-form input {
    flex: 1;
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 1rem;
}

.newsletter-form button {
    background: linear-gradient(45deg, #ff6b35, #f7931e);
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.newsletter-form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 53, 0.3);
}

@media (max-width: 768px) {
    .newsletter-form {
        flex-direction: column;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
