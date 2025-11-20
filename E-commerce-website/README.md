# E-Commerce Website using PHP CodeIgniter 4

A fully functional e-commerce platform built with PHP CodeIgniter 4 framework featuring a dynamic admin panel and modern frontend UI.

## Features

### Frontend
- Dynamic homepage with rotating banners and featured products
- Product listing with category filtering
- Product detail page with reviews
- Shopping cart with AJAX functionality
- Wishlist management
- Secure checkout process
- User authentication (login/register)
- Order history and tracking
- Responsive design (mobile-friendly)

### Admin Panel
- Secure admin login with session authentication
- Dashboard with key metrics (orders, products, users, revenue)
- Product management (CRUD operations)
- Category management
- Banner management
- Order management with status updates
- Customer management
- Sales reports

### Technical Features
- MVC architecture
- CSRF protection
- Form validation
- Session management
- Role-based access control
- Responsive Bootstrap 5 UI
- AJAX for dynamic interactions
- MySQL database with proper relationships
- SEO-friendly URLs

## Requirements

- PHP 8.0 or higher
- MySQL 5.7 or higher
- Composer
- Apache/Nginx web server

## Installation

### 1. Clone or Download the Project
\`\`\`bash
git clone <repository-url>
cd ecommerce
\`\`\`

### 2. Install Dependencies
\`\`\`bash
composer install
\`\`\`

### 3. Setup Database
- Create a new MySQL database named `ecommerce`
- Import the `ecommerce.sql` file:
\`\`\`bash
mysql -u root -p ecommerce < ecommerce.sql
\`\`\`

### 4. Configure Environment
- Copy `.env.example` to `.env`
- Update database credentials in `.env`:
\`\`\`
database.default.hostname = localhost
database.default.database = ecommerce
database.default.username = root
database.default.password = 
\`\`\`

### 5. Run the Application
\`\`\`bash
php spark serve
\`\`\`

Visit `http://localhost:8080` in your browser.

## Default Credentials

### Admin Login
- Email: `admin@ecommerce.com`
- Password: `password` (default password hash)

### Sample User
- Email: `user@ecommerce.com`
- Password: `password`

## Project Structure

\`\`\`
ecommerce/
├── app/
│   ├── Config/          # Configuration files
│   ├── Controllers/     # Application controllers
│   │   ├── Admin/       # Admin controllers
│   │   └── Frontend/    # Frontend controllers
│   ├── Filters/         # Authentication filters
│   ├── Models/          # Database models
│   └── Views/           # View templates
│       ├── admin/       # Admin views
│       └── frontend/    # Frontend views
├── public/
│   ├── assets/          # CSS, JS, images
│   │   ├── admin/
│   │   └── frontend/
│   └── uploads/         # User uploads
├── writable/            # Writable directories
└── ecommerce.sql        # Database schema
\`\`\`

## Database Tables

- **users** - User accounts (admin/customer)
- **categories** - Product categories
- **products** - Product listings
- **banners** - Homepage banners
- **cart** - Shopping cart items
- **wishlist** - User wishlists
- **orders** - Order information
- **order_items** - Items in each order
- **reviews** - Product reviews

## Routes

### Frontend Routes
- `/` - Homepage
- `/products` - Product listing
- `/product/{id}` - Product details
- `/search` - Product search
- `/auth/login` - User login
- `/auth/register` - User registration
- `/cart` - Shopping cart
- `/wishlist` - Wishlist
- `/checkout` - Checkout process
- `/account/profile` - User profile
- `/account/orders` - Order history

### Admin Routes
- `/admin` - Dashboard
- `/admin/banners` - Manage banners
- `/admin/categories` - Manage categories
- `/admin/products` - Manage products
- `/admin/orders` - Manage orders
- `/admin/customers` - Manage customers

## Security Features

- CSRF token protection on all forms
- Password hashing with bcrypt
- SQL injection prevention through prepared statements
- XSS protection
- Session-based authentication
- Role-based access control

## Future Enhancements

- Payment gateway integration (Stripe, PayPal)
- Email notifications
- PDF invoice generation
- Advanced search and filtering
- Product ratings and reviews
- Inventory management
- Discount codes and coupons
- Multi-language support
- Dark mode

## Support

For issues or questions, please create an issue in the repository.

## License

This project is open source and available under the MIT License.
