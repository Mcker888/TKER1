-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock_quantity INT DEFAULT 0,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Sales Table
CREATE TABLE IF NOT EXISTS sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Sale Items Table
CREATE TABLE IF NOT EXISTS sale_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT,
    product_id INT,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Insert sample categories
INSERT INTO categories (name) VALUES ('Graphics Cards'), ('Processors'), ('RAM'), ('Storage'), ('Monitors'), ('Peripherals');

-- Insert sample users (password: password123)
INSERT INTO users (username, password, email, role, full_name, phone, address) VALUES 
('admin', '$2y$10$wKwuwCHnnpmsaqvhJiwAOeok4tNBDEmyO9G1g8gBST03vyuWY71bG', 'admin@gamingstore.com', 'admin', 'System Admin', '081-234-5678', 'Gaming HQ, Bangkok'),
('user1', '$2y$10$wKwuwCHnnpmsaqvhJiwAOeok4tNBDEmyO9G1g8gBST03vyuWY71bG', 'user@gamingstore.com', 'user', 'Gaming Enthusiast', '089-999-8888', '123 Gamer St, Nonthaburi');

-- Insert professional sample products
INSERT INTO products (name, category_id, price, stock_quantity, image_url) VALUES
('RTX 4090 Gaming OC', 1, 65900.00, 5, 'assets/images/gpu_rtx_4090.webp'),
('Intel Core i9-14900K', 2, 22500.00, 10, 'assets/images/intel_processor.webp'),
('Mechanical RGB Keyboard', 6, 3500.00, 25, 'assets/images/gaming_keyboard.webp'),
('Logitech G Pro Wireless', 6, 4200.00, 15, 'assets/images/gaming_mouse.webp'),
('34" UltraWide Curved Monitor', 5, 18900.00, 8, 'assets/images/gaming_monitor.webp');
