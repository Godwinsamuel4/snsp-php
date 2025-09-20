
<?php
$page_title = "Contact Us - SN.SP Limited";
include 'includes/header.php';
?>

<main>
    <section class="page-header">
        <div class="container">
            <h1>Contact Us</h1>
            <p>Get in touch with our travel experts</p>
        </div>
    </section>

    <section class="page-content">
        <div class="container">
            <div class="contact-layout">
                <div class="contact-form-section">
                    <h2>Send us a Message</h2>
                    <form class="contact-form" action="process-contact.php" method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                            <div class="form-group">
                                <label for="subject">Subject</label>
                                <select id="subject" name="subject" required>
                                    <option value="">Select a subject</option>
                                    <option value="flight-booking">Flight Booking</option>
                                    <option value="tour-inquiry">Tour Inquiry</option>
                                    <option value="visa-assistance">Visa Assistance</option>
                                    <option value="general-inquiry">General Inquiry</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="5" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn-submit">Send Message</button>
                    </form>
                </div>
                
                <div class="contact-info-section">
                    <h2>Get in Touch</h2>
                    <div class="contact-details">
                        <div class="contact-card">
                            <h3>📞 Phone Numbers</h3>
                            <p>+234 901 593 2925</p>
                            <p>+234 807 040 9733</p>
                            <p>+234 805 092 2468</p>
                        </div>
                        
                        <div class="contact-card">
                            <h3>📧 Email</h3>
                            <p>info@ssgtravels.com</p>
                            <p>bookings@ssgtravels.com</p>
                        </div>
                        
                        <div class="contact-card">
                            <h3>🌐 Website</h3>
                            <p>www.ssgtravels.com</p>
                        </div>
                        
                        <div class="contact-card">
                            <h3>📍 Office Location</h3>
                            <p>Ibadan, Nigeria</p>
                        </div>
                        
                        <div class="contact-card">
                            <h3>🕒 Business Hours</h3>
                            <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
                            <p>Saturday: 10:00 AM - 4:00 PM</p>
                            <p>Sunday: Closed</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.contact-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
}

.contact-form-section h2,
.contact-info-section h2 {
    color: #2c5aa0;
    margin-bottom: 30px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #2c5aa0;
}

.btn-submit {
    width: 100%;
    background: linear-gradient(45deg, #2c5aa0, #1e3d6b);
    color: white;
    padding: 15px;
    border: none;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(44, 90, 160, 0.3);
}

.contact-details {
    display: grid;
    gap: 20px;
}

.contact-card {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    border-left: 4px solid #ff6b35;
}

.contact-card h3 {
    color: #2c5aa0;
    margin-bottom: 10px;
    font-size: 1.1rem;
}

.contact-card p {
    margin-bottom: 5px;
    color: #666;
}

@media (max-width: 768px) {
    .contact-layout {
        grid-template-columns: 1fr;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
