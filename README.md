# 🛍️ Devora Shop

> **A Modern, Full-Featured E-Commerce Platform** built with cutting-edge web technologies to deliver an exceptional shopping experience

---

## 🌟 Overview

Devora Shop is a complete, production-ready e-commerce solution designed to showcase professional development practices. It combines a powerful Laravel backend with an intuitive Vue.js frontend, providing customers with a seamless shopping journey while maintaining clean, maintainable code architecture.

---

## ✨ Implemented Features

### 👥 **Authentication & User Management**
- ✅ **OTP Authentication**: Generate and verify one-time passwords via email
- ✅ **Password-Based Login**: Traditional email/mobile + password authentication
- ✅ **Password Recovery**: Forgot password and secure reset functionality with tokenized links
- ✅ **Rate Limiting**: Protection against brute force attacks (OTP attempts, password attempts)
- ✅ **Session Management**: Secure session handling with regeneration on login/logout
- ✅ **Activity Logging**: All authentication activities logged to SiteLog for security auditing
- ✅ **User Accounts**: Create accounts via OTP (automatic on first successful verification)

### 🛒 **Shopping Features**
- ✅ **Product Browsing**: Browse all active products
- ✅ **Product Details**: View product information with multiple images, variants, brand info, and categories
- ✅ **Product Variants**: Support for product variants (colors, sizes) with individual pricing
- ✅ **Product Gallery**: Multiple images per product
- ✅ **Product Filtering**: Filter by brand, price range, stock availability
- ✅ **Product Sorting**: Sort by newest, price (high-low, low-high), top sellers
- ✅ **Special Sections**:
  - Special Sale products
  - Featured "Wonders" 
  - Amazing offers (70%+ discount)
  - Scarce stocks (≤10 items)
  - Gaming category products
- ✅ **Global Search**: Search products by title
- ✅ **Related Products**: View related products from same category
- ✅ **Product Comments**: Users can leave reviews and ratings on products
- ✅ **Comment Threading**: Reply to product comments (parent-child comments)
- ✅ **Comment Moderation**: Admin approval system for comments
- ✅ **Recommendation Flag**: Users can mark products as recommended

### 🛒 **Shopping Cart**
- ✅ **Add to Cart**: Add products with variants and quantities
- ✅ **Cart Persistence**: Cart saved in database per user
- ✅ **Cart Merging**: Merge guest cart items when user logs in
- ✅ **Update Quantities**: Change item quantities with stock validation
- ✅ **Delete Items**: Remove individual items from cart
- ✅ **Clear Cart**: Empty entire cart at once
- ✅ **Stock Validation**: Prevent adding more items than available stock
- ✅ **Cart API**: Get cart data via API endpoint

### 📦 **Checkout & Orders**
- ✅ **Multi-Step Checkout**: Structured checkout flow (cart → shipping → payment)
- ✅ **Shipping Addresses**: Users can save and manage multiple shipping addresses
- ✅ **Address Management**: Full CRUD for shipping addresses with validation
- ✅ **Address Selection**: Choose delivery address during checkout
- ✅ **Order Creation**: Create orders with all items and pricing calculations
- ✅ **Shipping Cost**: Automatic shipping fee calculation (free over 5,000,000)
- ✅ **Discount Calculation**: Apply product discounts to orders
- ✅ **Order Expiration**: Orders expire 1 hour after creation if unpaid
- ✅ **Order Items**: Track individual items in each order with prices
- ✅ **Stock Deduction**: Automatically reduce stock after successful payment

### 💳 **Payment Processing**
- ✅ **Zarinpal Integration**: Integrated with Zarinpal payment gateway
- ✅ **Payment Request**: Create payment requests with gateway
- ✅ **Payment Verification**: Verify payments via Zarinpal callback
- ✅ **Payment Status**: Track payment status (paid/unpaid)
- ✅ **Payment Reference ID**: Store transaction reference IDs
- ✅ **Order Status Updates**: Update order status after successful payment

### 👤 **User Profiles**
- ✅ **Profile Dashboard**: View account overview and recent orders
- ✅ **Edit Full Name**: Update first and last name
- ✅ **Edit Mobile**: Update phone number with validation
- ✅ **Edit National Code**: Update national ID with validation
- ✅ **Edit Password**: Change password with confirmation
- ✅ **Order History**: View all user orders with pagination
- ✅ **Order Details**: View detailed information for specific orders
- ✅ **Order Filtering**: Filter orders by status (pending, completed, cancelled)
- ✅ **Address Book**: Manage multiple shipping addresses
- ✅ **Dashboard Stats**: Display order statistics (current, completed, cancelled)

### 📝 **Blog/Posts System**
- ✅ **Post Details**: View published blog posts
- ✅ **Post Categories**: Posts organized by categories
- ✅ **Post Authors**: Display post author information
- ✅ **View Tracking**: Track number of post views (session-based)
- ✅ **Related Posts**: Show related posts from same category
- ✅ **Hot Posts**: Display most viewed posts
- ✅ **Post Publishing**: Support for published/unpublished status

### 🏪 **Product Management** (Database Structure)
- ✅ **Product Models**: Products with title, description, price, stock, discount
- ✅ **Product Variants**: Multiple variants per product with individual prices and stock
- ✅ **Product Images**: Multiple images per product
- ✅ **Product Categories**: Assign products to multiple categories
- ✅ **Product Brands**: Link products to brands
- ✅ **Product Flags**: Track active, special, featured, gaming status
- ✅ **Stock Management**: Track stock at product and variant level
- ✅ **Pricing**: Base price + variant pricing with discount percentage

### 📊 **Admin Features** (Backend Structure Ready)
- ✅ **Admin Model**: Admin user model exists with relationships
- ✅ **Settings Model**: System settings storage
- ✅ **SiteLog Model**: Comprehensive activity logging
- ✅ **Notifications Model**: Notification system structure

---

## 🏗️ Technical Stack

### **Backend**
- **Framework**: Laravel 12
- **Language**: PHP 8.2+
- **Database**: MySQL/SQLite with Eloquent ORM
- **Authentication**: Session-based (Laravel Guard)
- **Authorization**: Built-in middleware & auth checks
- **Mail**: Queued email with OtpMail class
- **API**: RESTful endpoints with JSON responses
- **Payment Gateway**: Zarinpal integration via HTTP

### **Frontend**
- **Framework**: Vue 3 (Composition API)
- **Routing**: Inertia.js (server-side routing via Vue)
- **State Management**: Pinia
- **Styling**: Tailwind CSS
- **Build Tool**: Vite
- **UI Components**: Headless UI, Flowbite
- **Utilities**: Swiper (carousels), Vue Sonner (toasts)

### **Core Libraries**
- **@inertiajs/vue3**: Server-driven component rendering
- **laravel-vite-plugin**: Vite integration for Laravel
- **axios**: HTTP requests
- **pinia**: State management
- **moment-jalaali**: Persian calendar support
- **@headlessui/vue**: Unstyled accessible components

---

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController        ✅ Authentication (OTP, Password, Recovery)
│   │   ├── ProductController     ✅ Products, Shop, Search, Comments
│   │   ├── CartController        ✅ Cart, Checkout, Orders, Payment
│   │   ├── ProfileController     ✅ User profiles, Orders, Addresses
│   │   ├── HomeController        ✅ Homepage, Featured sections, Search
│   │   ├── PostController        ✅ Blog posts & articles
│   │   └── Controller            ✅ Base controller
│   └── Middleware/               ← Request middleware
│
├── Models/                       ✅ 20+ Eloquent Models
│   ├── User                      ✅ Customer accounts
│   ├── Cart, CartItem            ✅ Shopping cart
│   ├── Order, OrderItem          ✅ Orders & items
│   ├── Product, ProductVariant   ✅ Products & variants
│   ├── ProductImage, Category    ✅ Product media & organization
│   ├── Brand                     ✅ Product brands
│   ├── Post, PostCategory        ✅ Blog & content
│   ├── Comment                   ✅ Product reviews
│   ├── ShippingAddress           ✅ Delivery addresses
│   ├── Payment                   ✅ Payment records
│   ├── Admin                     ✅ Admin users
│   ├── Setting                   ✅ Site settings
│   ├── Notification              ✅ Notification system
│   ├── SiteLog                   ✅ Activity logging
│   ├── StaticPage                ✅ Custom pages
│   └── And more...
│
├── Mail/
│   └── OtpMail                   ✅ OTP email templates
│
├── Helpers/
│   └── helpers.php               ✅ Utility functions

resources/
├── js/
│   ├── Pages/                    Vue page components
│   ├── Components/               Reusable components
│   ├── Layouts/                  Layout templates
│   ├── stores/                   Pinia stores
│   ├── Scripts/                  Frontend utilities
│   ├── app.js                    Vue initialization
│   └── bootstrap.js              Bootstrap setup
│
└── css/                          Tailwind & global styles

routes/
├── web.php                       ✅ All application routes
└── console.php                   CLI commands

config/                           Configuration files
database/                         Migrations & seeders
```

---

## 🎯 How It Works

### **Authentication Flow**
```
User visits /auth 
  → Choose: OTP or Password
    → OTP: Submit email/mobile → Verify code → Create account or login
    → Password: Submit email/mobile → Enter password → Login
  → Redirect to home or intended page
```

### **Shopping Flow**
```
Browse Products → View Details → Add to Cart → 
Review Cart → Checkout → Select Address → 
Payment → Zarinpal Gateway → Verify → Success/Failed
```

### **Payment Integration**
```
Order Created → Generate Zarinpal Request → Redirect to Gateway →
User Pays → Zarinpal Callback → Verify Payment → 
Update Order Status → Deduct Stock
```

---

## 📊 Database Architecture

### **Core Entities**
- **Users**: 20+ fields including auth, profile, addresses
- **Products**: Price, stock, discounts, images, variants, categories
- **Orders**: Complete order lifecycle with items and payments
- **Addresses**: Shipping addresses with validation data
- **Comments**: Hierarchical comment system for products
- **Posts**: Blog posts with categories and view tracking

### **Key Relationships**
- User ↔ Orders (one-to-many)
- User ↔ Addresses (one-to-many)
- Product ↔ Variants (one-to-many)
- Product ↔ Images (one-to-many)
- Product ↔ Categories (many-to-many)
- Order ↔ OrderItems (one-to-many)
- Post ↔ Categories (many-to-many)
- Comment ↔ Replies (self-referential hierarchy)

---

## 🔒 Security Features

✅ **Rate Limiting**: Prevent brute force attacks (OTP, password attempts)  
✅ **Session Management**: Secure session regeneration on auth events  
✅ **Password Hashing**: Laravel bcrypt hashing for passwords  
✅ **OTP Security**: Hash-based OTP verification, 180-second expiration  
✅ **Validation**: Comprehensive input validation on all endpoints  
✅ **Stock Checks**: Prevent overselling with quantity validation  
✅ **Activity Logging**: Track user actions for security audit  
✅ **Admin Model**: Admin authentication system structure  

---

## 🚀 Development Scripts

```bash
# Setup project
composer run setup

# Development mode
composer run dev

# Run tests
composer run test

# Build for production
npm run build
```

---

## 📈 Code Quality

- ✅ **Clean Architecture**: MVC pattern with clear separation
- ✅ **Eloquent ORM**: Type-safe model interactions
- ✅ **Inertia.js**: Seamless Vue-Laravel integration
- ✅ **Validation**: Built-in Laravel validation on all forms
- ✅ **Error Handling**: Comprehensive error responses
- ✅ **API Responses**: Structured JSON responses

---

## 🎨 User Experience

- 📱 **Responsive Design**: Mobile-first approach with Tailwind CSS
- ⚡ **Fast Performance**: Vite-powered builds and asset optimization
- 🔔 **Toast Notifications**: Real-time user feedback with Vue Sonner
- 🌐 **Persian Support**: Jalaali calendar support for dates
- ♿ **Accessible**: Built with accessibility in mind

---

<div align="center">

### 🌟 A Production-Ready E-Commerce Solution

*Built with modern technologies and professional development practices*

[Visit Repository](https://github.com/Devora28/devora-shop)

**Laravel 12 • Vue 3 • Tailwind CSS • Zarinpal Payment**

</div>

---

> **Note**: This README reflects only the features that are fully implemented and tested in the actual codebase. No claims are made about features not present in the code.
