
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $from = $_POST['from'] ?? '';
    $to = $_POST['to'] ?? '';
    $departure = $_POST['departure'] ?? '';
    $return_date = $_POST['return'] ?? '';
    $passengers = $_POST['passengers'] ?? '';
    $class = $_POST['class'] ?? '';
    $special = $_POST['special'] ?? '';
    
    // Simple validation
    if (empty($fullname) || empty($email) || empty($phone) || empty($from) || empty($to) || empty($departure)) {
        $message = "Please fill in all required fields.";
        $status = "error";
    } else {
        // Here you would typically save to database or send email
        $message = "Thank you! We'll contact you within 24 hours with personalized flight options.";
        $status = "success";
        
        // Log the booking request (you can enhance this)
        $booking_data = [
            'name' => $fullname,
            'email' => $email,
            'phone' => $phone,
            'route' => $from . ' to ' . $to,
            'departure' => $departure,
            'return' => $return_date,
            'passengers' => $passengers,
            'class' => $class,
            'special_requests' => $special,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        file_put_contents('bookings.log', json_encode($booking_data) . "\n", FILE_APPEND | LOCK_EX);
    }
} else {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Status - SN.SP Limited</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="booking-status">
            <h1><?php echo $status === 'success' ? 'Booking Request Received!' : 'Booking Error'; ?></h1>
            <p><?php echo $message; ?></p>
            <a href="index.php" class="btn-primary">Return to Home</a>
        </div>
    </div>
    
    <style>
    .booking-status {
        text-align: center;
        padding: 60px 20px;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .booking-status h1 {
        color: <?php echo $status === 'success' ? '#28a745' : '#dc3545'; ?>;
        margin-bottom: 20px;
    }
    
    .booking-status p {
        font-size: 1.1rem;
        margin-bottom: 30px;
        color: #666;
    }
    </style>
</body>
</html>
