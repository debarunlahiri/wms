-- ============================================
-- Warehouse Management System - Database Schema
-- ============================================

-- Drop existing database if exists and create new
DROP DATABASE IF EXISTS wms_inventory;
CREATE DATABASE wms_inventory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wms_inventory;

-- ============================================
-- USER MANAGEMENT & AUTHENTICATION
-- ============================================

CREATE TABLE roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    permissions JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role_id INT NOT NULL,
    phone VARCHAR(20),
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

-- ============================================
-- WAREHOUSE STRUCTURE
-- ============================================

CREATE TABLE warehouses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    address TEXT,
    city VARCHAR(50),
    state VARCHAR(50),
    postal_code VARCHAR(20),
    country VARCHAR(50) DEFAULT 'India',
    manager_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    total_capacity DECIMAL(15,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (manager_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE zones (
    id INT PRIMARY KEY AUTO_INCREMENT,
    warehouse_id INT NOT NULL,
    code VARCHAR(20) NOT NULL,
    name VARCHAR(100) NOT NULL,
    zone_type ENUM('storage', 'receiving', 'shipping', 'staging', 'quarantine', 'returns') DEFAULT 'storage',
    temperature_controlled BOOLEAN DEFAULT FALSE,
    temperature_range VARCHAR(20),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_zone (warehouse_id, code)
) ENGINE=InnoDB;

CREATE TABLE aisles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    zone_id INT NOT NULL,
    code VARCHAR(20) NOT NULL,
    name VARCHAR(100),
    sequence_order INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (zone_id) REFERENCES zones(id) ON DELETE CASCADE,
    UNIQUE KEY unique_aisle (zone_id, code)
) ENGINE=InnoDB;

CREATE TABLE racks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    aisle_id INT NOT NULL,
    code VARCHAR(20) NOT NULL,
    name VARCHAR(100),
    sequence_order INT,
    height_levels INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (aisle_id) REFERENCES aisles(id) ON DELETE CASCADE,
    UNIQUE KEY unique_rack (aisle_id, code)
) ENGINE=InnoDB;

CREATE TABLE bins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    rack_id INT NOT NULL,
    code VARCHAR(20) NOT NULL,
    full_location_code VARCHAR(100),
    level_number INT DEFAULT 1,
    capacity DECIMAL(10,2),
    current_volume DECIMAL(10,2) DEFAULT 0,
    bin_type ENUM('standard', 'bulk', 'small_parts', 'pallet') DEFAULT 'standard',
    is_pickable BOOLEAN DEFAULT TRUE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rack_id) REFERENCES racks(id) ON DELETE CASCADE,
    UNIQUE KEY unique_bin (rack_id, code),
    INDEX idx_full_location (full_location_code)
) ENGINE=InnoDB;

-- ============================================
-- PRODUCT MANAGEMENT
-- ============================================

CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    parent_id INT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sku VARCHAR(50) NOT NULL UNIQUE,
    barcode VARCHAR(100) UNIQUE,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    category_id INT,
    unit_of_measure VARCHAR(20) DEFAULT 'piece',
    weight DECIMAL(10,3),
    length DECIMAL(10,2),
    width DECIMAL(10,2),
    height DECIMAL(10,2),
    volume DECIMAL(10,3),
    reorder_point INT DEFAULT 0,
    reorder_quantity INT DEFAULT 0,
    abc_classification ENUM('A', 'B', 'C') DEFAULT 'C',
    is_serialized BOOLEAN DEFAULT FALSE,
    is_batch_tracked BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_sku (sku),
    INDEX idx_barcode (barcode),
    INDEX idx_abc (abc_classification)
) ENGINE=InnoDB;

-- ============================================
-- INVENTORY TRACKING
-- ============================================

CREATE TABLE inventory (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    bin_id INT NOT NULL,
    warehouse_id INT NOT NULL,
    quantity DECIMAL(15,3) NOT NULL DEFAULT 0,
    reserved_quantity DECIMAL(15,3) DEFAULT 0,
    available_quantity DECIMAL(15,3) GENERATED ALWAYS AS (quantity - reserved_quantity) STORED,
    batch_number VARCHAR(50),
    serial_number VARCHAR(50),
    expiry_date DATE,
    received_date DATE,
    last_counted_date DATE,
    last_counted_by INT,
    status ENUM('available', 'reserved', 'quarantine', 'damaged', 'expired') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (bin_id) REFERENCES bins(id),
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id),
    FOREIGN KEY (last_counted_by) REFERENCES users(id),
    UNIQUE KEY unique_inventory (product_id, bin_id, batch_number, serial_number),
    INDEX idx_product (product_id),
    INDEX idx_bin (bin_id),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- ============================================
-- RECEIVING & INBOUND
-- ============================================

CREATE TABLE purchase_orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    po_number VARCHAR(50) NOT NULL UNIQUE,
    supplier_name VARCHAR(200) NOT NULL,
    supplier_code VARCHAR(50),
    warehouse_id INT NOT NULL,
    expected_date DATE,
    status ENUM('pending', 'partial', 'received', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_po_number (po_number),
    INDEX idx_status (status)
) ENGINE=InnoDB;

CREATE TABLE po_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    po_id INT NOT NULL,
    product_id INT NOT NULL,
    expected_quantity DECIMAL(15,3) NOT NULL,
    received_quantity DECIMAL(15,3) DEFAULT 0,
    unit_price DECIMAL(15,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (po_id) REFERENCES purchase_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

CREATE TABLE receiving_sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    po_id INT NOT NULL,
    warehouse_id INT NOT NULL,
    received_by INT NOT NULL,
    receiving_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('in_progress', 'completed', 'cancelled') DEFAULT 'in_progress',
    notes TEXT,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (po_id) REFERENCES purchase_orders(id),
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id),
    FOREIGN KEY (received_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE received_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    receiving_session_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity DECIMAL(15,3) NOT NULL,
    batch_number VARCHAR(50),
    serial_number VARCHAR(50),
    expiry_date DATE,
    quality_status ENUM('accepted', 'rejected', 'hold') DEFAULT 'accepted',
    quality_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (receiving_session_id) REFERENCES receiving_sessions(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

-- ============================================
-- PUTAWAY TASKS
-- ============================================

CREATE TABLE putaway_tasks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    received_item_id INT NOT NULL,
    product_id INT NOT NULL,
    from_zone_id INT,
    to_bin_id INT NOT NULL,
    quantity DECIMAL(15,3) NOT NULL,
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    assigned_to INT,
    status ENUM('pending', 'assigned', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending',
    suggested_by_system BOOLEAN DEFAULT TRUE,
    started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (received_item_id) REFERENCES received_items(id),
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (from_zone_id) REFERENCES zones(id),
    FOREIGN KEY (to_bin_id) REFERENCES bins(id),
    FOREIGN KEY (assigned_to) REFERENCES users(id),
    INDEX idx_status (status),
    INDEX idx_assigned (assigned_to)
) ENGINE=InnoDB;

-- ============================================
-- PICKING & OUTBOUND
-- ============================================

CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    customer_name VARCHAR(200),
    customer_code VARCHAR(50),
    warehouse_id INT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    required_date DATE,
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    status ENUM('pending', 'picking', 'picked', 'packing', 'packed', 'shipped', 'cancelled') DEFAULT 'pending',
    picking_strategy ENUM('single', 'batch', 'wave', 'zone') DEFAULT 'single',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id),
    INDEX idx_order_number (order_number),
    INDEX idx_status (status)
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    requested_quantity DECIMAL(15,3) NOT NULL,
    picked_quantity DECIMAL(15,3) DEFAULT 0,
    packed_quantity DECIMAL(15,3) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

CREATE TABLE picking_tasks (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    order_item_id INT NOT NULL,
    product_id INT NOT NULL,
    from_bin_id INT NOT NULL,
    quantity DECIMAL(15,3) NOT NULL,
    sequence_order INT,
    assigned_to INT,
    status ENUM('pending', 'assigned', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending',
    started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (order_item_id) REFERENCES order_items(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (from_bin_id) REFERENCES bins(id),
    FOREIGN KEY (assigned_to) REFERENCES users(id),
    INDEX idx_status (status),
    INDEX idx_assigned (assigned_to)
) ENGINE=InnoDB;

-- ============================================
-- STOCK MOVEMENTS & TRANSFERS
-- ============================================

CREATE TABLE stock_movements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    from_bin_id INT,
    to_bin_id INT,
    quantity DECIMAL(15,3) NOT NULL,
    movement_type ENUM('receiving', 'putaway', 'picking', 'transfer', 'adjustment', 'cycle_count') NOT NULL,
    reference_type VARCHAR(50),
    reference_id INT,
    batch_number VARCHAR(50),
    serial_number VARCHAR(50),
    performed_by INT NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (from_bin_id) REFERENCES bins(id),
    FOREIGN KEY (to_bin_id) REFERENCES bins(id),
    FOREIGN KEY (performed_by) REFERENCES users(id),
    INDEX idx_product (product_id),
    INDEX idx_movement_type (movement_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

CREATE TABLE stock_transfers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    transfer_number VARCHAR(50) NOT NULL UNIQUE,
    from_warehouse_id INT NOT NULL,
    to_warehouse_id INT NOT NULL,
    status ENUM('pending', 'in_transit', 'received', 'cancelled') DEFAULT 'pending',
    requested_by INT NOT NULL,
    approved_by INT,
    shipped_date DATE,
    received_date DATE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (from_warehouse_id) REFERENCES warehouses(id),
    FOREIGN KEY (to_warehouse_id) REFERENCES warehouses(id),
    FOREIGN KEY (requested_by) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE transfer_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    transfer_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity DECIMAL(15,3) NOT NULL,
    from_bin_id INT,
    to_bin_id INT,
    batch_number VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (transfer_id) REFERENCES stock_transfers(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (from_bin_id) REFERENCES bins(id),
    FOREIGN KEY (to_bin_id) REFERENCES bins(id)
) ENGINE=InnoDB;

-- ============================================
-- CYCLE COUNTING & ADJUSTMENTS
-- ============================================

CREATE TABLE cycle_counts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    count_number VARCHAR(50) NOT NULL UNIQUE,
    warehouse_id INT NOT NULL,
    count_type ENUM('full', 'cycle', 'spot', 'abc_based') DEFAULT 'cycle',
    scheduled_date DATE,
    status ENUM('scheduled', 'in_progress', 'completed', 'cancelled') DEFAULT 'scheduled',
    assigned_to INT,
    blind_count BOOLEAN DEFAULT FALSE,
    started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id),
    FOREIGN KEY (assigned_to) REFERENCES users(id),
    INDEX idx_status (status)
) ENGINE=InnoDB;

CREATE TABLE count_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cycle_count_id INT NOT NULL,
    bin_id INT NOT NULL,
    product_id INT NOT NULL,
    system_quantity DECIMAL(15,3) NOT NULL,
    counted_quantity DECIMAL(15,3),
    variance DECIMAL(15,3) GENERATED ALWAYS AS (counted_quantity - system_quantity) STORED,
    batch_number VARCHAR(50),
    status ENUM('pending', 'counted', 'approved', 'adjusted') DEFAULT 'pending',
    counted_by INT,
    counted_at TIMESTAMP NULL,
    notes TEXT,
    FOREIGN KEY (cycle_count_id) REFERENCES cycle_counts(id) ON DELETE CASCADE,
    FOREIGN KEY (bin_id) REFERENCES bins(id),
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (counted_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE stock_adjustments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    adjustment_number VARCHAR(50) NOT NULL UNIQUE,
    warehouse_id INT NOT NULL,
    product_id INT NOT NULL,
    bin_id INT NOT NULL,
    quantity_change DECIMAL(15,3) NOT NULL,
    reason_code ENUM('damage', 'loss', 'theft', 'found', 'cycle_count', 'other') NOT NULL,
    reference_type VARCHAR(50),
    reference_id INT,
    notes TEXT,
    requested_by INT NOT NULL,
    approved_by INT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approved_at TIMESTAMP NULL,
    FOREIGN KEY (warehouse_id) REFERENCES warehouses(id),
    FOREIGN KEY (product_id) REFERENCES products(id),
    FOREIGN KEY (bin_id) REFERENCES bins(id),
    FOREIGN KEY (requested_by) REFERENCES users(id),
    FOREIGN KEY (approved_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- ============================================
-- AUDIT & ACTIVITY LOGS
-- ============================================

CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(50),
    entity_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_user (user_id),
    INDEX idx_entity (entity_type, entity_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- ============================================
-- INITIAL DATA
-- ============================================

-- Insert default roles
INSERT INTO roles (name, description, permissions) VALUES
('Super Admin', 'Full system access', '["all"]'),
('Warehouse Manager', 'Manage warehouse operations', '["warehouse.manage", "reports.view", "users.manage"]'),
('Receiving Clerk', 'Handle inbound operations', '["receiving.manage", "putaway.view"]'),
('Picker', 'Pick orders', '["picking.manage", "orders.view"]'),
('Inventory Auditor', 'Perform counts and adjustments', '["counting.manage", "adjustments.request"]'),
('Viewer', 'Read-only access', '["*.view"]');

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password_hash, full_name, role_id) VALUES
('admin', 'admin@wms.local', '$2y$10$uoi3rvOkxp27RMsHwIeHieI7WcJwGEG5jqKV7caZp95yhTPwoObpa', 'System Administrator', 1);

-- Insert sample warehouse
INSERT INTO warehouses (code, name, address, city, state, postal_code, manager_id, total_capacity) VALUES
('WH-UP-01', 'Uttar Pradesh Main Warehouse', 'Plot 123, Industrial Area', 'Noida', 'Uttar Pradesh', '201301', 1, 100000.00);

-- Insert sample zones
INSERT INTO zones (warehouse_id, code, name, zone_type) VALUES
(1, 'RCV', 'Receiving Zone', 'receiving'),
(1, 'SHP', 'Shipping Zone', 'shipping'),
(1, 'A', 'Storage Zone A', 'storage'),
(1, 'B', 'Storage Zone B', 'storage'),
(1, 'QC', 'Quality Control', 'quarantine');

-- Insert sample categories
INSERT INTO categories (name, description) VALUES
('Electronics', 'Electronic items and accessories'),
('Apparel', 'Clothing and fashion items'),
('Food & Beverage', 'Consumable products'),
('Industrial', 'Industrial supplies and equipment');

-- ============================================
-- VIEWS FOR REPORTING
-- ============================================

CREATE VIEW v_inventory_summary AS
SELECT 
    w.name AS warehouse_name,
    p.sku,
    p.name AS product_name,
    p.abc_classification,
    SUM(i.quantity) AS total_quantity,
    SUM(i.reserved_quantity) AS total_reserved,
    SUM(i.available_quantity) AS total_available,
    COUNT(DISTINCT i.bin_id) AS bin_count
FROM inventory i
JOIN products p ON i.product_id = p.id
JOIN warehouses w ON i.warehouse_id = w.id
WHERE i.status = 'available'
GROUP BY w.id, p.id;

CREATE VIEW v_bin_occupancy AS
SELECT 
    w.name AS warehouse_name,
    z.name AS zone_name,
    b.full_location_code,
    b.capacity,
    b.current_volume,
    ROUND((b.current_volume / b.capacity) * 100, 2) AS occupancy_percentage,
    COUNT(i.id) AS product_count
FROM bins b
JOIN racks r ON b.rack_id = r.id
JOIN aisles a ON r.aisle_id = a.id
JOIN zones z ON a.zone_id = z.id
JOIN warehouses w ON z.warehouse_id = w.id
LEFT JOIN inventory i ON b.id = i.bin_id
WHERE b.is_active = TRUE
GROUP BY b.id;


-- ============================================
-- INDEXES FOR PERFORMANCE
-- ============================================


CREATE INDEX idx_inventory_product_bin ON inventory(product_id, bin_id);
CREATE INDEX idx_stock_movements_date ON stock_movements(created_at DESC);
CREATE INDEX idx_orders_date ON orders(order_date DESC);
CREATE INDEX idx_po_date ON purchase_orders(created_at DESC);
