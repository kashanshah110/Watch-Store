<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Luxury Watch Store - Premium Timepieces for Every Style">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Luxury Watch Store</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Inter:wght@300;400;500;600&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    
    <?php if(isset($extra_css)): ?>
        <link rel="stylesheet" href="<?php echo $extra_css; ?>">
    <?php endif; ?>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-content">
                <div class="top-bar-left">
                    <span><i class="fas fa-phone"></i> +92-300-1234567</span>
                    <span><i class="fas fa-envelope"></i> info@luxurywatch.pk</span>
                </div>
                <div class="top-bar-right">
                    <a href="contact.php"><i class="fas fa-headset"></i> Support</a>
                    <?php if(is_logged_in()): ?>
                        <a href="user-dashboard.php"><i class="fas fa-user"></i> My Account</a>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    <?php else: ?>
                        <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                        <a href="register.php"><i class="fas fa-user-plus"></i> Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="navbar-content">
                <!-- Logo -->
                <a href="index.php" class="logo">
                    <i class="fas fa-clock"></i>
                    <span>LUXURY</span>
                    <span class="logo-gold">WATCH</span>
                </a>

                <!-- Mobile Menu Toggle -->
                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    <i class="fas fa-bars"></i>
                </button>

                <!-- Navigation Links -->
                <ul class="nav-links" id="navLinks">
                    <li><a href="index.php" class="nav-link active">Home</a></li>
                    <li><a href="shop.php" class="nav-link">Shop</a></li>
                    <li><a href="about.php" class="nav-link">About</a></li>
                    <li><a href="contact.php" class="nav-link">Contact</a></li>
                </ul>

                <!-- Nav Icons -->
                <div class="nav-icons">
                    <button class="nav-icon search-toggle" id="searchToggle">
                        <i class="fas fa-search"></i>
                    </button>
                    <a href="wishlist.php" class="nav-icon">
                        <i class="fas fa-heart"></i>
                        <?php if(is_logged_in()): ?>
                            <span class="badge" id="wishlistCount">0</span>
                        <?php endif; ?>
                    </a>
                    <a href="cart.php" class="nav-icon">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="badge" id="cartCount">0</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Search Bar -->
    <div class="search-overlay" id="searchOverlay">
        <div class="container">
            <div class="search-content">
                <form action="shop.php" method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search for watches..." class="search-input" id="searchInput">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
                <button class="search-close" id="searchClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
