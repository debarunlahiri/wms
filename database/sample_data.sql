-- Sample data for demonstration
USE wms_inventory;

-- Insert sample aisles for Storage Zone A
INSERT INTO aisles (zone_id, code, name, sequence_order) VALUES
(3, 'A01', 'Aisle A-01', 1),
(3, 'A02', 'Aisle A-02', 2),
(3, 'A03', 'Aisle A-03', 3);

-- Insert sample racks
INSERT INTO racks (aisle_id, code, name, sequence_order, height_levels) VALUES
(1, 'R01', 'Rack 01', 1, 4),
(1, 'R02', 'Rack 02', 2, 4),
(2, 'R01', 'Rack 01', 1, 4);

-- Insert sample bins
INSERT INTO bins (rack_id, code, full_location_code, level_number, capacity, bin_type) VALUES
(1, 'B01', 'WH-UP-01-A-A01-R01-B01', 1, 100.00, 'standard'),
(1, 'B02', 'WH-UP-01-A-A01-R01-B02', 2, 100.00, 'standard'),
(1, 'B03', 'WH-UP-01-A-A01-R01-B03', 3, 100.00, 'standard'),
(2, 'B01', 'WH-UP-01-A-A01-R02-B01', 1, 150.00, 'bulk'),
(2, 'B02', 'WH-UP-01-A-A01-R02-B02', 2, 100.00, 'standard'),
(3, 'B01', 'WH-UP-01-A-A02-R01-B01', 1, 100.00, 'standard');

-- Insert sample products
INSERT INTO products (sku, barcode, name, description, category_id, unit_of_measure, weight, reorder_point, reorder_quantity, abc_classification, is_active) VALUES
('SKU-ELEC-001', '1234567890123', 'Wireless Mouse', 'Ergonomic wireless mouse with USB receiver', 1, 'piece', 0.150, 20, 50, 'A', 1),
('SKU-ELEC-002', '1234567890124', 'USB-C Cable 2m', 'High-speed USB-C charging cable', 1, 'piece', 0.050, 30, 100, 'A', 1),
('SKU-ELEC-003', '1234567890125', 'Bluetooth Headphones', 'Noise-cancelling wireless headphones', 1, 'piece', 0.250, 15, 30, 'B', 1),
('SKU-APRL-001', '2234567890123', 'Cotton T-Shirt (M)', 'Premium cotton t-shirt - Medium', 2, 'piece', 0.200, 25, 50, 'B', 1),
('SKU-APRL-002', '2234567890124', 'Denim Jeans (32)', 'Classic fit denim jeans - Size 32', 2, 'piece', 0.500, 20, 40, 'C', 1),
('SKU-FOOD-001', '3234567890123', 'Organic Coffee Beans 500g', 'Premium arabica coffee beans', 3, 'pack', 0.500, 10, 25, 'B', 1),
('SKU-INDL-001', '4234567890123', 'Safety Helmet', 'Industrial safety helmet - Yellow', 4, 'piece', 0.400, 15, 30, 'C', 1),
('SKU-INDL-002', '4234567890124', 'Work Gloves (L)', 'Heavy-duty work gloves - Large', 4, 'pair', 0.150, 40, 100, 'A', 1);

-- Insert sample inventory
INSERT INTO inventory (product_id, bin_id, warehouse_id, quantity, status, received_date) VALUES
(1, 1, 1, 45, 'available', CURDATE()),
(2, 1, 1, 120, 'available', CURDATE()),
(3, 2, 1, 28, 'available', CURDATE()),
(4, 3, 1, 65, 'available', CURDATE()),
(5, 4, 1, 18, 'available', CURDATE()),
(6, 5, 1, 32, 'available', CURDATE()),
(7, 6, 1, 22, 'available', CURDATE()),
(8, 1, 1, 85, 'available', CURDATE());

-- Insert sample orders
INSERT INTO orders (order_number, customer_name, customer_code, warehouse_id, required_date, priority, status) VALUES
('ORD-2024-001', 'ABC Electronics Ltd', 'CUST-001', 1, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'high', 'pending'),
('ORD-2024-002', 'XYZ Retail Store', 'CUST-002', 1, DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'medium', 'pending'),
('ORD-2024-003', 'Tech Solutions Inc', 'CUST-003', 1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'urgent', 'picking');

-- Insert sample order items
INSERT INTO order_items (order_id, product_id, requested_quantity) VALUES
(1, 1, 10),
(1, 2, 25),
(2, 4, 15),
(2, 5, 8),
(3, 3, 5),
(3, 8, 20);

-- Insert sample stock movements
INSERT INTO stock_movements (product_id, to_bin_id, quantity, movement_type, performed_by, created_at) VALUES
(1, 1, 45, 'receiving', 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 1, 120, 'receiving', 1, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(3, 2, 28, 'receiving', 1, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(4, 3, 65, 'receiving', 1, DATE_SUB(NOW(), INTERVAL 1 DAY)),
(5, 4, 18, 'receiving', 1, DATE_SUB(NOW(), INTERVAL 3 HOUR)),
(6, 5, 32, 'receiving', 1, DATE_SUB(NOW(), INTERVAL 3 HOUR));

SELECT 'Sample data inserted successfully!' as message;
