# Warehouse Management System (WMS)

A comprehensive, warehouse-grade inventory management system built with PHP and MySQL, designed for distribution centers, 3PL warehouses, and e-commerce fulfillment operations.

## 🚀 Features

### Core Functionality

- **Multi-Warehouse Support** - Manage multiple warehouse locations
- **Hierarchical Location Management** - Zone → Aisle → Rack → Shelf → Bin structure
- **Bin-Level Inventory Tracking** - Precise stock location tracking
- **Barcode Integration** - Support for barcode scanning operations
- **Role-Based Access Control** - Granular permissions for different user roles

### Inbound Operations

- **Purchase Order Receiving** - Streamlined receiving workflow
- **Quality Inspection** - Accept/reject/hold workflow
- **Directed Putaway** - System-suggested optimal bin placement
- **Batch & Serial Number Tracking** - Full traceability

### Outbound Operations

- **Multiple Picking Strategies** - Single, batch, wave, and zone picking
- **Directed Picking** - Optimized pick paths
- **Order Fulfillment** - Complete order management
- **Packing Verification** - Ensure accuracy before shipping

### Inventory Control

- **Real-Time Inventory Tracking** - Live stock visibility
- **Cycle Counting** - ABC-based and scheduled counts
- **Stock Transfers** - Inter-warehouse and bin-to-bin moves
- **Stock Adjustments** - With approval workflow

### Reporting & Analytics

- **Real-Time Dashboard** - Key metrics at a glance
- **Warehouse Occupancy** - Space utilization tracking
- **Worker Productivity** - Performance metrics
- **Movement History** - Complete audit trail
- **Custom Reports** - Export to CSV

## 📋 Requirements

- **PHP**: 8.0 or higher
- **MySQL**: 8.0 or higher
- **Web Server**: Apache (XAMPP recommended) or Nginx
- **Extensions**: PDO, PDO_MySQL, JSON

## 🛠️ Installation

### 1. Clone or Download

Place the project in your XAMPP `htdocs` directory:

```
/Applications/XAMPP/xamppfiles/htdocs/inventory
```

### 2. Database Setup

1. Start XAMPP and ensure MySQL is running
2. Access phpMyAdmin at `http://localhost/phpmyadmin`
3. Import the database schema:
   - Click "Import" tab
   - Choose file: `database/schema.sql`
   - Click "Go"

**OR** run via command line:

```bash
mysql -u root -p < database/schema.sql
```

### 3. Configuration

Edit `config/config.php` if needed to match your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'wms_inventory');
```

### 4. Access the Application

Open your browser and navigate to:

```
http://localhost/inventory
```

### 5. Login

Use the default admin credentials:

- **Username**: `admin`
- **Password**: `admin123`

⚠️ **Important**: Change the default password immediately after first login!

## 📁 Project Structure

```
inventory/
├── config/
│   └── config.php              # Application configuration
├── database/
│   └── schema.sql              # Database schema
├── includes/
│   ├── bootstrap.php           # Application bootstrap
│   ├── Database.php            # Database connection handler
│   ├── Auth.php                # Authentication & authorization
│   └── Utils.php               # Utility functions
├── views/
│   ├── login.view.php          # Login page template
│   └── dashboard.view.php      # Dashboard template
├── assets/
│   └── css/
│       └── style.css           # Main stylesheet
├── uploads/                    # File uploads directory
├── index.php                   # Entry point
├── login.php                   # Login controller
├── logout.php                  # Logout handler
├── dashboard.php               # Dashboard controller
└── README.md                   # This file
```

## 👥 Default Roles

The system comes with 6 pre-configured roles:

1. **Super Admin** - Full system access
2. **Warehouse Manager** - Manage warehouse operations
3. **Receiving Clerk** - Handle inbound operations
4. **Picker** - Pick orders
5. **Inventory Auditor** - Perform counts and adjustments
6. **Viewer** - Read-only access

## 🔐 Security Features

- Password hashing with bcrypt
- Session management with regeneration
- SQL injection protection via prepared statements
- XSS protection with input sanitization
- CSRF protection (to be implemented)
- Activity logging for audit trails

## 📊 Database Schema Highlights

### Core Tables

- `warehouses` - Warehouse locations
- `zones`, `aisles`, `racks`, `bins` - Hierarchical location structure
- `products` - Product master data
- `inventory` - Bin-level stock tracking
- `users`, `roles` - User management

### Transaction Tables

- `purchase_orders`, `po_items` - Inbound orders
- `receiving_sessions`, `received_items` - Receiving workflow
- `putaway_tasks` - Directed putaway
- `orders`, `order_items` - Outbound orders
- `picking_tasks` - Picking workflow
- `stock_movements` - Movement history
- `cycle_counts`, `count_items` - Inventory counting

## 🎯 Roadmap

### Phase 1 (Current - MVP)

- ✅ Database schema
- ✅ Authentication system
- ✅ Dashboard
- ⏳ Warehouse & location management
- ⏳ Product management
- ⏳ Basic receiving

### Phase 2

- Putaway module
- Picking module
- Order management
- Inventory transfers

### Phase 3

- Cycle counting
- Advanced reporting
- Mobile PWA
- Barcode scanner integration

### Phase 4

- API endpoints
- Third-party integrations
- Advanced analytics
- Multi-language support

## 🤝 Contributing

This is a demonstration project. For production use:

1. Implement CSRF protection
2. Add comprehensive input validation
3. Implement rate limiting
4. Add email notifications
5. Set up proper error logging
6. Configure SSL/HTTPS
7. Implement backup strategy

## 📝 License

This project is provided as-is for educational and demonstration purposes.

## 🆘 Support

For issues or questions:

1. Check the database connection in `config/config.php`
2. Ensure MySQL is running in XAMPP
3. Verify file permissions for `uploads/` directory
4. Check PHP error logs

## 🎨 Design Credits

- **Font**: Inter (Google Fonts)
- **Icons**: Font Awesome 6
- **Color Palette**: Custom design system with modern gradients
- **UI Framework**: Custom CSS with modern best practices

---

**Built with ❤️ for efficient warehouse operations**
