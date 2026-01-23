🛑Google OAuth Client ID and Secret are not added but it work🛑

L# LuxeAura Cosmetics - E-commerce Platform

A comprehensive e-commerce solution tailored for the cosmetic industry. This project features a full-featured customer-facing website, a robust admin dashboard for platform management, and a dedicated supplier portal.

## 🚀 Key Features

### 🛍️ Customer Website (`/website`)
- **Product Browsing**: Shop by brand, concern (Skin, Hair, Body), or category.
- **User Accounts**: Sign up, sign in, and manage user profiles.
- **Shopping Cart & Checkout**: Seamless add-to-cart functionality and secure checkout process.
- **Promotions**: View featured products and special discount items.
- **Content**: Latest news, beauty trends, and customer testimonials.
- **Newsletter**: Subscription functionality for updates.

### ⚙️ Admin Dashboard (`/admin`)
- **Product Management**: Add, edit, and delete products.
- **Category & Brand Management**: Organize products into brands and concerns.
- **Order Management**: View and process customer orders.
- **User Management**: Oversee customer accounts.
- **Reports**: View sales reports and platform analytics.

### 📦 Supplier Portal (`/supplier`)
- **Inventory Management**: Suppliers can manage their own product listings.
- **Order Fulfillment**: Track products sold and required fulfillment.
- **Dashboard**: Overview of supplier-specific performance.

## 🛠️ Technology Stack

- **Backend**: PHP (Native/Procedural)
- **Frontend**: HTML5, CSS3, JavaScript
- **Database**: MySQL
- **Dependencies**: Managed via Composer (e.g., PHPMailer)

## 🔧 Installation & Setup

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/yourusername/LuxeAura-Cosmetics.git
    cd LuxeAura-Cosmetics
    ```

2.  **Set up a Local Server**
    *   This project requires a PHP environment with a MySQL database.
    *   Recommended tools: [XAMPP](https://www.apachefriends.org/), [WAMP](https://www.wampserver.com/), or [MAMP](https://www.mamp.info/).
    *   Move the project folder into your server's root directory (e.g., `htdocs` for XAMPP, `www` for WAMP).

3.  **Database Configuration**
    *   Start your MySQL server.
    *   Open phpMyAdmin (usually `http://localhost/phpmyadmin`).
    *   Create a new database (e.g., `cosmetic_db`).
    *   Import the `web.sql` file located in the root of the project to initialize the database schema and data.

4.  **Connect Application to Database**
    *   Check the database connection files in each module to ensure they match your local database credentials (host, username, password, database name).
    *   Locations:
        - `cosmetic/website/connection/`
        - `cosmetic/admin/connection/`
        - `cosmetic/supplier/connection/`

5.  **Run the Application**
    *   Open your web browser.
    *   Navigate to:
        - Website: `http://localhost/cosmeticEcommerce/cosmetic/website/home/home.php` (adjust path based on your folder name)
        - Admin: `http://localhost/cosmeticEcommerce/cosmetic/admin/signinUp/signin.php`
        - Supplier: `http://localhost/cosmeticEcommerce/cosmetic/supplier/signin/signin.php`

## 📁 Project Structure

```text
cosmeticEcommerce/
├── cosmetic/
│   ├── admin/      # Admin portal code
│   ├── supplier/   # Supplier portal code
│   └── website/    # Customer facing website code
├── web.sql         # Database import file
└── README.md       # Project documentation
```







