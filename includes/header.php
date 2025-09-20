
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'SN.SP Limited - Your Trusted Travel Partner'; ?></title>
    <?php $base = (strpos($_SERVER['PHP_SELF'], '/tours/') !== false) ? '../' : ''; ?>
    <link rel="stylesheet" href="<?php echo $base; ?>css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="<?php echo $base; ?>js/airports.js"></script>
</head>
<body>
    <header class="main-header">
        <nav class="navbar">
            <div class="container">
                <div class="nav-brand">
                    <img src="<?php echo $base; ?>assets/images/logo.png" alt="SN.SP Limited" class="logo">
                    <span class="brand-text">SN.SP Limited</span>
                </div>
                <ul class="nav-menu">
                    <li><a href="<?php echo $base; ?>index.php">Home</a></li>
                    <li><a href="<?php echo $base; ?>services.php">Services</a></li>
                    <li><a href="<?php echo $base; ?>tours.php">Tours</a></li>
                    <li><a href="<?php echo $base; ?>blog.php">Blog</a></li>
                    <li><a href="<?php echo $base; ?>about.php">About</a></li>
                    <li><a href="<?php echo $base; ?>contact.php">Contact</a></li>
                    <li><a href="<?php echo $base; ?>index.php#quote" class="nav-cta">Get a Quote</a></li>
                </ul>
                <div class="mobile-menu-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </nav>
    </header>
