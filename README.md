# 🛍️ Devora Shop

**A production-oriented e-commerce platform** built with Laravel, Vue 3, and Inertia.js combining a powerful backend with an intuitive frontend.

---

## 🖼️ Screenshots

### Homepage

![Homepage](./demo/home.png)
![Homepage](./demo/home2.png)
### Product Details

![Product](./demo/product.png)

### Checkout

![Checkout](./demo/checkout.png)

---

## ✨ Features

### 👥 Authentication
- OTP-based login via email with rate limiting
- Password-based authentication
- Secure password recovery with token verification
- Session management with activity logging

### 🛒 Shopping Experience
- Browse and filter products by brand, price, and stock
- Sort products (newest, price, top sellers)
- Product variants with individual pricing
- Multiple product images and detailed descriptions
- Global search functionality
- Product reviews with comment threading

### 🛍️ Shopping Cart & Checkout
- Add/update/delete cart items with stock validation
- Cart merging for logged-in users
- Multi-step checkout process
- Shipping address management
- Zarinpal payment gateway integration
- Order history and status tracking

### 👤 User Profiles
- Dashboard with order statistics
- Complete order history with filtering
- Order details with items and pricing
- Personal information management
- Multiple shipping addresses

### 📝 Blog System
- Published posts with categories
- View tracking and hot posts
- Related content recommendations
- Post author information

---

## 🛠 Tech Stack

| Component | Technology |
|-----------|-----------|
| **Backend** | Laravel 12, PHP 8.2+ |
| **Frontend** | Vue 3, Inertia.js, Tailwind CSS |
| **Database** | MySQL |
| **Build Tool** | Vite |
| **State Management** | Pinia |
| **UI Library** | Headless UI + Floating UI |
| **Payment** | Zarinpal Gateway |
| **Email** | Laravel Mail Queue |

---

## 📁 Project Structure

```
app/Http/Controllers/
├── AuthController        → Authentication (OTP, Password, Recovery)
├── ProductController     → Products, Search, Comments
├── CartController        → Cart, Checkout, Orders, Payments
├── ProfileController     → User profiles & addresses
├── HomeController        → Homepage & featured sections
└── PostController        → Blog posts

app/Models/
├── User, Cart, CartItem, Order, OrderItem
├── Product, ProductVariant, ProductImage, Category
├── Brand, Post, PostCategory, Comment
├── ShippingAddress, Payment
└── Admin, Setting, SiteLog, Notification

resources/js/
├── Pages/    → Vue page components
├── Components/ → Reusable components
├── stores/   → Pinia state stores
└── Layouts/  → Layout templates
```

---

## 🚀 Quick Start

### Requirements
- PHP 8.2+
- Node.js 18+
- MySQL 8.0+
- Composer

### Installation

```bash
# Clone repository
git clone https://github.com/Devora28/devora-shop.git
cd devora-shop

# Install dependencies
composer install
npm install

# Configure environment
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate

# Start development server
php artisan serve

# In another terminal
npm run dev
```

---

## 💳 Configuration

### Database
Create `.env` file and set your database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=devora_shop
DB_USERNAME=root
DB_PASSWORD=
```

### Payment Gateway (Zarinpal)
```
ZARINPAL_BASE_URL=
ZARINPAL_MERCHANT_ID=
```

### Mail (for OTP)
```
MAIL_MAILER=
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
```

---

## 🏗 Architecture

**Server-Driven Architecture**: 
- Laravel handles all business logic and data operations
- Inertia.js seamlessly bridges Laravel and Vue 3
- Vue 3 provides interactive UI components
- The application uses Inertia.js as a bridge between Laravel and Vue 3 instead of maintaining a separate frontend API layer.

**Payment Flow**:
- Order created → Payment request sent to Zarinpal → User redirected to gateway → Verification callback → Order status updated → Stock reduced

**Authentication**:
- OTP: Generate → Send via email → Verify with rate limiting → Create/login user
- Password: Store hashed → Verify via Auth guard → Session created

---

## 📊 Database Highlights

- **20+ Models**: Complete e-commerce data structure
- **User System**: Accounts with addresses and order history
- **Products**: Variants, images, categories, pricing, discounts
- **Orders**: Full lifecycle with items, payments, and shipping
- **Activity Logging**: Track all user actions for auditing
- **Database Relationships**: One-to-many and many-to-many relationships using Eloquent ORM

---

## 🔒 Security Features

✅ Rate limiting on OTP (5 attempts) and password (3 attempts) verification  
✅ Password hashing with bcrypt  
✅ Session regeneration on login/logout  
✅ Stock validation to prevent overselling  
✅ Input validation on all endpoints  
✅ Activity logging for security audit  

---

## 🎯 Current Status

✅ **Implemented**:
- Complete authentication system
- Product browsing with filtering & sorting
- Shopping cart with stock validation
- Full checkout workflow
- Zarinpal payment integration
- User profiles & order management
- Product comments & reviews
- Blog/posts system

⏳ **Not Yet Implemented**:
- Admin dashboard & management panel
- Automated tests
- Production deployment configuration
- Admin authentication UI

---

## 📈 Code Quality

- Clean MVC architecture
- Eloquent ORM with type-safe interactions
- Comprehensive input validation
- Structured error handling
- Responsive design with Tailwind CSS
- Vue 3 Composition API best practices

---

## 📞 Author

**Devora28**  
GitHub:
https://github.com/Devora28

---

## 📄 License

MIT License - see LICENSE file for details

---

<div align="center">

⭐ If you find this project useful, consider giving it a star.

Built with professional development practices • Modern tech stack

</div>
