# E-Commerce Mini - Laravel Application

## 🚀 Aplikasi E-Commerce Lengkap dengan Laravel

Aplikasi e-commerce mini yang dibangun dengan Laravel 11 dan AdminLTE, dilengkapi dengan fitur-fitur modern untuk online shop. **Tidak memerlukan Node.js atau build process yang kompleks** - semua asset frontend menggunakan CDN.

## ✨ Fitur Utama

### 🛍️ Frontend (Customer)
- **Homepage**: Produk unggulan, kategori, hero section
- **Product Catalog**: Listing produk dengan search, filter, pagination
- **Product Detail**: Galeri gambar, deskripsi, add to cart
- **Shopping Cart**: Add/remove items, update quantity dengan AJAX
- **Checkout Process**: Form billing, konfirmasi pesanan
- **User Authentication**: Register, login, profile management
- **Order History**: Riwayat pesanan dan status tracking
- **Responsive Design**: Mobile-first dengan Bootstrap 5

### 🎛️ Admin Panel (AdminLTE)
- **Dashboard**: Statistik penjualan, grafik dengan Chart.js
- **Product Management**: CRUD produk dengan upload gambar
- **Category Management**: CRUD kategori dengan status toggle
- **Order Management**: Kelola pesanan, update status, export PDF
- **User Management**: Kelola customer dan admin dengan roles
- **Reports**: Export orders, laporan penjualan

### 🔐 Authentication & Authorization
- **Multi-role System**: Admin dan Customer roles
- **Role-based Access**: Spatie Laravel Permission
- **Protected Routes**: Middleware untuk akses admin
- **Secure Sessions**: Laravel authentication

### 💰 Payment & Checkout
- **Order Processing**: Stock management, order tracking
- **Invoice Generation**: PDF invoice dengan DomPDF
- **Order Status**: Pending, Confirmed, Shipped, Delivered
- **Manual Payment**: Bank transfer simulation

### 🖼️ Image Management
- **Image Upload**: Intervention Image untuk resize otomatis
- **Multiple Images**: Gallery produk support
- **Optimized Storage**: Laravel Storage dengan public symlink
- **File Validation**: Type dan size validation

## 🛠️ Tech Stack

### Backend
- **Laravel 11**: Framework PHP terbaru
- **MySQL/SQLite**: Database (default SQLite untuk kemudahan)
- **Spatie Laravel Permission**: Role & permission management
- **Intervention Image**: Image processing dan resize
- **Barryvdh DomPDF**: PDF generation untuk invoice
- **AdminLTE**: Admin dashboard template

### Frontend (CDN-based, No Build Required)
- **Bootstrap 5**: CSS framework via CDN
- **Font Awesome 6**: Icon library via CDN
- **Chart.js**: Grafik dashboard via CDN
- **jQuery**: JavaScript library via CDN
- **Custom CSS & JS**: Inline untuk performance

## 📁 Struktur Project

```
E-commerce_mini/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/            # Admin controllers
│   │   │   ├── AdminController.php      # Dashboard & statistics
│   │   │   ├── ProductController.php    # Product CRUD
│   │   │   ├── CategoryController.php   # Category CRUD  
│   │   │   └── OrderController.php      # Order management
│   │   ├── Frontend/         # Customer controllers
│   │   │   ├── HomeController.php       # Homepage & products
│   │   │   ├── CartController.php       # Shopping cart
│   │   │   └── CheckoutController.php   # Checkout process
│   │   └── Auth/             # Authentication
│   └── Models/               # Eloquent models
│       ├── User.php          # User dengan roles
│       ├── Product.php       # Product dengan images
│       ├── Category.php      # Category dengan products
│       ├── Cart.php          # Shopping cart
│       ├── Order.php         # Orders dengan items
│       └── OrderItem.php     # Order line items
├── database/
│   ├── migrations/           # Database schemas
│   │   ├── categories.php    # Categories table
│   │   ├── products.php      # Products table
│   │   ├── carts.php         # Shopping carts
│   │   ├── orders.php        # Orders table
│   │   └── order_items.php   # Order items
│   └── seeders/             # Sample data seeders
│       ├── RolePermissionSeeder.php
│       ├── AdminUserSeeder.php
│       └── CategorySeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php       # Frontend layout
│       │   └── admin.blade.php     # Admin layout
│       ├── admin/           # Admin panel views
│       │   ├── dashboard.blade.php
│       │   ├── products/    # Product management
│       │   ├── categories/  # Category management
│       │   └── orders/      # Order management
│       ├── frontend/        # Customer interface
│       │   ├── home.blade.php
│       │   ├── products/    # Product catalog
│       │   └── cart/        # Shopping cart
│       ├── checkout/        # Checkout & invoice
│       └── auth/           # Authentication views
├── routes/
│   └── web.php              # All application routes
├── storage/
│   └── app/public/          # Uploaded images
└── public/
    ├── images/              # Product & category images
    └── storage/             # Symlinked storage
```

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.1+
- Composer
- MySQL atau gunakan SQLite (default)
- Web server (Apache/Nginx) atau gunakan `php artisan serve`

### Step 1: Clone/Download Project
```bash
# Via Git
cd /c/xampp/htdocs
git clone <repository-url> E-commerce_mini

# Atau download ZIP dan extract ke htdocs
```

### Step 2: Install Dependencies
```bash
cd E-commerce_mini
composer install
```

### Step 3: Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### Step 4: Database Configuration

**Option A: SQLite (Recommended untuk testing)**
```bash
# Database SQLite sudah dikonfigurasi secara default
# Tidak perlu setup tambahan
```

**Option B: MySQL**
```bash
# Edit .env file:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_mini
DB_USERNAME=root
DB_PASSWORD=your_password

# Buat database MySQL:
mysql -u root -p
CREATE DATABASE ecommerce_mini;
exit
```

### Step 5: Database Migration & Seeding
```bash
php artisan migrate --seed
```

### Step 6: Storage Link
```bash
php artisan storage:link
```

### Step 7: Run Application
```bash
php artisan serve
```

🎉 **Aplikasi siap!** Buka browser dan akses: `http://127.0.0.1:8000`

## 👤 Default Login Credentials

### Admin Access
- **URL**: `http://127.0.0.1:8000/admin`
- **Email**: `admin@example.com`
- **Password**: `password`

### Customer Test Account
- **Email**: `user@example.com`  
- **Password**: `password`

## 🔧 Key Features Detail

### Product Management
- ✅ CRUD operations dengan validasi lengkap
- ✅ Multiple image upload & automatic resize
- ✅ Stock management dengan qty tracking
- ✅ SEO-friendly URLs (slugs)
- ✅ Category relationships
- ✅ Featured products toggle
- ✅ Price & sale price support
- ✅ Product status (active/inactive)

### Order Management
- ✅ Complete checkout flow dengan validasi
- ✅ Order status tracking (Pending → Confirmed → Shipped → Delivered)
- ✅ Payment status management
- ✅ PDF invoice generation dengan DomPDF
- ✅ Order history untuk customer
- ✅ Admin order management dashboard
- ✅ Export functionality

### Shopping Cart
- ✅ Add to cart dengan AJAX
- ✅ Update quantity real-time
- ✅ Remove items
- ✅ Cart badge counter
- ✅ Persistent cart (database-stored)
- ✅ Guest cart support

### User Interface
- ✅ Responsive design dengan Bootstrap 5
- ✅ Modern AdminLTE 3 dashboard
- ✅ Bootstrap 5 customer interface
- ✅ Search & filter functionality
- ✅ Pagination untuk performance
- ✅ Loading states & form validation
- ✅ Flash messages & alerts
- ✅ Mobile-optimized

### Security & Performance
- ✅ CSRF protection di semua forms
- ✅ Input validation dengan Laravel Requests
- ✅ Role-based access control (Spatie Permission)
- ✅ Secure file uploads dengan type validation
- ✅ SQL injection protection (Eloquent ORM)
- ✅ Image compression & resize otomatis
- ✅ Database query optimization
- ✅ CDN assets untuk fast loading

## 📊 Database Schema

### Core Tables
```sql
users              # User accounts (admin/customer)
├── roles          # User roles (admin/customer)
├── permissions    # Granular permissions
categories         # Product categories
├── products       # Product catalog
    ├── carts      # Shopping cart items
    ├── orders     # Customer orders
        └── order_items  # Order line items
```

### Key Relationships
- User → hasMany → Orders, Carts
- Category → hasMany → Products  
- Product → belongsTo → Category
- Order → hasMany → OrderItems
- Cart → belongsTo → User, Product

## 🎨 UI Screenshots

### Frontend Features
- **Homepage**: Hero section, featured products, categories
- **Product Catalog**: Grid layout, search, pagination  
- **Product Detail**: Image gallery, add to cart, specifications
- **Shopping Cart**: Item management, quantity updates
- **Checkout**: Billing form, order summary, confirmation

### Admin Dashboard
- **Statistics**: Total products, orders, revenue charts
- **Product Management**: DataTables, bulk actions, image upload
- **Order Management**: Status updates, invoice generation
- **Category Management**: CRUD dengan image support

## 📱 Mobile Responsiveness

- ✅ Mobile-first Bootstrap 5 design
- ✅ Touch-friendly interfaces  
- ✅ Responsive navigation dengan hamburger menu
- ✅ Optimized images untuk berbagai screen sizes
- ✅ Fast loading dengan CDN assets
- ✅ Swipe gestures untuk carousel

## 🚀 No Build Process Required

**Keunggulan utama**: Tidak memerlukan Node.js, npm, atau proses build yang kompleks!

- ✅ Semua CSS/JS dari CDN (Bootstrap, Font Awesome, Chart.js)
- ✅ Custom styles inline atau di layout
- ✅ Instant deployment tanpa compilation
- ✅ Mudah di-host di shared hosting
- ✅ Tidak ada dependency frontend yang rumit

## 🔄 Ready for Production

### Security Checklist
- ✅ Environment variables untuk sensitive data
- ✅ CSRF protection enabled
- ✅ File upload validation
- ✅ SQL injection protection
- ✅ XSS protection dengan Blade escaping
- ✅ Role-based access control

### Performance Optimizations
- ✅ Database indexes pada key fields
- ✅ Eager loading untuk relationships
- ✅ Image compression otomatis
- ✅ Pagination untuk large datasets
- ✅ CDN assets untuk fast loading
- ✅ Query optimization

## 🧪 Testing

Struktur siap untuk testing:

```bash
# Run semua tests
php artisan test

# Test specific feature
php artisan test --filter ProductTest
```

Testing categories:
- ✅ Feature tests untuk user flows
- ✅ Unit tests untuk models  
- ✅ Database factories untuk seeding
- ✅ HTTP tests untuk controllers

## 📋 Troubleshooting

### Common Issues

1. **500 Error setelah install**
   ```bash
   php artisan key:generate
   php artisan config:clear
   chmod -R 775 storage bootstrap/cache
   ```

2. **Images tidak muncul**
   ```bash
   php artisan storage:link
   chmod -R 775 storage/app/public
   ```

3. **Admin tidak bisa login**
   ```bash
   php artisan db:seed --class=RolePermissionSeeder
   php artisan db:seed --class=AdminUserSeeder
   ```

4. **Database error**
   ```bash
   # Check .env database config
   php artisan migrate:fresh --seed
   ```

### Debug Mode
```env
APP_DEBUG=true
LOG_LEVEL=debug
```

## 🔧 Customization

### Menambah Payment Gateway
1. Extend `CheckoutController`
2. Add payment service provider
3. Update order status workflow
4. Add payment validation

### Menambah Product Features
1. Add migration untuk new fields
2. Update Product model
3. Modify admin forms
4. Update frontend display

### Theme Customization
1. Edit `resources/views/layouts/app.blade.php`
2. Modify CSS di inline styles
3. Update color variables
4. Customize AdminLTE theme

## 📞 Support & Documentation

- **Laravel Docs**: https://laravel.com/docs
- **AdminLTE Docs**: https://adminlte.io/docs
- **Bootstrap 5**: https://getbootstrap.com/docs/5.3
- **Spatie Permission**: https://spatie.be/docs/laravel-permission

---

## 🎯 Next Steps

Setelah instalasi berhasil:

1. ✅ Login sebagai admin di `/admin`
2. ✅ Tambahkan beberapa kategori
3. ✅ Upload beberapa produk dengan gambar
4. ✅ Test checkout flow sebagai customer
5. ✅ Explore admin dashboard features
6. ✅ Customize sesuai kebutuhan

**E-Commerce Mini** - Built with ❤️ using Laravel 11

*Siap production, mudah customize, no complicated build process!*
