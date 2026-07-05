# Luxury Watch Store - Professional E-commerce Website

A complete, professional luxury watch e-commerce website built with PHP, MySQL, HTML5, CSS3, and JavaScript.

## Features

### Public Website
- **Home Page**: Premium navigation, animated hero slider, featured products, categories, brands, newsletter
- **Shop Page**: Advanced filtering (category, brand, price), sorting (price, newest, rating, best selling), search functionality
- **Product Details**: Image gallery with zoom, multiple images, specifications, reviews, add to cart/wishlist, social sharing
- **Shopping Cart**: Quantity management, coupon codes, shipping estimates, tax calculation
- **Wishlist**: Save favorite watches
- **Checkout**: Complete checkout process with multiple payment methods
- **User Authentication**: Registration, login, password reset
- **Contact Page**: Contact form, Google Maps integration
- **About Page**: Company story, mission, vision, team members, achievements

### Admin Panel
- **Dashboard**: Statistics (orders, users, products, revenue), recent orders, quick actions
- **Product Management**: Add, edit, delete products with image upload
- **Order Management**: View orders, update status, order details
- **User Management**: View users, block/unblock, delete users

## Tech Stack

### Frontend
- HTML5
- CSS3 (Custom CSS with CSS Variables)
- JavaScript (ES6)
- Font Awesome Icons
- Google Fonts (Poppins, Inter, Montserrat)

### Backend
- PHP 7.4+
- MySQL 5.7+

### Development
- XAMPP (or any PHP/MySQL server)
- VS Code (or any code editor)

## Installation

### Prerequisites
- XAMPP (or WAMP/MAMP)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Modern web browser

### Setup Instructions

1. **Clone/Download the Project**
   - Place the `watchstore` folder in your XAMPP htdocs directory
   - Path: `C:\xampp\htdocs\watchstore\`

2. **Database Setup**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `watchstore`
   - Import the SQL file: `database/watchstore.sql`
   - Default admin credentials:
     - Username: `admin`
     - Password: `admin123`

3. **Configure Database Connection**
   - Open `includes/config.php`
   - Update database credentials if needed:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'watchstore');
     ```

4. **Set Up File Permissions**
   - Ensure the following folders have write permissions:
     - `uploads/products/`
     - `images/`

5. **Start XAMPP**
   - Start Apache server
   - Start MySQL server

6. **Access the Website**
   - Open your browser and go to: `http://localhost/watches/`
   - Admin panel: `http://localhost/watches/admin/`

## Folder Structure

```
watchstore/
│
├── index.php                  # Home page
├── about.php                  # About page
├── shop.php                   # Shop page
├── product.php                # Product details page
├── cart.php                   # Shopping cart
├── wishlist.php               # Wishlist page
├── checkout.php               # Checkout page
├── contact.php                # Contact page
├── login.php                  # User login
├── register.php               # User registration
├── logout.php                 # User logout
├── order-success.php          # Order confirmation
│
├── admin/                     # Admin panel
│   ├── login.php             # Admin login
│   ├── dashboard.php         # Admin dashboard
│   ├── products.php          # Product management
│   ├── orders.php            # Order management
│   ├── users.php             # User management
│   └── logout.php            # Admin logout
│
├── css/                       # Stylesheets
│   ├── style.css             # Main styles
│   └── responsive.css        # Responsive styles
│
├── js/                        # JavaScript files
│   └── script.js             # Main JavaScript
│
├── includes/                  # PHP includes
│   ├── header.php            # Site header
│   ├── footer.php            # Site footer
│   ├── config.php            # Database configuration
│   └── functions.php         # Helper functions
│
├── api/                       # API endpoints
│   ├── add-to-cart.php       # Add to cart
│   ├── cart-count.php        # Cart count
│   ├── update-cart-quantity.php
│   ├── remove-from-cart.php
│   ├── add-to-wishlist.php
│   ├── wishlist-count.php
│   └── remove-from-wishlist.php
│
├── database/                  # Database
│   └── watchstore.sql        # SQL schema
│
├── uploads/                   # User uploads
│   └── products/             # Product images
│
├── images/                    # Static images
│   ├── hero/                 # Hero slider images
│   ├── brands/               # Brand logos
│   ├── watches/              # Product placeholder images
│   ├── icons/                # Custom icons
│   └── team/                 # Team member photos
│
└── assets/                    # Additional assets
    ├── fonts/                # Custom fonts
    └── videos/               # Video files
```

## Design Features

### Theme
- **Colors**: Dark (#0D0D0D) background with Gold (#D4AF37) accents
- **Typography**: Poppins (headings), Inter (body), Montserrat (buttons)
- **Style**: Luxury, Minimal, Modern, Premium, Elegant

### Animations
- Smooth scrolling
- Fade in effects
- Slide up animations
- Hover lift effects
- Product image zoom
- Card hover effects
- Navigation underline animation
- Animated counters
- Scroll reveal
- Floating hero images

### Responsive Design
- Desktop (1400px+)
- Laptop (992px - 1399px)
- Tablet (768px - 991px)
- Mobile (480px - 767px)
- Small Mobile (< 480px)

## Database Schema

### Tables
- `users` - Customer accounts
- `admin` - Administrator accounts
- `products` - Product information
- `categories` - Product categories
- `brands` - Watch brands
- `product_images` - Product images
- `cart` - Shopping cart items
- `wishlist` - User wishlist
- `orders` - Customer orders
- `order_items` - Order line items
- `payments` - Payment records
- `reviews` - Product reviews
- `contact_messages` - Contact form submissions
- `coupons` - Discount coupons
- `newsletter` - Newsletter subscribers

## Default Credentials

### Admin Account
- **Username**: admin
- **Password**: admin123
- **URL**: http://localhost/watches/admin/login.php

### Database
- **Host**: localhost
- **Username**: root
- **Password**: (empty)
- **Database**: watchstore

## Features Implemented

### ✅ Completed
- Project structure and configuration
- Database schema and setup
- Responsive navigation with header/footer
- Hero section with animated slider
- Featured products section
- Shop page with filters and sorting
- Product details page with all features
- Shopping cart functionality
- Wishlist functionality
- User authentication (login/register/logout)
- Checkout and order placement
- Contact and about pages
- Admin panel dashboard
- Admin product management
- Admin order management
- Admin user management
- Responsive design optimization

### 🔄 Future Enhancements
- Payment gateway integration (Stripe, PayPal)
- Email notifications
- Product reviews with admin approval
- Coupon/discount system
- Advanced search with filters
- Product comparison
- Order tracking
- User dashboard
- Multiple image upload for products
- Product variants (size, color)
- Social media login
- Analytics and reporting
- Multi-language support
- Currency conversion

## Browser Compatibility

- Chrome (recommended)
- Firefox
- Safari
- Edge
- Opera

## Support

For issues or questions, please refer to the code comments or contact the development team.

## License

This project is for educational purposes. Feel free to modify and use as needed.

## Credits

Built with ❤️ using PHP, MySQL, HTML5, CSS3, and JavaScript.
