# How to Add Products - Complete Guide

## Where to Save Watch Images

### Image Storage Location
Save your watch images in this folder:
```
c:\xampp\htdocs\Watches\images\watches\
```

### Supported Image Formats
- JPG / JPEG
- PNG
- AVIF
- WEBP

### Image Naming Tips
- Use descriptive names: `rolex-submariner.jpg`
- Avoid spaces: use underscores or hyphens
- Example: `luxury-watch-black-strap.jpg`

---

## Method 1: Add Product via Admin Panel (Manual)

### Step-by-Step Instructions

1. **Login to Admin Panel**
   - Go to: `http://localhost/watches/admin/login.php`
   - Username: `admin`
   - Password: `admin123`

2. **Navigate to Products**
   - Click "Products" in the sidebar
   - Click "Add Product" button

3. **Fill in Product Details**

   **Basic Information:**
   - **Name:** POEDAGAR Luxury Men's Watch
   - **Description:** Experience the pinnacle of luxury with this exquisite POEDAGAR timepiece. Featuring a luminous dial, waterproof stainless steel construction, and a sophisticated date calendar function. This business quartz wristwatch combines elegance with precision engineering, making it the perfect accessory for the modern gentleman.

   **Pricing:**
   - **Price:** 299.99
   - **Discount Price:** 249.99 (optional)

   **Category & Brand:**
   - **Category:** Select "Luxury Watches" from dropdown
   - **Brand:** Select "POEDAGAR" from dropdown

   **Inventory:**
   - **Stock:** 50
   - **Color:** Silver/Black
   - **Strap Material:** Stainless Steel
   - **Dial Size:** 42mm
   - **Water Resistance:** 30M
   - **Warranty:** 2 Years

   **Product Flags (Checkboxes):**
   - ✓ Featured (shows on homepage)
   - ✓ New (shows "New" badge)
   - ✓ Bestseller (shows "Bestseller" badge)
   - Limited Edition (leave unchecked)

4. **Upload Image**
   - Click "Choose File" button
   - Select your watch image from your computer
   - The image will be saved to: `uploads/products/`

5. **Click "Add Product"**
   - The product will be saved to the database
   - You'll be redirected to the products list

---

## Method 2: Add Product via Script (Automatic)

### Quick Add Sample Product

1. **Run the automatic script:**
   - Open browser: `http://localhost/watches/admin/add-sample-product-direct.php`
   - This will automatically add a sample product with your existing image

2. **The script does:**
   - Creates "Luxury Watches" category (if not exists)
   - Creates "POEDAGAR" brand (if not exists)
   - Adds the product with all details
   - Links the existing image from `images/watches/` folder

---

## Example Product Data

### Product Example 1: Luxury Dress Watch
```
Name: Omega Seamaster Professional
Description: A masterpiece of Swiss engineering, featuring a ceramic bezel, helium escape valve, and Master Chronometer certification. Water-resistant to 300m with a scratch-resistant sapphire crystal.
Price: 499.99
Discount Price: 449.99
Category: Luxury Watches
Brand: Omega Style
Stock: 30
Color: Blue/Silver
Strap Material: Stainless Steel
Dial Size: 42mm
Water Resistance: 300M
Warranty: 3 Years
Featured: ✓
New: ✓
Bestseller: ✓
```

### Product Example 2: Classic Chronograph
```
Name: TAG Heuer Carrera Style Chronograph
Description: Inspired by motor racing, this chronograph features a tachymeter bezel, three sub-dials, and a date window. The automatic movement ensures precision timekeeping.
Price: 399.99
Discount Price: 349.99
Category: Luxury Watches
Brand: TAG Heuer Style
Stock: 25
Color: Black/Steel
Strap Material: Leather
Dial Size: 41mm
Water Resistance: 100M
Warranty: 2 Years
Featured: ✓
New: ✓
Bestseller: 
```

---

## Troubleshooting

### Product Not Adding?

1. **Check if categories and brands exist:**
   - Go to: `http://localhost/watches/admin/products.php`
   - If dropdowns are empty, add categories/brands first

2. **Check image upload:**
   - Ensure image is under 5MB
   - Use JPG, PNG, or AVIF format
   - Check folder permissions on `uploads/products/`

3. **Check database connection:**
   - Ensure MySQL is running in XAMPP
   - Check `includes/config.php` database credentials

---

## Important Notes

- **Image Path:** When using the script method, the image path is relative to the website root
- **Manual Upload:** When using admin panel, images are uploaded to `uploads/products/`
- **Existing Images:** Your existing image in `images/watches/` will work with the script method
- **Price Format:** Use decimal format (e.g., 299.99 not 299)
- **Stock:** Enter the number of items available
