# 🖨️ Vision Art Type Setting Shop
A Web-Based Printing & Communication Shop Management System

---

## 🖨️ About the Project

**Vision Art Type Setting Shop** is a full-featured, web-based management system built for a printing and communication shop. It digitizes the entire workflow of a type-setting business — from customer registration and item ordering to payment processing and admin-side order management — all through a clean, easy-to-use web interface.

Built with **PHP** and **MySQL**, the system provides **two dedicated portals**: a **Customer Portal** for browsing services, placing orders, and uploading design files, and an **Admin Portal** for managing items, orders, payments, and customer accounts — making day-to-day shop operations faster, more organized, and paperless.

> 🎯 A real-world example of a complete client–admin web application built on core PHP and MySQL fundamentals.

---

## ✨ Key Features

### 👤 Customer Portal
- 🔐 Customer registration & secure login
- 🛍️ Browse and order type-setting / items
- 🖼️ Upload design files or images along with orders
- 💳 Make and track payments online
- ✏️ Update personal profile information
- 📄 View item pricing details

### 🛠️ Admin Portal
- 🔐 Secure admin login
- 📦 Item management — add, update, and delete items
- 🧾 Order management — view, update, and remove customer orders
- 💰 Payment management — track and update payment records
- 👥 Customer account management — view and manage registrations
- 📊 Centralized dashboard for shop operations

### ⚙️ System-Wide
- ✅ Client-side form validation (JavaScript)
- 🗄️ Centralized database configuration (`config.php`)
- 🎨 Dedicated CSS styling for each module (clean, consistent UI)
- 📁 Organized file structure for scalability

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP |
| Database | MySQL |
| Frontend | HTML5, CSS3 |
| Client-Side Logic | JavaScript |
| IDE | Apache NetBeans |

---

## 📁 Project Structure

```
Type-Setting-Shop/
├── admin_index.php                 # Admin dashboard
├── admin_item.php / admin_item_add.php / admin_item_edit.php   # Admin item management
├── admin _order.php / admin_order_upate.php                    # Admin order management
├── admin_ payment.php / admin_payment_update.php                # Admin payment management
├── admin_ login.php / admin _ login_insert.php                  # Admin authentication
├── admin_register.php                                            # Admin-side registrations
│
├── c_index.php                     # Customer dashboard
├── c_order.php / c_order_ insert.php                             # Customer ordering
├── c_ payment.php / c_ payment_ insert.php                       # Customer payments
├── c_profile_update.php / c_profile_update_edit.php              # Customer profile management
│
├── login.php / login_insert.php     # Customer login
├── register.php / register_insert.php  # Customer registration
├── logout.php                        # Session termination
│
├── config.php                        # Database connection configuration
├── validation.js                      # Client-side form validation
├── display_item_price.php              # Item pricing display
│
├── Upload-image/                       # Uploaded customer design files/images
├── img/                                  # Application images/assets
├── document/                              # Project documentation
├── nbproject/                              # NetBeans project configuration
└── *.css                                    # Stylesheets for each module
```

---

## 🚀 Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) / [WAMP](https://www.wampserver.com/) / [LAMP](https://help.ubuntu.com/community/ApacheMySQLPHP) (PHP + MySQL + Apache)
- [Apache NetBeans IDE](https://netbeans.apache.org/download/index.html) *(optional, for development)*
- A modern web browser

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/KDHSandeepani/Type-Setting-Shop.git
   ```

2. **Move the project to your server directory**
   ```bash
   # For XAMPP, place it inside:
   htdocs/Type-Setting-Shop
   ```

3. **Set up the database**
   - Create a MySQL database (e.g. `type_setting_shop`)
   - Import the project's SQL file via **phpMyAdmin** (if included in `/document`)
   - Update your database credentials in **`config.php`**:
     ```php
     $host = "localhost";
     $user = "root";
     $password = "";
     $database = "type_setting_shop";
     ```

4. **Start your local server**
   - Start **Apache** and **MySQL** from your XAMPP/WAMP control panel

5. **Run the application**
   - Open your browser and navigate to:
     ```
     http://localhost/Type-Setting-Shop/index.php
     ```

---

## 👩‍💻 Author

**K.D.H. Sandeepani**
🔗 [GitHub Profile](https://github.com/KDHSandeepani)
