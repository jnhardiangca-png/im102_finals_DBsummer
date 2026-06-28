CREATE DATABASE IF NOT EXISTS im102_final_db;
USE im102_final_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_name VARCHAR(100) NOT NULL,
  category VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  stock_quantity INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  phone_number VARCHAR(20) NOT NULL,
  address TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS sales (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  sale_date DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

INSERT INTO users (full_name, username, email, password_hash, role) VALUES
('Admin User', 'admin', 'admin@thuglife.com', '$2y$10$gIUJYfzKA6RcHeZQUs5UdOpPx7J/VdAJgOXbnT0xzL5uSnNYlU/KS', 'admin'),
('Stylist One', 'stylist1', 'stylist1@thuglife.com', '$2y$10$3XPBih649QyUa6maBipVEOfcAVNYbG..rtqVE1yk.u5vaxwaO9rEi', 'staff'),
('Stylist Two', 'stylist2', 'stylist2@thuglife.com', '$2y$10$HlMdFpFRWMQFg9HkEmi4qOocOxBGnmVjSmaOxnX6d2mwiVnLzltcq', 'staff'),
('Reception One', 'reception1', 'reception1@thuglife.com', '$2y$10$PEd6A6IhMPABWFv4gxwPSeNQ8z0tWE1c.Ey/dWZZl4SQmNT4JKerm', 'staff'),
('Reception Two', 'reception2', 'reception2@thuglife.com', '$2y$10$wpq/EBxBSRNad11ebO8sZOJGlp.qvJb3FB1DSAEowbuIIefimmgUm', 'staff'),
('Mark Santos', 'mark', 'mark@thuglife.com', '$2y$10$2j.ihnK6u5/iPxkBcICoYeTVeGra45ayWES1kaIcGNcw7DE6TqYv.', 'staff'),
('Nina Cruz', 'nina', 'nina@thuglife.com', '$2y$10$xXLwaskbjExkyJREAea.iuoGBD72At/TUJOO15Qnh9etanNiEzS5.', 'staff'),
('Rico Dela Vega', 'rico', 'rico@thuglife.com', '$2y$10$PTHDtvdzu.ZCBSPL.vowV.c3OIQ4Iiq8Mmt2w24CkxMRoQioE6VGy', 'staff'),
('Mia Flores', 'mia', 'mia@thuglife.com', '$2y$10$LOXTa.Ltrb7qLrRzHDYx6.v4YqLCBUN0REagE97hdVH2b6sCUTTb2', 'staff'),
('Jules Ramos', 'jules', 'jules@thuglife.com', '$2y$10$JENUGjFSZ0EhJhERRDhQoeR4pa84e8up/qVwbDI/hzqxIxGPMJ2WC', 'staff');

INSERT INTO products (product_name, category, price, stock_quantity) VALUES
('Haircut', 'Service', 250.00, 50),
('Hair Color', 'Service', 800.00, 30),
('Blow Dry', 'Service', 180.00, 40),
('Hair Treatment', 'Service', 600.00, 25),
('Shaving', 'Service', 150.00, 35),
('Beard Trim', 'Service', 120.00, 45),
('Wash & Style', 'Service', 220.00, 38),
('Scalp Treatment', 'Service', 350.00, 20),
('Straightening', 'Service', 700.00, 22),
('Perm', 'Service', 900.00, 18),
('Hot Towel Service', 'Add-on', 80.00, 60),
('Hair Serum', 'Product', 320.00, 30),
('Shampoo', 'Product', 180.00, 40),
('Conditioner', 'Product', 180.00, 40),
('Hair Oil', 'Product', 220.00, 35);

INSERT INTO customers (customer_name, phone_number, address) VALUES
('Pedro Dela Cruz', '09171234567', 'Purok 1, Barangay San Jose'),
('Liza Garcia', '09181234567', 'Purok 2, Barangay San Pedro'),
('Ramon Bautista', '09191234567', 'Purok 3, Barangay San Roque'),
('Cecilia Lim', '09201234567', 'Purok 4, Barangay San Isidro'),
('Benito Cruz', '09211234567', 'Purok 5, Barangay San Miguel'),
('Nina Santos', '09221234567', 'Purok 6, Barangay San Juan'),
('Rico Villanueva', '09231234567', 'Purok 7, Barangay San Vicente'),
('Sharon Mendoza', '09241234567', 'Purok 8, Barangay San Lorenzo'),
('Danny Torres', '09251234567', 'Purok 9, Barangay San Pablo'),
('Rosa Fernandez', '09261234567', 'Purok 10, Barangay San Rafael'),
('Marlon Reyes', '09271234567', 'Purok 11, Barangay San Antonio'),
('Teresa Cruz', '09281234567', 'Purok 12, Barangay San Diego'),
('Jessa Valdez', '09291234567', 'Purok 13, Barangay San Luis'),
('Tito Santos', '09301234567', 'Purok 14, Barangay San Nicolas'),
('Aileen Manalo', '09311234567', 'Purok 15, Barangay San Emilio');

INSERT INTO sales (customer_id, product_id, quantity, total_amount, sale_date) VALUES
(1, 1, 1, 250.00, '2026-06-01'),
(2, 3, 1, 180.00, '2026-06-02'),
(3, 5, 1, 150.00, '2026-06-03'),
(4, 2, 1, 800.00, '2026-06-04'),
(5, 4, 1, 600.00, '2026-06-05'),
(6, 6, 1, 120.00, '2026-06-06'),
(7, 8, 1, 350.00, '2026-06-07'),
(8, 7, 1, 220.00, '2026-06-08'),
(9, 9, 1, 700.00, '2026-06-09'),
(10, 10, 1, 900.00, '2026-06-10'),
(11, 11, 2, 160.00, '2026-06-11'),
(12, 12, 1, 320.00, '2026-06-12'),
(13, 13, 1, 180.00, '2026-06-13'),
(14, 14, 1, 180.00, '2026-06-14'),
(15, 15, 1, 220.00, '2026-06-15');
